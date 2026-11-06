# Ovozmind

Базовый проект на Laravel 13, PHP 8.5, PostgreSQL 18 и Redis 8.
Авторизация использует стандартный session guard `web` и Eloquent-модель `User`.
Экраны входа, регистрации и восстановления пароля пока не реализованы.

## Локальный запуск

```bash
cp .env.example .env
cp docker/.env.example docker/.env
docker compose --env-file docker/.env up -d --build
docker compose --env-file docker/.env exec app composer install
docker compose --env-file docker/.env exec app php artisan key:generate
docker compose --env-file docker/.env exec app php artisan migrate
```

В `.env` значения `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` и `REDIS_PASSWORD`
должны совпадать с настройками `POSTGRES_*` и `REDIS_PASSWORD` в `docker/.env`.
Имена хостов внутри Docker: `db` и `redis`. PostgreSQL доступен с хоста
на `127.0.0.1:5432`. Приложение: http://localhost, проверка здоровья: `/up`.

PostgreSQL хранит данные в `docker/db/.postgres18-data`. Старый каталог
`docker/db/.data` не используется и сохраняется без изменений.
Сессии и кеш по умолчанию хранятся в файлах в `storage/framework`.
Файлы приложения используют локальный диск, логи — `storage/logs/laravel.log`.
Задания выполняются синхронно (`QUEUE_CONNECTION=sync`), отдельный worker
отключён. Redis доступен как дополнительное подключение.

## Фронтенд

Blade, Tailwind CSS и Vite. Для сборки требуется Node.js 22.12+ или 24 LTS.

```bash
npm ci
npm run build
```

## Проверки

```bash
docker compose --env-file docker/.env exec app composer test
docker compose --env-file docker/.env exec app vendor/bin/pint --test
```

Тесты используют SQLite в памяти, отдельный тестовый ключ и кеш в памяти;
рабочая PostgreSQL не изменяется. Миграции и стандартный guard также проверены
на PostgreSQL 18.

## Сайт Ovozmind AI

Лендинг реализован на купленной теме **Crafto Application**. Открыть: [http://localhost/ru](http://localhost/ru).
Языковые URL `/ru`, `/uz`, `/en` подготовлены; по текущему заданию все тексты пока на русском и не вынесены в переводы. Пакеты Laravel Lang установлены.

После обновления проекта:

```bash
docker compose --env-file docker/.env exec -e XDEBUG_MODE=off app composer install
npm ci
npm run build
docker compose --env-file docker/.env exec -e XDEBUG_MODE=off app php artisan migrate
```

`npm run build` сначала сокращает CSS Crafto до используемых селекторов. Node.js 22.12+ обязателен. На машине с Node 20 можно временно использовать `npm exec --yes --package=node@22 -- node /usr/local/lib/node_modules/npm/bin/npm-cli.js run build`.
В CLI отключение Xdebug через `XDEBUG_MODE=off` предотвращает ожидание debug-клиента.

Форма сохраняет заявки в `contact_leads`. Без SMTP уведомления пропускаются с записью состояния, сами лиды сохраняются. Для писем нужен отдельный worker очереди `leads`. Форма в production требует утвержденной политики. Для локальной проверки форма доступна до её утверждения.

Архитектура, очередь, локализация, SEO, согласие на аналитику и перечень настроек перед запуском: [docs/marketing.md](docs/marketing.md).
Настройки добавлены в `.env.example`; существующий `.env` не менялся. Инструкции выше об общей очереди sync сохраняются: почтовые уведомления лендинга используют отдельное подключение `LEADS_QUEUE_CONNECTION=database`.
