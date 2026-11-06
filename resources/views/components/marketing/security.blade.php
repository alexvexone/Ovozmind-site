<section id="security" class="section-space surface-section"><div class="container"><div class="row g-5"><div class="col-lg-5"><span class="security-symbol"><x-marketing.icon name="shield" /></span><x-marketing.section-heading eyebrow="Безопасность данных" title="Доступ к записям и обработка звонков" description="До пилота согласуем с вашей командой, кто получит доступ к записям, где будут обрабатываться данные и какие действия нужно фиксировать." /></div><div class="col-lg-7 security-grid">
@foreach([
    ['Доступ сотрудников', 'Определяем, кому нужны записи, расшифровки и отчёты. Доступ зависит от назначенных разрешений.'],
    ['Разделение данных', 'В платформе предусмотрено разделение данных разных организаций.'],
    ['Внешние сервисы', 'Согласуем, какие сервисы могут участвовать в обработке записей и расшифровок.'],
    ['Журнал действий', 'Уточняем, какие действия сотрудников и администраторов нужно фиксировать.'],
] as [$title, $text])<article><x-marketing.icon name="check" /><h3>{{ $title }}</h3><p>{{ $text }}</p></article>@endforeach
</div></div></div></section>
