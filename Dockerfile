FROM php:8.3-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends libonig-dev \
    && docker-php-ext-install mbstring pdo_mysql \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html
COPY . /var/www/html
COPY railway-entrypoint.sh /usr/local/bin/railway-entrypoint

RUN sed -ri 's/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf \
    && mkdir -p /opt/okela-upload-seed \
    && if [ -d /var/www/html/uploads ]; then cp -a /var/www/html/uploads/. /opt/okela-upload-seed/; fi \
    && rm -rf /var/www/html/uploads \
    && apache2ctl -M 2>&1 | grep -q 'mpm_prefork_module' \
    && ! apache2ctl -M 2>&1 | grep -Eq 'mpm_(event|worker)_module' \
    && chmod +x /usr/local/bin/railway-entrypoint

ENV PORT=8080
EXPOSE 8080

ENTRYPOINT ["railway-entrypoint"]
