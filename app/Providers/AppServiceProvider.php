<?php

namespace App\Providers;

use Google\Cloud\RecaptchaEnterprise\V1\Client\RecaptchaEnterpriseServiceClient;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(RecaptchaEnterpriseServiceClient::class, fn () => new RecaptchaEnterpriseServiceClient([
            'apiKey' => config('services.recaptcha.api_key'),
            'transport' => 'rest',
            'disableRetries' => true,
        ]));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
