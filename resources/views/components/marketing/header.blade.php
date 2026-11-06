@props(['page' => 'landing'])
@php($sectionBase = $page === 'landing' ? '' : route('landing'))
<header class="site-header">
    <div class="container header-inner">
        <a href="{{ route('landing') }}" aria-label="{{ __('Ovozmind AI — главная') }}"><x-marketing.brand /></a>
        <button type="button" class="menu-toggle" aria-controls="main-navigation" aria-expanded="false" aria-label="{{ __('Открыть меню') }}" data-close-label="{{ __('Закрыть меню') }}"><span></span><span></span><span></span></button>
        <nav id="main-navigation" class="main-navigation" aria-label="{{ __('Главная навигация') }}">
            @foreach(['features' => __('Возможности'), 'how-it-works' => __('Как работает'), 'industries' => __('Решения'), 'integrations' => __('Интеграции'), 'faq' => 'FAQ', 'contact' => __('Контакты')] as $anchor => $label)
                <a class="section-link" href="{{ $sectionBase }}#{{ $anchor }}">{{ $label }}</a>
            @endforeach
            <x-marketing.languages-switcher :page="$page" />
            <a href="{{ $sectionBase }}#contact" class="btn btn-dark-gray btn-rounded header-cta" data-event="demo_cta_clicked">{{ __('Обсудить задачу') }} <x-marketing.icon name="arrow" /></a>
        </nav>
    </div>
</header>
