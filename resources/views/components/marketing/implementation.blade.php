<section id="pilot" class="section-space"><div class="container"><div class="section-heading-row"><x-marketing.section-heading :eyebrow="__('Пилотный проект')" :title="__('Оцените результат на ваших звонках')" /><a href="#contact" class="btn btn-dark-gray btn-rounded" data-event="pilot_cta_clicked">{{ __('Обсудить пилот') }} <x-marketing.icon name="arrow" /></a></div><ol class="implementation-grid">
@foreach([
    [__('Цель и показатель'), __('Выбираем задачу и показатель результата, например долю проверенных звонков или время разбора записи.')],
    [__('Выборка и критерии'), __('Согласуем, какие записи использовать, как оценивать разговоры и какие требования к данным учесть.')],
    [__('Сверка оценок'), __('Сопоставляем результаты платформы с оценками специалистов и разбираем расхождения по записям.')],
    [__('План подключения'), __('По итогам определяем объем обработки, необходимые интеграции и порядок внедрения.')],
] as [$title, $text])
<li><span>0{{ $loop->iteration }}</span><h3>{{ $title }}</h3><p>{{ $text }}</p></li>
@endforeach
</ol></div></section>
