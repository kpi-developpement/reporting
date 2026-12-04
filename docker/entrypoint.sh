#!/bin/sh
# Prépare l'application au démarrage du conteneur, puis lance la commande (serveur).
set -e
cd /var/www/html

# .env de base si absent (les variables du docker-compose restent prioritaires).
[ -f .env ] || cp .env.example .env

# Clé d'application persistée dans le volume storage (sessions valides après redémarrage).
if [ -z "$APP_KEY" ]; then
    KEY_FILE=storage/app/.app_key
    [ -f "$KEY_FILE" ] || php -r 'echo "base64:".base64_encode(random_bytes(32));' > "$KEY_FILE"
    export APP_KEY="$(cat "$KEY_FILE")"
fi

# Base SQLite par défaut.
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    DB_FILE="${DB_DATABASE:-database/database.sqlite}"
    mkdir -p "$(dirname "$DB_FILE")"
    [ -f "$DB_FILE" ] || touch "$DB_FILE"
fi

php artisan package:discover --ansi >/dev/null
php artisan migrate --force --no-interaction

# Comptes de démo (admin + utilisateur) : créés s'ils n'existent pas, jamais écrasés.
if [ "${SEED_DEMO_USERS:-true}" = "true" ]; then
    php artisan db:seed --class=DemoUserSeeder --force --no-interaction
fi

if [ "${APP_ENV:-production}" = "production" ]; then
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
else
    php artisan optimize:clear >/dev/null
fi

exec "$@"
