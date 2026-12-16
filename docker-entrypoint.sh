
#!/bin/sh
set -e

PORT="${PORT:-10000}"

# Bersihkan cache konfigurasi Laravel agar Environment Variables terbaru digunakan.
cd /var/www/html
php artisan optimize:clear

# Atur Apache menggunakan port dari Render.
sed -ri "s/^Listen 80$/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" \
    /etc/apache2/sites-available/000-default.conf

exec apache2-foreground
