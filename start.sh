#!/bin/sh
mkdir -p /var/www/html/datos
chown -R www-data:www-data /var/www/html/datos 2>/dev/null || true
chmod -R 777 /var/www/html/datos
P="${PORT:-8080}"
sed -i "s/^Listen .*/Listen $P/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:.*>/<VirtualHost *:$P>/" /etc/apache2/sites-available/000-default.conf
exec apache2-foreground
