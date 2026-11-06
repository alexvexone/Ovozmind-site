<?php

namespace App\Support;

class MarketingSeo
{
    public static function indexableLocales(string $page): array
    {
        if (! config('marketing.indexable') || ($page !== 'landing' && ! config('marketing.legal.'.$page.'_approved'))) {
            return [];
        }

        return array_intersect(config('marketing.translated_locales'), array_keys(config('marketing.locales')));
    }

    public static function languageTag(string $locale): string
    {
        return $locale === 'uz' ? 'uz-Latn' : $locale;
    }

    public static function alternateUrls(string $page, array $locales): array
    {
        $alternates = [];

        foreach ($locales as $locale) {
            $alternates[self::languageTag($locale)] = self::url($page, ['locale' => $locale]);
        }

        if (isset($alternates['ru'])) {
            $alternates['x-default'] = $alternates['ru'];
        }

        return $alternates;
    }

    public static function url(string $route, array $parameters): string
    {
        return rtrim(config('app.url'), '/').route($route, $parameters, false);
    }
}
