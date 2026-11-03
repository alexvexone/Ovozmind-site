#!/bin/bash

# /usr/bin/supervisord
set -e

# Переключение в рабочий каталог
cd /var/www

# Ожидание базы данных (MySQL/PostgreSQL)
if [ -n "$DB_HOST" ]; then
 echo "Waiting for database connection..."
 until nc -z -v -w30 "$DB_HOST" 3306; do
   echo "Waiting for database..."
   sleep 1
 done
 echo "Database is up!"
fi

# Выполнение миграций
echo "Running migrations..."
php /var/www/artisan migrate --force

# Удаление старого сокета Supervisor
if [ -S /home/nginx/run/supervisor.sock ]; then
  echo "Removing old supervisor socket..."
  rm -f /home/nginx/run/supervisor.sock
fi

# Запуск supervisord
echo "Starting supervisord..."
exec /usr/bin/supervisord -c /etc/supervisord.conf

# Запуск переданных команд (например, supervisord)
exec "$@"
