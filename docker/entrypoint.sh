#!/bin/sh
set -e

php artisan migrate:fresh --seed

crond -b -l 8

# Iniciar PHP-FPM
exec php-fpm