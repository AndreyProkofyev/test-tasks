#!/bin/sh
set -e
cd /var/www/html
if [ -f composer.json ] && [ ! -f vendor/autoload.php ]; then
    composer install --no-interaction --prefer-dist
fi
if [ "$#" -eq 0 ]; then
    exec php-fpm
fi
exec "$@"
