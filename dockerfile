
FROM php:8.2-apache

RUN apt-get update && apt-get install -y \
    libzip-dev unzip git \
  && docker-php-ext-install pdo pdo_sqlite

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer


WORKDIR /var/www
COPY composer.json composer.lock ./
RUN composer install --no-dev --prefer-dist --no-interaction --optimize-autoloader

COPY . /var/www


RUN sed -ri 's#DocumentRoot /var/www/html#DocumentRoot /var/www/public