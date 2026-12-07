#!/bin/bash
set -e

# Fix symlink
UPLOADS_DIR="/var/www/html/uploads"
DATA_UPLOADS="/var/data/uploads"

mkdir -p "$DATA_UPLOADS"

if [ -e "$UPLOADS_DIR" ]; then
    rm -rf "$UPLOADS_DIR"
fi

ln -s "$DATA_UPLOADS" "$UPLOADS_DIR"

# Fix Apache MPM
a2dismod mpm_event mpm_worker 2>/dev/null || true
a2enmod mpm_prefork

# Set Apache to listen on Railway's PORT
if [ -n "$PORT" ]; then
    sed -i "s/Listen 80/Listen $PORT/g" /etc/apache2/ports.conf
    # Also update any VirtualHost configs
    find /etc/apache2/sites-enabled -type f -exec sed -i "s/:80/:$PORT/g" {} \;
fi

# Start Apache
apache2-foreground