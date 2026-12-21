#!/bin/sh
cd /var/www/html
sed -i "s/Listen 80/Listen ${PORT:-80}/" /etc/apache2/ports.conf
sed -i "s/:80>/:${PORT:-80}>/" /etc/apache2/sites-available/000-default.conf
mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs
touch database/database.sqlite
chown -R www-data:www-data storage bootstrap/cache database
php artisan config:clear
php artisan migrate --force
php artisan db:seed --force || true
php artisan storage:link || true
exec apache2-foreground
