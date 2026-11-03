<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Multicard\ApplicationAuth\Auth\MulticardApplicationGuard;
use Multicard\ApplicationAuth\Auth\MulticardApplicationUserProvider;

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
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(2400)->by($request->user()?->getKey() ?: $request->header('X-Real-IP') ?: $request->ip());
        });

        Auth::provider('multicard-applications', function ($app, array $config) {
            return new MulticardApplicationUserProvider;
        });

        Auth::extend('multicard-applications', function ($app, $name, array $config) {
            return new MulticardApplicationGuard(Auth::createUserProvider($config['provider']), $app->make('request'));
        });
    }
}
