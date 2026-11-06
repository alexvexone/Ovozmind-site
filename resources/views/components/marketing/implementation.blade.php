<section id="pilot" class="section-space"><div class="container"><div class="section-heading-row"><x-marketing.section-heading eyebrow="Пилотный проект" title="Оцените результат на ваших звонках" /><a href="#contact" class="btn btn-dark-gray btn-rounded" data-event="pilot_cta_clicked">Обсудить пилот <x-marketing.icon name="arrow" /></a></div><ol class="implementation-grid">
@foreach([
    ['Цель и показатель', 'Выбираем задачу и показатель результата, например долю проверенных звонков или время разбора записи.'],
    ['Выборка и критерии', 'Согласуем, какие записи использовать, как оценивать разговоры и какие требования к данным учесть.'],
    ['Сверка оценок', 'Сопоставляем результаты платформы с оценками специалистов и разбираем расхождения по записям.'],
    ['План подключения', 'По итогам определяем объём обработки, необходимые интеграции и порядок внедрения.'],
] as [$title, $text])
<li><span>0{{ $loop->iteration }}</span><h3>{{ $title }}</h3><p>{{ $text }}</p></li>
@endforeach
</ol></div></section>
