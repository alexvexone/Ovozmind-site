@props(['submissionToken'])
<section id="contact" class="section-space contact-section"><div class="container"><div class="row g-5"><div class="col-lg-5"><x-marketing.section-heading eyebrow="Заявка" title="Обсудите задачу вашего контакт-центра" description="Оставьте рабочий контакт и опишите, что хотите улучшить. Мы свяжемся с вами, чтобы обсудить сценарий анализа звонков." /><div class="contact-detail"><span class="small-check">✓</span><span>Выберем приоритетную задачу</span></div><div class="contact-detail"><span class="small-check">✓</span><span>Обсудим, как подключить записи</span></div><div class="contact-detail"><span class="small-check">✓</span><span>Согласуем, как оценить результат</span></div>@if(config('marketing.contact_email'))<a class="contact-email" href="mailto:{{ config('marketing.contact_email') }}">{{ config('marketing.contact_email') }}</a>@endif</div>
<div class="col-lg-7"><form id="contact-form" class="contact-form" action="{{ route('contact.store') }}" method="post" novalidate>
    @csrf
    <input type="hidden" name="submission_token" value="{{ $submissionToken }}">
    <input type="hidden" name="locale" value="{{ app()->getLocale() }}">
    <input type="hidden" name="source_page" value="/{{ app()->getLocale() }}">
    <input type="hidden" name="scenario" value="{{ old('scenario') }}">
    @foreach(['utm_source', 'utm_medium', 'utm_campaign'] as $utm)<input type="hidden" name="{{ $utm }}" value="{{ mb_substr(is_string(request($utm)) ? request($utm) : '', 0, 100) }}">@endforeach
    <div class="honeypot" aria-hidden="true"><label for="website">Ваш сайт</label><input id="website" name="website" type="text" tabindex="-1" autocomplete="off"></div>
    <div class="form-status {{ session('contact_success') ? 'is-success' : '' }}" role="status" aria-live="polite" tabindex="-1" @if(!session('contact_success') && !$errors->any()) hidden @endif>{{ session('contact_success') }}@if($errors->any())<p>Проверьте данные формы.</p><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>@endif</div>
    <div class="row g-4">
    @foreach([
        ['name', 'Имя', 'Как к вам обращаться', 'text', 'given-name', true],
        ['company', 'Компания', 'Название организации', 'text', 'organization', true],
        ['email', 'Корпоративный email', 'you@company.com', 'email', 'email', false],
        ['phone', 'Телефон', '+998', 'tel', 'tel', false],
    ] as [$name, $label, $placeholder, $type, $autocomplete, $required])
        <div class="col-sm-6"><label for="{{ $name }}">{{ $label }} @if($required)<span aria-hidden="true">*</span>@endif</label><input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}" placeholder="{{ $placeholder }}" autocomplete="{{ $autocomplete }}" value="{{ old($name) }}" maxlength="{{ ['name' => 120, 'company' => 180, 'email' => 254, 'phone' => 40][$name] }}" aria-describedby="error-{{ $name }}{{ in_array($name, ['email', 'phone']) ? ' contact-hint' : '' }}" @if($required) required @endif><span class="field-error" id="error-{{ $name }}">@error($name){{ $message }}@enderror</span></div>
    @endforeach
    <p id="contact-hint" class="form-hint">Укажите хотя бы один способ связи: email или телефон.</p>
    <div class="col-12"><label for="message">Задача контакт-центра <span class="optional">необязательно</span></label><textarea id="message" name="message" rows="3" maxlength="3000" placeholder="Цель, объём звонков и как вы сейчас оцениваете качество" aria-describedby="error-message">{{ old('message') }}</textarea><span class="field-error" id="error-message">@error('message'){{ $message }}@enderror</span></div>
    </div>
    <label class="consent-label" for="consent"><input id="consent" name="consent" type="checkbox" value="1" @checked(old('consent')) required aria-describedby="error-consent"><span>Я согласен на обработку персональных данных для ответа на заявку в соответствии с <a href="{{ route('privacy') }}" target="_blank" rel="noopener">политикой конфиденциальности</a>.</span></label><span class="field-error" id="error-consent">@error('consent'){{ $message }}@enderror</span>
    <button type="submit" class="btn btn-dark-gray btn-rounded btn-extra-large">Отправить заявку <x-marketing.icon name="arrow" /></button>
</form></div></div></div></section>
