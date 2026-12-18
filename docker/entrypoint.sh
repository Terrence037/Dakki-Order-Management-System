#!/usr/bin/env bash
set -e

PORT="${PORT:-10000}"
sed -i "s/80/${PORT}/g" /etc/apache2/ports.conf /etc/apache2/sites-available/000-default.conf

php artisan config:clear
php artisan migrate --force
php artisan db:seed --class=DakkiCatalogSeeder --force
php artisan db:seed --class=DakkiExtraItemsSeeder --force
php artisan db:seed --class=DakkiHistoricalOrdersSeeder --force

exec apache2-foreground