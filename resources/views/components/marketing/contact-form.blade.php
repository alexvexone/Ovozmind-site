@props(['crmFormUrl'])

<section id="contact" class="section-space contact-section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5">
                <x-marketing.section-heading :eyebrow="__('Заявка')" :title="__('Обсудите задачу вашего контакт-центра')" :description="__('Оставьте рабочий контакт и опишите, что хотите улучшить. Мы свяжемся с вами, чтобы обсудить сценарий анализа звонков.')" />
                <div class="contact-detail"><span class="small-check">✓</span><span>{{ __('Выберем приоритетную задачу') }}</span></div>
                <div class="contact-detail"><span class="small-check">✓</span><span>{{ __('Обсудим, как подключить записи') }}</span></div>
                <div class="contact-detail"><span class="small-check">✓</span><span>{{ __('Согласуем, как оценить результат') }}</span></div>
                @if(config('marketing.contact_email'))
                    <a class="contact-email" href="mailto:{{ config('marketing.contact_email') }}">{{ config('marketing.contact_email') }}</a>
                @endif
            </div>
            <div class="col-lg-7">
                <form id="contact-form" class="contact-form" method="post" @if($crmFormUrl) action="{{ $crmFormUrl }}" @endif>
                    <fieldset @disabled(!$crmFormUrl)>
                        <input type="hidden" name="locale" value="{{ app()->getLocale() }}">
                        <input type="hidden" name="source_page" value="/{{ app()->getLocale() }}">
                        <input type="hidden" name="scenario" value="">
                        @foreach(['utm_source', 'utm_medium', 'utm_campaign'] as $utm)
                            <input type="hidden" name="{{ $utm }}" value="{{ mb_substr(is_string(request($utm)) ? request($utm) : '', 0, 100) }}">
                        @endforeach
                        <div class="row g-4">
                            @foreach([
                                ['name', __('Имя'), __('Как к вам обращаться'), 'text', 'given-name', 120, true],
                                ['company', __('Компания'), __('Название организации'), 'text', 'organization', 180, true],
                                ['email', __('Корпоративный email'), 'you@company.com', 'email', 'email', 254, false],
                                ['phone', __('Телефон'), '+998', 'tel', 'tel', 40, false],
                            ] as [$name, $label, $placeholder, $type, $autocomplete, $maxLength, $required])
                                <div class="col-sm-6">
                                    <label for="{{ $name }}">{{ $label }} @if($required)<span aria-hidden="true">*</span>@endif</label>
                                    <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}" placeholder="{{ $placeholder }}" autocomplete="{{ $autocomplete }}" maxlength="{{ $maxLength }}" @required($required) @if(in_array($name, ['email', 'phone'])) aria-describedby="contact-hint" @endif>
                                </div>
                            @endforeach
                            <p id="contact-hint" class="form-hint">{{ __('Укажите хотя бы один способ связи: email или телефон.') }}</p>
                            <div class="col-12">
                                <label for="message">{{ __('Задача контакт-центра') }} <span class="optional">{{ __('необязательно') }}</span></label>
                                <textarea id="message" name="message" rows="3" maxlength="3000" placeholder="{{ __('Цель, объём звонков и как вы сейчас оцениваете качество') }}"></textarea>
                            </div>
                        </div>
                        <label class="consent-label" for="consent">
                            <input id="consent" name="consent" type="checkbox" value="1" required>
                            <span>{{ __('Я согласен на обработку персональных данных для ответа на заявку в соответствии с') }} <a href="{{ route('privacy') }}" target="_blank" rel="noopener">{{ __('политикой конфиденциальности') }}</a>.</span>
                        </label>
                        <button type="submit" class="btn btn-dark-gray btn-rounded btn-extra-large">{{ __('Отправить заявку') }} <x-marketing.icon name="arrow" /></button>
                    </fieldset>
                    @if(!$crmFormUrl)
                        <p class="form-hint">{{ __('Приём заявок временно недоступен.') }}</p>
                    @endif
                </form>
            </div>
        </div>
    </div>
</section>
