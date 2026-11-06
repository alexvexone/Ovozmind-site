<?php

namespace App\Providers;

use App\Models\ContactLead;
use App\Notifications\ContactLeadReceived;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Notifications\Events\NotificationSent;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('contact', function (Request $request) {
            $key = hash_hmac('sha256', (string) $request->ip(), config('app.key'));

            return [
                Limit::perMinute(5)->by($key)->response(fn ($request, $headers) => response()->json(['message' => 'Слишком много попыток. Подождите минуту и попробуйте снова.'], 429, $headers)),
                Limit::perDay(30)->by('daily-'.$key)->response(fn ($request, $headers) => response()->json(['message' => 'Лимит отправок на сегодня исчерпан.'], 429, $headers)),
            ];
        });
        Event::listen(NotificationSent::class, function ($event) {
            if ($event->notification instanceof ContactLeadReceived) {
                ContactLead::whereKey($event->notification->leadId)->update(['notification_status' => 'sent']);
            }
        });
    }
}
