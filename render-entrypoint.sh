#!/bin/sh
set -eu

PORT="${PORT:-10000}"
MEDIA_DIR="/var/data/uploads"

mkdir -p "$MEDIA_DIR"
if [ ! -f /var/data/.okela-media-seeded ]; then
    cp -a /opt/okela-upload-seed/. "$MEDIA_DIR/"
    touch /var/data/.okela-media-seeded
fi
chown www-data:www-data "$MEDIA_DIR"

rm -rf /var/www/html/uploads
ln -sfn "$MEDIA_DIR" /var/www/html/uploads
sed -ri "s/^Listen 80$/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \\*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

exec apache2-foreground
