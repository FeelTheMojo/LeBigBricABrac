FROM php:8.2-apache

SHELL ["/bin/bash", "-o", "pipefail", "-c"]


RUN set -eux; \
  apt-get update; \
  apt-get install -y --no-install-recommends \
    libsqlite3-dev \
    libzip-dev \
    unzip \
    git \
    curl; \
  rm -rf /var/lib/apt/lists/*


RUN set -eux; \
  docker-php-ext-configure pdo_sqlite --with-pdo-sqlite; \
  docker-php-ext-install -j"$(nproc)" pdo pdo_sqlite zip


ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN set -eux; \
  sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' \
    /etc/apache2/sites-available/000-default.conf \
    /etc/apache2/apache2.conf \
    /etc/apache2/conf-available/*.conf; \
  a2enmod rewrite

WORKDIR /var/www/html

RUN set -eux; \
  curl -sS https://getcomposer.org/installer -o /tmp/composer-setup.php; \
  php /tmp/composer-setup.php --install-dir=/usr/local/bin --filename=composer; \
  rm -f /tmp/composer-setup.php; \
  composer -V

COPY composer.json composer.lock ./
RUN set -eux; \
  composer install --no-dev --prefer-dist --no-interaction --optimize-autoloader

COPY . .
