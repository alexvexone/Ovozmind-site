@props(['page' => 'landing'])
<nav class="locale-switch" aria-label="{{ __('Язык сайта') }}">
    @foreach(config('marketing.locales') as $locale => $label)
        <a href="{{ route($page, ['locale' => $locale]) }}" class="{{ app()->getLocale() === $locale ? 'is-active' : '' }}" @if(app()->getLocale() === $locale) aria-current="page" @endif data-language="{{ $locale }}" aria-label="{{ ['ru' => 'Русский', 'uz' => 'O‘zbekcha', 'en' => 'English'][$locale] }}">{{ $label }}</a>
    @endforeach
</nav>
