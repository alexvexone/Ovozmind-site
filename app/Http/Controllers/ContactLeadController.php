<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactLeadRequest;
use App\Models\ContactLead;
use App\Notifications\ContactLeadReceived;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Throwable;

class ContactLeadController extends Controller
{
    public function __invoke(StoreContactLeadRequest $request)
    {
        if (app()->isProduction() && ! config('marketing.legal.privacy_approved')) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Прием заявок временно недоступен. Попробуйте позже.'], 503)
                : back()->withInput()->withErrors(['form' => 'Прием заявок временно недоступен. Попробуйте позже.']);
        }

        $data = Arr::except($request->validated(), ['website', 'consent', 'submission_token']);
        $token = json_decode(Crypt::decryptString($request->validated('submission_token')), true);
        $fingerprint = hash_hmac('sha256', json_encode(Arr::except($data, ['locale', 'source_page', 'utm_source', 'utm_medium', 'utm_campaign'])).'|'.intdiv(now()->timestamp, 600), config('app.key'));
        try {
            // Both keys have DB unique constraints, including concurrent double submits.
            $lead = ContactLead::query()->where('submission_key', $token['id'])->orWhere('deduplication_key', $fingerprint)->first();
            $lead ??= ContactLead::query()->createOrFirst(['deduplication_key' => $fingerprint], [
                ...$data,
                'submission_key' => $token['id'],
                'consent_accepted_at' => now(),
                'consent_policy_version' => config('marketing.legal.policy_version'),
            ]);
        } catch (UniqueConstraintViolationException) {
            $lead = ContactLead::query()->where('submission_key', $token['id'])->firstOrFail();
        } catch (QueryException) {
            // Do not send SQL bindings (which contain contact data) to the logs.
            Log::error('Contact lead storage unavailable.');

            return $request->expectsJson()
                ? response()->json(['message' => 'Не удалось принять заявку. Попробуйте позже.'], 503)
                : back()->withInput()->withErrors(['form' => 'Не удалось принять заявку. Попробуйте позже.']);
        }

        if ($lead->wasRecentlyCreated) {
            $this->notify($lead);
        }

        $message = 'Спасибо! Заявка принята. Мы свяжемся с вами для обсуждения.';

        return $request->expectsJson()
            ? response()->json(['message' => $message], $lead->wasRecentlyCreated ? 201 : 200)
            : redirect()->route('landing', ['locale' => $data['locale']])->with('contact_success', $message)->withFragment('contact');
    }

    private function notify(ContactLead $lead): void
    {
        $recipient = config('marketing.leads.recipient');
        $mailer = config('mail.default');
        if (! filter_var($recipient, FILTER_VALIDATE_EMAIL) || in_array($mailer, ['log', 'array', null], true)) {
            $lead->update(['notification_status' => 'skipped']);
            Log::warning('Lead notification skipped: configure recipient and mail transport.', ['lead_id' => $lead->id]);

            return;
        }

        try {
            $lead->update(['notification_status' => 'queued']);
            Notification::route('mail', $recipient)->notify(new ContactLeadReceived($lead->id));
        } catch (Throwable) {
            $lead->update(['notification_status' => 'failed']);
            Log::error('Lead notification could not be queued.', ['lead_id' => $lead->id]);
        }
    }
}
