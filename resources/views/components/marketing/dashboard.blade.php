@props(['compact' => false])
<div class="product-window {{ $compact ? 'product-window-compact' : '' }}" role="img" aria-label="{{ __('Обзор качества в Ovozmind AI. Записи разговоров, критерии оценки, жалобы и темы обращений.') }}">
    <div class="window-top"><span class="window-dots"><i></i><i></i><i></i></span><span>{{ __('ovozmind / обзор') }}</span></div>
    <div class="dashboard-body">
        <aside class="dashboard-sidebar" aria-hidden="true"><span class="mini-logo"><x-marketing.icon name="wave" /></span><span class="sidebar-active"><x-marketing.icon name="chart" /></span><x-marketing.icon name="phone" /><x-marketing.icon name="team" /><x-marketing.icon name="shield" /><span class="sidebar-bottom">O</span></aside>
        <div class="dashboard-content">
            <div class="dashboard-heading"><div><span class="micro-label">{{ __('Рабочее пространство') }}</span><strong>{{ __('Обзор качества') }}</strong></div><span class="period-chip">{{ __('По периодам') }}</span></div>
            <div class="metric-grid">
                <div><span>{{ __('Разговоры') }}</span><strong>{{ __('Записи') }}</strong><small>{{ __('Импорт и поиск') }}</small></div>
                <div><span>{{ __('Оценка качества') }}</span><strong>{{ __('Критерии') }}</strong><small class="positive">{{ __('По вашей методике') }}</small></div>
                <div><span>{{ __('Обращения') }}</span><strong>{{ __('Жалобы') }}</strong><small>{{ __('Признаки недовольства') }}</small></div>
            </div>
            <div class="chart-heading"><strong>{{ __('Динамика качества') }}</strong><span><i></i> {{ __('Средняя оценка') }}</span></div>
            <div class="quality-chart">
                <svg viewBox="0 0 500 145" preserveAspectRatio="none" aria-hidden="true"><defs><linearGradient id="chart-fill-{{ $compact ? 'hero' : 'preview' }}" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#fd6f63" stop-opacity=".24"/><stop offset="100%" stop-color="#fd6f63" stop-opacity="0"/></linearGradient></defs><path d="M0 25H500M0 72H500M0 120H500" stroke="#e9e9ed" stroke-dasharray="4 4"/><path class="chart-area" d="M0 110C35 112 35 68 72 76S120 120 160 75 210 80 250 53 305 90 343 41 395 69 430 25 473 48 500 15V145H0Z" fill="url(#chart-fill-{{ $compact ? 'hero' : 'preview' }})"/><path class="chart-line" pathLength="1" d="M0 110C35 112 35 68 72 76S120 120 160 75 210 80 250 53 305 90 343 41 395 69 430 25 473 48 500 15" fill="none" stroke="#fd6f63" stroke-width="3"/></svg>
                <div class="chart-x"><span>{{ __('Период наблюдения') }}</span><span>{{ __('Изменение оценки') }}</span></div>
            </div>
            <div class="dashboard-bottom"><div><strong>{{ __('Темы обращений') }}</strong><div class="topic-bars"><span style="--bar:44%;--bar-color:var(--brand)"></span><span style="--bar:32%;--bar-color:var(--ink)"></span><span style="--bar:24%;--bar-color:var(--lavender)"></span></div><span class="micro-label">{{ __('Консультации · Статус заявки · Другое') }}</span></div><div class="qa-note"><x-marketing.icon name="shield" /><span>{{ __('От оценки') }}<br><strong>{{ __('к фрагменту диалога') }}</strong></span></div></div>
        </div>
    </div>
</div>
