<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Notifications\TelegramContactNotification;
use App\Support\MarketingSeo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use JsonException;
use Telegram\Bot\Exceptions\TelegramSDKException;

class MarketingController extends Controller
{
    public function landing(): View
    {
        return $this->page('landing');
    }

    public function submitContact(ContactRequest $request, TelegramContactNotification $telegram): JsonResponse|RedirectResponse
    {
        $locale = $request->route('locale');
        $lead = $request->safe()->except('recaptcha_token');
        $redirect = redirect()->route('landing', ['locale' => $locale], 303)->withFragment('contact');

        try {
            $telegram->send($lead, $locale);
        } catch (TelegramSDKException|JsonException $exception) {
            // Transport exceptions can include the bot token in the request URL.
            Log::warning('Telegram contact delivery failed.', ['code' => $exception->getCode()]);

            $message = __('Не удалось отправить заявку. Попробуйте ещё раз.');

            return $request->expectsJson()
                ? response()->json(['message' => $message], 503)
                : $redirect->withErrors(['delivery' => $message])->withInput($lead);
        }

        $message = __('Заявка отправлена. Мы свяжемся с вами.');

        return $request->expectsJson()
            ? response()->json(['message' => $message])
            : $redirect->with('contact_sent', $message);
    }

    public function privacy(): View
    {
        return $this->page('privacy');
    }

    public function terms(): View
    {
        return $this->page('terms');
    }

    private function page(string $page): View
    {
        $metadata = config('marketing.pages.'.$page);
        $locale = app()->getLocale();
        $indexableLocales = MarketingSeo::indexableLocales($page);
        $indexable = in_array($locale, $indexableLocales, true);
        $analytics = config('marketing.analytics');

        return view('pages.'.$page, [
            'page' => $page,
            'title' => __($metadata['title']),
            'description' => __($metadata['description']),
            'languageTag' => MarketingSeo::languageTag($locale),
            'indexable' => $indexable,
            'canonical' => MarketingSeo::url($page, ['locale' => $locale]),
            'alternateUrls' => $indexable ? MarketingSeo::alternateUrls($page, $indexableLocales) : [],
            'ogImage' => MarketingSeo::url('og.image', ['locale' => $locale, 'page' => $page]),
            'siteUrl' => MarketingSeo::url('landing', ['locale' => 'ru']),
            'analyticsEnabled' => $analytics['enabled'] && ($analytics['ga4_id'] || $analytics['gtm_id']),
        ]);
    }
}
