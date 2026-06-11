FROM php:8.4-fpm-bookworm

RUN apt-get update && apt-get install -y --no-install-recommends \
    git unzip libpq-dev libzip-dev libicu-dev \
    && docker-php-ext-install pdo_pgsql pgsql zip intl bcmath pcntl sockets \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY docker/php/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

# PHP 8.4: FPM clears container env by default — pass TMPDIR to workers (tempnam deprecation)
RUN echo 'sys_temp_dir=/var/www/html/storage/framework/cache' \
    > /usr/local/etc/php/conf.d/99-temp-dir.ini \
    && echo 'error_reporting = E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED' \
    > /usr/local/etc/php/conf.d/99-error-reporting.ini \
    && printf '%s\n' '[www]' 'clear_env = no' \
    > /usr/local/etc/php-fpm.d/zz-clear-env.conf

WORKDIR /var/www/html

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
