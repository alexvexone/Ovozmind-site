@php
    $oldValue = static function (string $key, string $default = '') {
        $value = old($key);

        return is_scalar($value) ? $value : $default;
    };
    $recaptchaEnabled = config('services.recaptcha.enabled');
@endphp

<section id="contact" class="section-space contact-section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5">
                <x-marketing.section-heading :eyebrow="__('Заявка')" :title="__('Запросите демо для вашего контакт-центра')" :description="__('Оставьте рабочий контакт и расскажите, что хотите улучшить. Мы свяжемся с вами, чтобы согласовать демонстрацию.')" />
                <div class="contact-detail"><span class="small-check">✓</span><span>{{ __('Выберем приоритетную задачу') }}</span></div>
                <div class="contact-detail"><span class="small-check">✓</span><span>{{ __('Обсудим, как подключить записи') }}</span></div>
                <div class="contact-detail"><span class="small-check">✓</span><span>{{ __('Согласуем, как оценить результат') }}</span></div>
                <x-marketing.contact-links />
            </div>
            <div class="col-lg-7">
                <form id="contact-form" class="contact-form" method="post" action="{{ route('contact.submit', absolute: false) }}"
                    @if($recaptchaEnabled) data-recaptcha-site-key="{{ config('services.recaptcha.site_key') }}" data-recaptcha-action="{{ \App\Support\ContactRecaptcha::ACTION }}" @endif>
                    @csrf
                    @if(session('contact_sent'))
                        <p class="form-feedback form-feedback-success" role="status">{{ session('contact_sent') }}</p>
                    @elseif($errors->has('delivery'))
                        <p class="form-feedback form-feedback-error" role="alert">{{ $errors->first('delivery') }} {{ __('Введённые данные остались в форме.') }}</p>
                    @elseif($errors->has('recaptcha_token'))
                        <p class="form-feedback form-feedback-error" role="alert">{{ $errors->first('recaptcha_token') }}</p>
                    @elseif($errors->any())
                        <p class="form-feedback form-feedback-error" role="alert">{{ __('Проверьте данные и отправьте заявку ещё раз.') }}</p>
                    @endif
                    @if($recaptchaEnabled)
                        <input type="hidden" name="recaptcha_token">
                        <p class="form-feedback form-feedback-error" data-recaptcha-error role="alert" tabindex="-1" hidden>{{ __('Не удалось загрузить reCAPTCHA. Попробуйте отправить заявку ещё раз.') }}</p>
                        <noscript><p class="form-feedback form-feedback-error">{{ __('Включите JavaScript, чтобы пройти проверку reCAPTCHA.') }}</p></noscript>
                    @endif
                    <input type="hidden" name="scenario" value="{{ $errors->has('scenario') ? '' : $oldValue('scenario') }}">
                    @foreach(['utm_source', 'utm_medium', 'utm_campaign'] as $utm)
                        @php
                            $utmValue = mb_substr(is_string(request($utm)) ? request($utm) : '', 0, 100);
                        @endphp
                        <input type="hidden" name="{{ $utm }}" value="{{ $errors->has($utm) ? $utmValue : $oldValue($utm, $utmValue) }}">
                    @endforeach
                    <div class="row g-4">
                        @foreach([
                            ['name', __('Имя'), __('Как к вам обращаться'), 'text', 'given-name', 120, true],
                            ['company', __('Компания'), __('Название организации'), 'text', 'organization', 180, true],
                            ['email', 'Email', 'you@company.com', 'email', 'email', 254, false],
                            ['phone', __('Телефон'), '+998 99 123 45 67', 'tel', 'tel', 40, false],
                        ] as [$name, $label, $placeholder, $type, $autocomplete, $maxLength, $required])
                            @php
                                $fieldError = $errors->first($name);
                                $description = in_array($name, ['email', 'phone']) ? 'contact-hint' : '';
                                if ($fieldError) {
                                    $description = trim($description.' contact-error-'.$name);
                                }
                            @endphp
                            <div class="col-sm-6">
                                <label for="{{ $name }}">{{ $label }} @if($required)<span aria-hidden="true">*</span>@endif</label>
                                <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}" value="{{ $oldValue($name) }}" placeholder="{{ $placeholder }}" autocomplete="{{ $autocomplete }}" maxlength="{{ $maxLength }}" @required($required) @if($fieldError) aria-invalid="true" @endif @if($description) aria-describedby="{{ $description }}" @endif>
                                @if($fieldError)
                                    <p id="contact-error-{{ $name }}" class="form-field-error">{{ $fieldError }}</p>
                                @endif
                            </div>
                        @endforeach
                        <p id="contact-hint" class="form-hint">{{ __('Укажите хотя бы один способ связи: email или телефон.') }}</p>
                        <div class="col-12">
                            <label for="message">{{ __('Задача контакт-центра') }} <span class="optional">{{ __('необязательно') }}</span></label>
                            <textarea id="message" name="message" rows="3" maxlength="3000" placeholder="{{ __('Цель, объем звонков и как вы сейчас оцениваете качество') }}" @if($errors->has('message')) aria-invalid="true" aria-describedby="contact-error-message" @endif>{{ $oldValue('message') }}</textarea>
                            @error('message')
                                <p id="contact-error-message" class="form-field-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <label class="consent-label" for="consent">
                        <input id="consent" name="consent" type="checkbox" value="1" @checked((string) $oldValue('consent') === '1') required @if($errors->has('consent')) aria-invalid="true" aria-describedby="contact-error-consent" @endif>
                        <span>{{ __('Я согласен на обработку персональных данных для ответа на заявку в соответствии с') }} <a href="{{ route('privacy') }}" target="_blank" rel="noopener">{{ __('политикой конфиденциальности') }}</a>.</span>
                    </label>
                    @error('consent')
                        <p id="contact-error-consent" class="form-field-error">{{ $message }}</p>
                    @enderror
                    <button type="submit" class="btn btn-dark-gray btn-rounded btn-extra-large">
                        <span data-contact-idle>{{ __('Отправить заявку') }} <x-marketing.icon name="arrow" /></span>
                        <span data-contact-pending hidden>{{ __('Отправляем заявку…') }}</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
