<section class="hero cover-background" style="--hero-art: url('{{ asset('vendor/crafto/images/demo-application-home-banner.jpg') }}')">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 hero-copy">
                <span class="eyebrow"><span class="status-dot"></span> {{ __('Речевая аналитика для контакт-центров') }}</span>
                <h1>{{ __('Контроль') }} <span class="accent-text">{{ __('качества звонков') }}</span></h1>
                <p class="hero-description">{{ __('Ovozmind AI оценивает звонки по стандартам вашей компании. Узнайте, по каким причинам клиенты обращаются чаще всего, где операторы отклоняются от стандартов и чему их стоит обучать.') }}</p>
                <div class="hero-actions">
                    <a class="btn btn-dark-gray btn-rounded btn-extra-large" href="#contact" data-event="demo_cta_clicked">{{ __('Обсудить задачу') }} <x-marketing.icon name="arrow" /></a>
                    <a class="text-link" href="#features">{{ __('Возможности платформы') }} <span>↗</span></a>
                </div>
                <div class="hero-points"><span><x-marketing.icon name="check" /> {{ __('Русский и узбекский') }}</span><span><x-marketing.icon name="check" /> {{ __('Ваши критерии оценки') }}</span><span><x-marketing.icon name="check" /> {{ __('Проверка по записи') }}</span></div>
            </div>
            <div class="col-lg-6 hero-visual">
                <div class="signal-field" aria-hidden="true">
                    <div class="orbit orbit-one"></div><div class="orbit orbit-two"></div>
                    <svg class="signal-network" viewBox="0 0 640 640" preserveAspectRatio="xMidYMin meet" fill="none" focusable="false">
                        <g class="signal-connections">
                            <path d="M28 320C28 176 148 54 320 54S612 176 612 320"/>
                            <path d="M34 160C158 160 154 92 244 92H446C544 92 614 164 614 244V440"/>
                            <path d="M52 422C52 518 146 574 260 574H472C552 574 612 514 612 420"/>
                            <path d="M82 264H136M510 194H580M478 540V588"/>
                        </g>
                        <path class="signal-trace" pathLength="1" d="M34 160C158 160 154 92 244 92H446C544 92 614 164 614 244V440"/>
                        <g class="signal-nodes">
                            <circle cx="34" cy="160" r="5"/>
                            <circle cx="244" cy="92" r="5"/>
                            <circle cx="446" cy="92" r="5"/>
                            <circle cx="614" cy="244" r="5"/>
                            <circle cx="614" cy="440" r="5"/>
                            <circle cx="260" cy="574" r="4"/>
                            <circle cx="472" cy="574" r="4"/>
                        </g>
                    </svg>
                </div>
                <div class="signal-label">
                    <span class="status-dot"></span> {{ __('Показатели контакт-центра') }}
                    <span class="signal-wave" aria-hidden="true">
                        @foreach([6, 12, 20, 10, 26, 16, 8, 22, 14, 6, 18, 10] as $height)
                            <i style="--signal-height: {{ $height }}px; --signal-delay: {{ $loop->index * 65 }}ms"></i>
                        @endforeach
                    </span>
                </div>
                <x-marketing.dashboard compact />
                <div class="floating-analysis"><span class="analysis-icon"><x-marketing.icon name="spark" /></span><div><span class="micro-label">{{ __('Краткое резюме') }}</span><strong>{{ __('Тема и итог разговора') }}</strong><span>{{ __('Причина обращения и следующий шаг') }}</span></div><span class="analysis-check">✓</span></div>
            </div>
        </div>
        <div class="hero-bottom"><span>{{ __('Для руководителей контакт-центров и служб качества') }}</span><a href="#how-it-works">{{ __('Как работает анализ') }} <span>↓</span></a></div>
    </div>
</section>
