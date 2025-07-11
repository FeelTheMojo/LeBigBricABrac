#!/bin/bash

# Crée la base de données si elle n'existe pas déjà
if [ ! -f /var/www/data/articles.db ]; then
  echo "Initialisation de la base de données..."
  php /var/www/app/init_db.php
else
  echo "Base de données déjà existante, pas besoin de l'initialiser."
fi

# Lance Apache en avant-plan
exec apache2-foreground