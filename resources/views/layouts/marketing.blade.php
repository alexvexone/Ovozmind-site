<!doctype html>
<html lang="{{ config('marketing.content_locale') }}" data-locale="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <meta name="robots" content="{{ config('marketing.indexable') && in_array(app()->getLocale(), config('marketing.translated_locales')) && ($page === 'landing' || config('marketing.legal.'.$page.'_approved')) ? 'index,follow' : 'noindex,nofollow' }}">
    <link rel="canonical" href="{{ route($page, ['locale' => app()->getLocale()]) }}">
    @foreach(config('marketing.translated_locales') as $alternate)
        <link rel="alternate" hreflang="{{ $alternate === 'uz' ? 'uz-Latn' : $alternate }}" href="{{ route($page, ['locale' => $alternate]) }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ route($page, ['locale' => 'ru']) }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Ovozmind AI">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ route($page, ['locale' => app()->getLocale()]) }}">
    <meta property="og:locale" content="ru_RU">
    <meta property="og:image" content="{{ asset('images/og-cover.png') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $description }}">
    <meta name="twitter:image" content="{{ asset('images/og-cover.png') }}">
    <meta property="og:image:alt" content="Ovozmind AI — речевая аналитика для контакт-центров">
    <script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'WebSite', 'name' => 'Ovozmind AI', 'url' => route('landing', ['locale' => 'ru'])], JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
    @if(config('marketing.analytics.search_console'))
        <meta name="google-site-verification" content="{{ config('marketing.analytics.search_console') }}">
    @endif
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('vendor/crafto/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/crafto/css/style.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/crafto/css/responsive.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/crafto/css/application.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="ovozmind" data-analytics-enabled="{{ config('marketing.analytics.enabled') ? 'true' : 'false' }}" data-ga4-id="{{ config('marketing.analytics.ga4_id') }}" data-gtm-id="{{ config('marketing.analytics.gtm_id') }}">
    <a class="skip-link" href="#main">Перейти к содержимому</a>
    <x-marketing.header :page="$page" />
    <main id="main">@yield('content')</main>
    <x-marketing.footer :page="$page" />
    @if(config('marketing.analytics.enabled') && (config('marketing.analytics.ga4_id') || config('marketing.analytics.gtm_id')))
        <aside class="analytics-consent" aria-label="Настройки аналитики" hidden>
            <p>Разрешить обезличенную аналитику посещений? Это помогает улучшать сайт. <a href="{{ route('privacy') }}">Политика конфиденциальности</a></p>
            <button type="button" data-consent="accepted" class="btn btn-dark-gray">Разрешить</button>
            <button type="button" data-consent="declined" class="btn btn-transparent-light-gray">Отклонить</button>
        </aside>
    @endif
</body>
</html>
