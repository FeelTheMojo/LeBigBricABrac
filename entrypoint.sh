#!/bin/sh

if [ ! -f /var/www/data/articles.db ]; then
    echo "Base de données absente. Création..."
    php /var/www/app/init_db.php
fi


exec apache2-foreground