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
