FROM php:8.2-apache


RUN apt-get update && apt-get install -y \
    libsqlite3-dev \
    && docker-php-ext-install pdo pdo_sqlite


COPY php.ini /usr/local/etc/php/


RUN mkdir -p /var/www/html/uploads \
    && mkdir -p /var/www/data \
    && chmod -R 777 /var/www/data /var/www/html/uploads


WORKDIR /var/www/html

COPY public/ /var/www/html/
COPY app/ /var/www/app/
COPY data/ /var/www/data/
COPY entrypoint.sh /entrypoint.sh


RUN chmod +x /entrypoint.sh

ENTRYPOINT ["/entrypoint.sh"]