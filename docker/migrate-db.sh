#!/bin/bash

set -e

# Переключение в рабочий каталог
cd /var/www

# Ожидание PostgreSQL
if [ -n "$DB_HOST" ]; then
 echo "Waiting for database connection..."
 until nc -z -v -w30 "$DB_HOST" "${DB_PORT:-5432}"; do
   echo "Waiting for database..."
   sleep 1
 done
 echo "Database is up!"
fi

# Выполнение миграций
echo "Running migrations..."
php /var/www/artisan migrate --force

# Запуск supervisord
echo "Starting supervisord..."
exec /usr/bin/supervisord -c /etc/supervisord.conf
