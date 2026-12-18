#!/usr/bin/env bash
set -e

mkdir -p database storage/framework/sessions storage/framework/views storage/framework/cache/data storage/logs bootstrap/cache

if [ ! -f database/database.sqlite ]; then
    touch database/database.sqlite
fi

chmod -R 775 database storage bootstrap/cache

rm -rf public/storage
php artisan storage:link

php artisan config:clear
php artisan migrate --force
php artisan db:seed --force

exec php artisan serve --host=0.0.0.0 --port="${PORT:-10000}"
