#!/bin/sh
set -e
cd /var/www/html
# Bind-mounted storage from host — ensure www-data can write (views, cache, logs)
if [ -d storage ]; then
    mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
    chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true
    chmod -R ug+rwx storage bootstrap/cache 2>/dev/null || true
fi
if [ -f composer.json ] && [ ! -f vendor/autoload.php ]; then
    composer install --no-interaction --prefer-dist
fi
if [ -f artisan ] && [ -f .env ] && ! grep -q '^APP_KEY=base64:' .env 2>/dev/null; then
    php artisan key:generate --force
fi
if [ "$#" -eq 0 ]; then
    if [ -f artisan ] && [ -f vendor/autoload.php ]; then
        php artisan migrate --force --no-interaction
    fi
    exec php-fpm
fi
exec "$@"
