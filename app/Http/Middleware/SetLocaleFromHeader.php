<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocaleFromHeader
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Берем язык из заголовка X-Locale или Accept-Language
        $locale = $request->header('X-Locale', $request->header('Accept-Language'));

        // Если язык поддерживается в config/app.php
        if ($locale && in_array($locale, config('app.supported_locales', []))) {
            if ($locale == 'uz') {
                $locale = 'uz_Latn';
            }

            App::setLocale($locale);
        }

        return $next($request);

    }
}
