<?php

use App\Http\Controllers\MarketingController;
use App\Http\Controllers\OpenGraphController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\AcceptHeader;

Route::get('/', function (Request $request) {
    $locales = config('marketing.locales');
    $locale = $request->session()->get('locale');

    if (! is_string($locale) || ! isset($locales[$locale])) {
        $locale = config('app.locale');
        $preferences = AcceptHeader::fromString($request->header('Accept-Language'));

        foreach ($preferences->all() as $preference) {
            $language = explode('-', strtolower($preference->getValue()), 2)[0];

            if ($preference->getQuality() > 0 && isset($locales[$language])) {
                $locale = $language;

                break;
            }
        }
    }

    return redirect()->route('landing', ['locale' => is_string($locale) && isset($locales[$locale]) ? $locale : 'ru'])
        ->header('Cache-Control', 'private, no-store')
        ->setVary('Accept-Language');
})->name('home');

Route::prefix('{locale}')->whereIn('locale', array_keys(config('marketing.locales')))->middleware('locale')->group(function () {
    Route::get('/', [MarketingController::class, 'landing'])->name('landing');
    Route::post('/contact', [MarketingController::class, 'submitContact'])
        ->middleware('throttle:10,1,contact-form')
        ->name('contact.submit');
    Route::get('/privacy', [MarketingController::class, 'privacy'])->name('privacy');
    Route::get('/terms', [MarketingController::class, 'terms'])->name('terms');
});

Route::get('/og/{locale}/{page}.png', OpenGraphController::class)
    ->whereIn('locale', array_keys(config('marketing.locales')))
    ->whereIn('page', array_keys(config('marketing.pages')))
    ->withoutMiddleware('web')
    ->name('og.image');
