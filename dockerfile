# Dockerfile
FROM arm64v8/php:8.2-apache

RUN apt-get update && apt-get install -y \
    libsqlite3-dev \
    && docker-php-ext-install pdo pdo_sqlite

# Configuration Apache propre
RUN echo "ServerName localhost" >> /etc/apache2/apache2.conf

# Active mod_rewrite si besoin
RUN a2enmod rewrite

# Copie config PHP si tu en as une (sinon commente cette ligne)
# COPY php.ini /usr/local/etc/php/

# Structure de ton projet
COPY ./public /var/www/html
COPY ./app /var/www/app
COPY ./data /var/www/data

# Propriétés et droits
RUN chown -R www-data:www-data /var/www

WORKDIR /var/www/html