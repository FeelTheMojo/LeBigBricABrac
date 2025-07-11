FROM php:8.2-apache

RUN apt-get update && apt-get install -y \
    libsqlite3-dev \
    && docker-php-ext-install pdo pdo_sqlite


COPY php.ini /usr/local/etc/php/


RUN chown -R www-data:www-data /var/www


WORKDIR /var/www/html

COPY entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh



COPY public/ /var/www/html/
COPY app/ /var/www/app/
COPY data/ /var/www/data/

RUN mkdir -p /var/www/html/uploads && chown -R www-data:www-data /var/www/html/uploads

ENTRYPOINT ["/entrypoint.sh"]