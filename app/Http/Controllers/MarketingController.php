<?php

namespace App\Http\Controllers;

use App\Support\MarketingSeo;
use Illuminate\View\View;

class MarketingController extends Controller
{
    public function landing(): View
    {
        $url = config('marketing.crm_form_url');
        $parts = is_string($url) && filter_var($url, FILTER_VALIDATE_URL) ? parse_url($url) : [];
        $canSubmit = ($parts['scheme'] ?? null) === 'https'
            && ! isset($parts['user'])
            && ! isset($parts['pass'])
            && (! app()->isProduction() || config('marketing.legal.privacy_approved'));

        return $this->page('landing')->with('crmFormUrl', $canSubmit ? $url : null);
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
