<?php

use App\Http\Controllers\ContactLeadController;
use App\Http\Controllers\MarketingController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function (Request $request) {
    $locale = $request->session()->get('locale', config('app.locale'));

    return redirect()->route('landing', ['locale' => array_key_exists($locale, config('marketing.locales')) ? $locale : 'ru']);
})->name('home');

Route::prefix('{locale}')->whereIn('locale', array_keys(config('marketing.locales')))->middleware('locale')->group(function () {
    Route::get('/', [MarketingController::class, 'landing'])->name('landing');
    Route::get('/privacy', [MarketingController::class, 'privacy'])->name('privacy');
    Route::get('/terms', [MarketingController::class, 'terms'])->name('terms');
});

Route::post('/contact-requests', ContactLeadController::class)->middleware('throttle:contact')->name('contact.store');
Route::get('/sitemap.xml', fn () => response()->view('seo.sitemap')->header('Content-Type', 'application/xml'));
Route::get('/robots.txt', fn () => response("User-agent: *\n".(config('marketing.indexable') ? "Allow: /\n" : "Disallow: /\n").'Sitemap: '.url('/sitemap.xml')."\n", 200, ['Content-Type' => 'text/plain']));
