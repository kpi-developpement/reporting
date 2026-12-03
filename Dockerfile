# syntax=docker/dockerfile:1
# ---------------------------------------------------------------------------
# Reporting (Laravel 12) — image unique : backend + pages Blade + assets Vite.
#   docker compose up --build   →   http://localhost:2863
# ---------------------------------------------------------------------------

# 1) Assets front (CSS / JS compilés par Vite)
FROM node:22-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json* ./
RUN if [ -f package-lock.json ]; then npm ci --no-audit --no-fund; else npm install --no-audit --no-fund; fi
COPY vite.config.js ./
COPY resources ./resources
RUN npm run build

# 2) Runtime PHP
FROM php:8.3-cli-bookworm AS app

COPY --from=mlocati/php-extension-installer:2 /usr/bin/install-php-extensions /usr/local/bin/
RUN install-php-extensions pdo_mysql pdo_sqlite zip gd intl bcmath opcache \
    && apt-get update && apt-get install -y --no-install-recommends unzip git \
    && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
# Limites d'upload (2 Go) + opcache/JIT
COPY docker/php/uploads.ini /usr/local/etc/php/conf.d/zz-uploads.ini

WORKDIR /var/www/html

# Dépendances PHP (couche mise en cache tant que composer.* ne bouge pas)
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --no-progress --prefer-dist --no-scripts --no-autoloader

# Code de l'application + assets compilés
COPY . .
COPY --from=assets /app/public/build ./public/build
RUN composer dump-autoload --optimize --no-dev \
    && mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views \
                storage/logs storage/app bootstrap/cache database/data \
    && chown -R www-data:www-data /var/www/html

COPY docker/entrypoint.sh /usr/local/bin/entrypoint
RUN chmod +x /usr/local/bin/entrypoint

ENV APP_PORT=2863 \
    PHP_CLI_SERVER_WORKERS=4
EXPOSE 2863

USER www-data
ENTRYPOINT ["entrypoint"]
CMD ["sh", "-c", "php artisan serve --host=0.0.0.0 --port=${APP_PORT}"]
