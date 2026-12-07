FROM php:8.3-apache

# Install PHP extensions
RUN apt-get update \
    && apt-get install -y --no-install-recommends libonig-dev \
    && docker-php-ext-install mbstring pdo_mysql \
    && rm -rf /var/lib/apt/lists/*

# Fix Apache MPM issue: Disable event/worker, enable prefork
RUN a2dismod mpm_event mpm_worker 2>/dev/null || true
RUN a2enmod mpm_prefork

# Allow .htaccess overrides
RUN sed -ri 's/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf

WORKDIR /var/www/html
COPY . /var/www/html

# Copy and setup entrypoint
COPY railway-entrypoint.sh /usr/local/bin/railway-entrypoint
RUN chmod +x /usr/local/bin/railway-entrypoint

# Seed initial uploads if needed
RUN mkdir -p /opt/okela-upload-seed \
    && cp -a /var/www/html/uploads/. /opt/okela-upload-seed/ 2>/dev/null || true \
    && rm -rf /var/www/html/uploads

ENV PORT=8080
EXPOSE 8080

ENTRYPOINT ["railway-entrypoint"]