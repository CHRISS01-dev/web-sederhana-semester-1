FROM php:8.2-fpm-alpine

# Pasang ekstensi PostgreSQL untuk PHP
RUN apk add --no-cache postgresql-dev \
    && docker-php-ext-install pgsql pdo_pgsql \
    && docker-php-ext-enable pgsql pdo_pgsql

# Atur zona waktu dan sembunyikan versi PHP
RUN printf "date.timezone = Asia/Makassar\n" > /usr/local/etc/php/conf.d/timezone.ini \
    && printf "expose_php = Off\n" > /usr/local/etc/php/conf.d/security.ini

WORKDIR /var/www/html