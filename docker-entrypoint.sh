#!/bin/sh
set -e

# Render provides a dynamic $PORT; fallback to 80 locally
PORT="${PORT:-80}"
sed -i "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

php artisan config:clear
php artisan config:cache
php artisan route:cache

# Run migrations automatically (add --seed only for first deploy if needed)
php artisan migrate --force
php artisan db:seed --force

exec apache2-foreground
