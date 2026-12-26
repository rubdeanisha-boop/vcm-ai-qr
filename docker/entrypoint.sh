#!/bin/sh
set -e

PORT="${PORT:-10000}"

# Bind Apache dynamically to Render's $PORT
sed -ri "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Guarantee writable runtime folders
mkdir -p /var/www/html/storage/qr-inventory /var/www/html/public/uploads /var/www/html/database
chown -R www-data:www-data /var/www/html/storage /var/www/html/public/uploads /var/www/html/database

exec apache2-foreground
