@php
    $email = filter_var(trim((string) config('marketing.contact_email')), FILTER_VALIDATE_EMAIL);
    $phone = trim((string) config('marketing.contact_phone'));
    $dialNumber = preg_replace('/[^+\d]/', '', $phone);
    $hasPhone = preg_match('/^\+?[0-9]+$/D', $dialNumber);
    $telegram = trim((string) config('marketing.contact_telegram'));
    $telegram = rtrim(preg_replace('~^(?:(?:https?://)?t\.me/|@)~i', '', $telegram), '/');
    $hasTelegram = preg_match('/^[a-z0-9_]+$/iD', $telegram);
@endphp

@if($email || $hasTelegram || $hasPhone)
    <ul class="contact-links">
        @if($email)
            <li><a href="mailto:{{ $email }}"><x-marketing.icon name="mail" /><span>{{ $email }}</span></a></li>
        @endif
        @if($hasTelegram)
            <li><a href="https://t.me/{{ $telegram }}" aria-label="Telegram {{ '@'.$telegram }}"><x-marketing.icon name="send" /><span>{{ '@'.$telegram }}</span></a></li>
        @endif
        @if($hasPhone)
            <li><a href="tel:{{ $dialNumber }}"><x-marketing.icon name="phone" /><span>{{ $phone }}</span></a></li>
        @endif
    </ul>
@endif
