<section id="integrations" class="section-space"><div class="container"><div class="row g-5 align-items-start"><div class="col-lg-5"><x-marketing.section-heading :eyebrow="__('Интеграции')" :title="__('Подключение к вашей телефонии и CRM')" :description="__('Подберём, как передавать записи звонков на анализ и какие результаты нужны в ваших системах.')" /><div class="integration-core"><x-marketing.brand /><span>{{ __('Телефония ↔ Аналитика ↔ CRM') }}</span></div><p class="section-note">{{ __('Для пилота можно начать с согласованной выборки звонков. Способ передачи записей уточним с вашей командой.') }}</p></div><div class="col-lg-7 integration-list">
@foreach(config('marketing.integrations') as $integration)
    <article class="integration-item">
        <span class="micro-label">{{ __($integration['type']) }}</span>
        <h3>{{ __($integration['name']) }}</h3>
        <p>{{ __($integration['description']) }}</p>
    </article>
@endforeach
</div></div></div></section>
