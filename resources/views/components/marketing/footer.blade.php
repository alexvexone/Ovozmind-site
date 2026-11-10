@props(['page' => 'landing'])
@php($sectionBase = $page === 'landing' ? '' : route('landing'))
<footer class="site-footer dark-section"><div class="container"><div class="footer-top"><div class="footer-brand"><a href="{{ route('landing') }}" aria-label="{{ __('Ovozmind AI — главная') }}"><x-marketing.brand /></a><p>{{ __('Речевая аналитика и контроль качества звонков для контакт-центров.') }}</p></div><nav aria-label="{{ __('Навигация в подвале') }}"><a href="{{ $sectionBase }}#features">{{ __('Возможности') }}</a><a href="{{ $sectionBase }}#how-it-works">{{ __('Как работает') }}</a><a href="{{ $sectionBase }}#industries">{{ __('Решения') }}</a></nav><nav aria-label="{{ __('Дополнительная навигация') }}"><a href="{{ $sectionBase }}#integrations">{{ __('Интеграции') }}</a><a href="{{ $sectionBase }}#faq">{{ __('Вопросы и ответы') }}</a><a href="{{ $sectionBase }}#contact">{{ __('Связаться с нами') }}</a></nav><div class="footer-contact">
    <x-marketing.languages-switcher :page="$page" />
    <x-marketing.contact-links />
    <nav class="footer-social" aria-label="{{ __('Социальные сети') }}">
        @foreach(config('marketing.social_links') as $network => $url)
            @if(str_starts_with($url ?? '', 'https://'))
                <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ $network }}">
                    <x-marketing.icon :name="$network === 'Telegram' ? 'send' : strtolower($network)" />
                </a>
            @endif
        @endforeach
    </nav>
</div></div><div class="footer-bottom"><span>© {{ now()->year }} {{ __('Ovozmind AI. Все права защищены.') }}</span><div><a href="{{ route('privacy') }}">{{ __('Конфиденциальность') }}</a><a href="{{ route('terms') }}">{{ __('Условия использования') }}</a></div></div></div></footer>
