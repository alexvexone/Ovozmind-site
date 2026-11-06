<section id="platform" class="section-space dark-section preview-section">
    <div class="container">
        <x-marketing.section-heading eyebrow="Рабочее пространство" title="От показателей команды до отдельного звонка" description="Посмотрите, как меняется качество по командам. Откройте нужный разговор, чтобы понять, почему он получил такую оценку." centered />
        <div class="preview-tabs" role="tablist" aria-label="Разделы платформы">
            <button id="tab-dashboard" type="button" role="tab" aria-selected="true" aria-controls="panel-dashboard" data-preview="dashboard">Обзор качества</button>
            <button id="tab-interactions" type="button" role="tab" aria-selected="false" aria-controls="panel-interactions" tabindex="-1" data-preview="interactions">Разговоры</button>
            <button id="tab-team" type="button" role="tab" aria-selected="false" aria-controls="panel-team" tabindex="-1" data-preview="team">Команда</button>
        </div>
        <div class="preview-container">
            <div id="panel-dashboard" role="tabpanel" aria-labelledby="tab-dashboard" tabindex="0"><x-marketing.dashboard /></div>
            <div id="panel-interactions" role="tabpanel" aria-labelledby="tab-interactions" tabindex="0" hidden>
                <div class="demo-panel">
                    <div class="demo-panel-header"><h3>Журнал разговоров</h3></div>
                    <div class="demo-filter">Команды <span>Языки</span> Период</div>
                    <div class="table-scroll">
                        <table>
                            <thead><tr><th scope="col">Раздел</th><th scope="col">Содержание</th><th scope="col">Навигация</th></tr></thead>
                            <tbody>
                                <tr><td>Записи</td><td>Аудио и данные звонка</td><td>Фильтры по командам</td></tr>
                                <tr><td>Транскрипции</td><td>Реплики и временные метки</td><td>Поиск по тексту</td></tr>
                                <tr><td>Оценки качества</td><td>Результаты по вашим критериям</td><td>Переход к фрагменту</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="transcript-demo">
                        <div>
                            <span class="micro-label">Транскрипция</span>
                            <p>Найдите нужную реплику и прослушайте соответствующий фрагмент.</p>
                            <span class="audio-illustration"><x-marketing.icon name="wave" /> Запись разговора</span>
                        </div>
                        <div>
                            <span class="micro-label">Резюме и оценка</span>
                            <p>Узнайте тему, причину обращения и следующий шаг.</p>
                            <span class="score-badge">Критерии и обоснования</span>
                        </div>
                    </div>
                </div>
            </div>
            <div id="panel-team" role="tabpanel" aria-labelledby="tab-team" tabindex="0" hidden>
                <div class="demo-panel">
                    <div class="demo-panel-header"><h3>Аналитика команды</h3></div>
                    <p>Сравнивайте команды и операторов по одной методике оценки.</p>
                    <div class="table-scroll">
                        <table>
                            <thead><tr><th scope="col">Разрез</th><th scope="col">Показатель</th><th scope="col">Что показывает</th></tr></thead>
                            <tbody>
                                <tr><td>Подразделения</td><td>Динамика качества</td><td>Изменения по периодам</td></tr>
                                <tr><td>Команды</td><td>Выполнение критериев</td><td>Зоны развития</td></tr>
                                <tr><td>Операторы</td><td>Оценки разговоров</td><td>Повторяющиеся нарушения</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="team-insight">
                        <x-marketing.icon name="chart" />
                        <div><h3>Приоритеты обучения</h3><p>Посмотрите, какие критерии операторы чаще всего не выполняют, и подберите записи для разбора с командой.</p></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
