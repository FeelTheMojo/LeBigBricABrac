#!/bin/sh

UPLOAD_DIR="/var/www/html/uploads"
if [ ! -d "$UPLOAD_DIR" ]; then
  mkdir -p "$UPLOAD_DIR"
  chown www-data:www-data "$UPLOAD_DIR"
fi

# Lancer Apache en foreground
exec apache2-foreground