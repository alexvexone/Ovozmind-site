# Blank template - Пустой шаблон для микросервисов на Laravel

Это API-сервис для быстрого развертывания новых сервисов, построенных на фреймворке Laravel.

## Технологии

*   **Фреймворк:** [Laravel 12](https://laravel.com/)
*   **Язык:** PHP 8.3
*   **Окружение для разработки:** Docker
*   **Мониторинг ошибок:** [Sentry](https://sentry.multidev.uz/organizations/multi/projects/sms-gw)

## Локальное развертывание

### Первый запуск

1.  Клонируйте репозиторий

2.  Скопируйте и настройте файлы .env с переменными окружения приложения:

    ```bash
    cp ./docker/.env.example ./docker/.env
    cp .env.example .env
    ```

3.  **Запустите Docker:**

    ```bash
    docker compose --env-file ./docker/.env up -d
    ```

4. **Подключитель к рабочему контейнеру app:**
   ```bash
   docker ps
   docker exec -it container_id sh
   ```

3.  **Установите зависимости Composer:**
    ```bash
    composer i
    ```

4.  **Сгенерируйте ключ приложения:**
    ```bash
    php artisan key:generate
    ```

5.  **Выполните миграции базы данных:**
    ```bash
    php artisan migrate
    ```

### Работа с проектом

    **Запуск**
    ```bash
    docker compose --env-file ./docker/.env up -d
    ```
    **Остановка**
    ```bash
    docker compose --env-file ./docker/.env down
    ```
