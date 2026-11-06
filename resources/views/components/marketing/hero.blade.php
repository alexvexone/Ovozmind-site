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
                <div class="orbit orbit-one"></div><div class="orbit orbit-two"></div>
                <div class="signal-label"><span class="status-dot"></span> {{ __('Показатели контакт-центра') }}</div>
                <x-marketing.dashboard compact />
                <div class="floating-analysis"><span class="analysis-icon"><x-marketing.icon name="spark" /></span><div><span class="micro-label">{{ __('Краткое резюме') }}</span><strong>{{ __('Тема и итог разговора') }}</strong><span>{{ __('Причина обращения и следующий шаг') }}</span></div><span class="analysis-check">✓</span></div>
            </div>
        </div>
        <div class="hero-bottom"><span>{{ __('Для руководителей контакт-центров и служб качества') }}</span><a href="#how-it-works">{{ __('Как работает анализ') }} <span>↓</span></a></div>
    </div>
</section>
