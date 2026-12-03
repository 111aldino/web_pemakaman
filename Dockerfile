FROM php:8.3-cli

RUN apt-get update && apt-get install -y --no-install-recommends \
    git unzip zip libsqlite3-dev libzip-dev \
    && docker-php-ext-install pdo_sqlite zip bcmath \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache storage/logs bootstrap/cache database \
    && touch database/database.sqlite \
    && chmod -R 775 storage bootstrap/cache database

EXPOSE 8000
CMD ["sh", "docker/entrypoint.sh"]
