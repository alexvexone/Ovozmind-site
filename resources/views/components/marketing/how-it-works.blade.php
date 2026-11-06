<section id="how-it-works" class="section-space">
    <div class="container">
        <x-marketing.section-heading eyebrow="Как это работает" title="Как звонок попадает в отчёт" description="Платформа обрабатывает записи по согласованной методике и собирает результаты по операторам, командам и темам обращений." />
        <ol class="process-grid">
            @foreach([
                ['file', 'Получение записей', 'Записи поступают в платформу согласованным способом.'],
                ['wave', 'Расшифровка', 'Платформа преобразует речь в текст с отметками времени.'],
                ['spark', 'Анализ разговора', 'Определяет тему и причину обращения, формирует краткое резюме.'],
                ['shield', 'Оценка качества', 'Проверяет звонок по вашим критериям. Специалист может сверить оценку с записью.'],
                ['chart', 'Отчёт по результатам', 'Руководитель видит, как меняется качество и какие обращения повторяются.'],
            ] as [$icon, $title, $description])
                <li><div class="process-top"><span class="process-index">0{{ $loop->iteration }}</span><x-marketing.icon :name="$icon" /></div><h3>{{ $title }}</h3><p>{{ $description }}</p></li>
            @endforeach
        </ol>
    </div>
</section>
