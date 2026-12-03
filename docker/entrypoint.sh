#!/bin/sh
set -e
cd /var/www/html

[ -f .env ] || cp .env.example .env
if [ -z "$APP_KEY" ]; then
  php artisan key:generate --force
fi

php artisan migrate --seed --force
php artisan storage:link || true

exec php artisan serve --host=0.0.0.0 --port=${PORT:-8000}
