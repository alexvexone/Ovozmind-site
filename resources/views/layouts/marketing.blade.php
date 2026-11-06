<!doctype html>
<html lang="{{ $languageTag }}" data-locale="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <meta name="robots" content="{{ $indexable ? 'index,follow' : 'noindex,nofollow' }}">
    <link rel="canonical" href="{{ $canonical }}">
    @foreach($alternateUrls as $language => $href)
        <link rel="alternate" hreflang="{{ $language }}" href="{{ $href }}">
    @endforeach
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Ovozmind AI">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:locale" content="{{ config('marketing.og_locales.'.app()->getLocale()) }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $description }}">
    <meta name="twitter:image" content="{{ $ogImage }}">
    <meta property="og:image:alt" content="{{ $title }}">
    <script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'WebSite', 'name' => 'Ovozmind AI', 'url' => $siteUrl], JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
    @if(config('marketing.analytics.search_console'))
        <meta name="google-site-verification" content="{{ config('marketing.analytics.search_console') }}">
    @endif
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="16x16 32x32 48x48">
    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('images/icons/favicon-96.png') }}">
    <link rel="icon" type="image/svg+xml" sizes="any" href="{{ asset('images/favicon.svg') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/icons/apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <link rel="stylesheet" href="{{ asset('vendor/crafto/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/crafto/css/style.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/crafto/css/responsive.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/crafto/css/application.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="ovozmind" data-analytics-enabled="{{ config('marketing.analytics.enabled') ? 'true' : 'false' }}" data-ga4-id="{{ config('marketing.analytics.ga4_id') }}" data-gtm-id="{{ config('marketing.analytics.gtm_id') }}">
    <a class="skip-link" href="#main">{{ __('Перейти к содержимому') }}</a>
    <x-marketing.header :page="$page" />
    <main id="main">@yield('content')</main>
    <x-marketing.footer :page="$page" />
    @if(config('marketing.analytics.enabled') && (config('marketing.analytics.ga4_id') || config('marketing.analytics.gtm_id')))
        <aside class="analytics-consent" aria-label="{{ __('Настройки аналитики') }}" hidden>
            <p>{{ __('Разрешить обезличенную аналитику посещений? Это помогает улучшать сайт.') }} <a href="{{ route('privacy') }}">{{ __('Политика конфиденциальности') }}</a></p>
            <button type="button" data-consent="accepted" class="btn btn-dark-gray">{{ __('Разрешить') }}</button>
            <button type="button" data-consent="declined" class="btn btn-transparent-light-gray">{{ __('Отклонить') }}</button>
        </aside>
    @endif
</body>
</html>
