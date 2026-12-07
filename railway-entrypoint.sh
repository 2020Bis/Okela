#!/bin/bash
set -e

# 1. Fix the symlink issue safely
# Remove the existing uploads directory if it exists (from the repo copy)
if [ -d "/var/www/html/uploads" ]; then
    rm -rf /var/www/html/uploads
fi

# Create the persistent volume directory if it doesn't exist
mkdir -p /var/data/uploads

# Copy the bundled images into the (possibly empty) persistent directory without overwriting existing files
if [ -d /opt/okela-upload-seed ]; then
    cp -an /opt/okela-upload-seed/. /var/data/uploads/
fi

# Create the symbolic link
ln -s /var/data/uploads /var/www/html/uploads

# 2. Start Apache
# Use exec to replace the shell process with Apache
exec apache2-foreground