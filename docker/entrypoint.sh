#!/bin/sh
set -e

crond -b -l 8

# Iniciar PHP-FPM
exec php-fpm