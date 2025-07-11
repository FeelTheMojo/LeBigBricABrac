# Dockerfile
FROM arm64v8/php:8.2-apache

RUN apt-get update && apt-get install -y \
    libsqlite3-dev \
    && docker-php-ext-install pdo pdo_sqlite

COPY php.ini /usr/local/etc/php/

RUN chown -R www-data:www-data /var/www

WORKDIR /var/www/html

COPY entrypoint.sh /entrypoint.sh
ENTRYPOINT ["/entrypoint.sh"]