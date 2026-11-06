<section id="platform" class="section-space dark-section preview-section">
    <div class="container">
        <x-marketing.section-heading :eyebrow="__('Рабочее пространство')" :title="__('От показателей команды до отдельного звонка')" :description="__('Посмотрите, как меняется качество по командам. Откройте нужный разговор, чтобы понять, почему он получил такую оценку.')" centered />
        <div class="preview-tabs" role="tablist" aria-label="{{ __('Разделы платформы') }}">
            <button id="tab-dashboard" type="button" role="tab" aria-selected="true" aria-controls="panel-dashboard" data-preview="dashboard">{{ __('Обзор качества') }}</button>
            <button id="tab-interactions" type="button" role="tab" aria-selected="false" aria-controls="panel-interactions" tabindex="-1" data-preview="interactions">{{ __('Разговоры') }}</button>
            <button id="tab-team" type="button" role="tab" aria-selected="false" aria-controls="panel-team" tabindex="-1" data-preview="team">{{ __('Команда') }}</button>
        </div>
        <div class="preview-container">
            <div id="panel-dashboard" role="tabpanel" aria-labelledby="tab-dashboard" tabindex="0"><x-marketing.dashboard /></div>
            <div id="panel-interactions" role="tabpanel" aria-labelledby="tab-interactions" tabindex="0" hidden>
                <div class="demo-panel">
                    <div class="demo-panel-header"><h3>{{ __('Журнал разговоров') }}</h3></div>
                    <div class="demo-filter">{{ __('Команды') }} <span>{{ __('Языки') }}</span> {{ __('Период') }}</div>
                    <div class="table-scroll">
                        <table>
                            <thead><tr><th scope="col">{{ __('Раздел') }}</th><th scope="col">{{ __('Содержание') }}</th><th scope="col">{{ __('Навигация') }}</th></tr></thead>
                            <tbody>
                                <tr><td>{{ __('Записи') }}</td><td>{{ __('Аудио и данные звонка') }}</td><td>{{ __('Фильтры по командам') }}</td></tr>
                                <tr><td>{{ __('Транскрипции') }}</td><td>{{ __('Реплики и временные метки') }}</td><td>{{ __('Поиск по тексту') }}</td></tr>
                                <tr><td>{{ __('Оценки качества') }}</td><td>{{ __('Результаты по вашим критериям') }}</td><td>{{ __('Переход к фрагменту') }}</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="transcript-demo">
                        <div>
                            <span class="micro-label">{{ __('Транскрипция') }}</span>
                            <p>{{ __('Найдите нужную реплику и прослушайте соответствующий фрагмент.') }}</p>
                            <span class="audio-illustration"><x-marketing.icon name="wave" /> {{ __('Запись разговора') }}</span>
                        </div>
                        <div>
                            <span class="micro-label">{{ __('Резюме и оценка') }}</span>
                            <p>{{ __('Узнайте тему, причину обращения и следующий шаг.') }}</p>
                            <span class="score-badge">{{ __('Критерии и обоснования') }}</span>
                        </div>
                    </div>
                </div>
            </div>
            <div id="panel-team" role="tabpanel" aria-labelledby="tab-team" tabindex="0" hidden>
                <div class="demo-panel">
                    <div class="demo-panel-header"><h3>{{ __('Аналитика команды') }}</h3></div>
                    <p>{{ __('Сравнивайте команды и операторов по одной методике оценки.') }}</p>
                    <div class="table-scroll">
                        <table>
                            <thead><tr><th scope="col">{{ __('Разрез') }}</th><th scope="col">{{ __('Показатель') }}</th><th scope="col">{{ __('Что показывает') }}</th></tr></thead>
                            <tbody>
                                <tr><td>{{ __('Подразделения') }}</td><td>{{ __('Динамика качества') }}</td><td>{{ __('Изменения по периодам') }}</td></tr>
                                <tr><td>{{ __('Команды') }}</td><td>{{ __('Выполнение критериев') }}</td><td>{{ __('Зоны развития') }}</td></tr>
                                <tr><td>{{ __('Операторы') }}</td><td>{{ __('Оценки разговоров') }}</td><td>{{ __('Повторяющиеся нарушения') }}</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="team-insight">
                        <x-marketing.icon name="chart" />
                        <div><h3>{{ __('Приоритеты обучения') }}</h3><p>{{ __('Посмотрите, какие критерии операторы чаще всего не выполняют, и подберите записи для разбора с командой.') }}</p></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
