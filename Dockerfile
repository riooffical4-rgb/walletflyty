FROM php:8.3-fpm-alpine

# Install Caddy + Build Tools + Library Dependencies (Termasuk zlib!)
RUN apk add --no-cache caddy \
    && apk add --no-cache $PHPIZE_DEPS \
    zlib-dev freetype-dev libpng-dev libjpeg-turbo-dev \
    && docker-php-ext-install pdo_mysql bcmath gd exif pcntl opcache zip \
    && apk del $PHPIZE_DEPS

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY . .

RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && php artisan key:generate || true

RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 775 storage bootstrap/cache \
    && mkdir -p storage/framework/{sessions,views,cache}

# Config Caddy
RUN printf ':80 {\n    root * /var/www/html/public\n    php_fastcgi localhost:9000\n    file_server\n}' > /etc/caddy/Caddyfile

EXPOSE 80

CMD ["sh", "-c", "php artisan migrate --force && php artisan db:seed --force && php-fpm -D && caddy run --config /etc/caddy/Caddyfile --adapter caddyfile"]