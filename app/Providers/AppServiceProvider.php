<?php

namespace App\Providers;

use App\Support\RecaptchaSiteVerify;
use Illuminate\Support\ServiceProvider;
use ReCaptcha\ReCaptcha;
use ReCaptcha\RequestMethod;
use ReCaptcha\RequestMethod\CurlPost;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(RequestMethod::class, fn () => new RecaptchaSiteVerify(
            new CurlPost(ReCaptcha::SITE_VERIFY_URL_ALTERNATIVE, 5),
        ));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
