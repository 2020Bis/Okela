FROM php:8.3-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends libonig-dev \
    && docker-php-ext-install mbstring pdo_mysql \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html
COPY . /var/www/html
COPY render-entrypoint.sh /usr/local/bin/render-entrypoint

RUN sed -ri 's/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf \
    && mkdir -p /opt/okela-upload-seed \
    && cp -a /var/www/html/uploads/. /opt/okela-upload-seed/ \
    && rm -rf /var/www/html/uploads \
    && chmod +x /usr/local/bin/render-entrypoint

ENV PORT=10000
EXPOSE 10000

ENTRYPOINT ["render-entrypoint"]
