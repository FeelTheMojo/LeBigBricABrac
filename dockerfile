FROM php:8.2-apache

# Installer les dépendances système nécessaires à pdo_sqlite
RUN apt-get update && apt-get install -y \
    libsqlite3-dev \
    && docker-php-ext-install pdo pdo_sqlite

# Copier le fichier de configuration php.ini personnalisé
COPY php.ini /usr/local/etc/php/

# Copier le code du projet dans le conteneur
COPY . /var/www/html/

# Donner les bons droits à Apache
RUN chown -R www-data:www-data /var/www/html
