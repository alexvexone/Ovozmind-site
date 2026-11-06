<?php

use App\Http\Controllers\MarketingController;
use App\Http\Controllers\OpenGraphController;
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

Route::get('/og/{locale}/{page}.png', OpenGraphController::class)
    ->whereIn('locale', array_keys(config('marketing.locales')))
    ->whereIn('page', array_keys(config('marketing.pages')))
    ->withoutMiddleware('web')
    ->name('og.image');
