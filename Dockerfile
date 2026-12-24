# Gunakan PHP 8.3 FPM Alpine
FROM php:8.3-fpm-alpine

# Install Caddy & PHP Extensions
RUN apk add --no-cache caddy \
    && apk add --no-cache $PHPIZE_DEPS \
    && docker-php-ext-install pdo_mysql bcmath gd exif pcntl opcache zip \
    && apk del $PHPIZE_DEPS

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copy Project Files
COPY . .

# Install Dependencies & Generate Key
RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && php artisan key:generate || true

# Fix Permissions
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 775 storage bootstrap/cache \
    && mkdir -p storage/framework/{sessions,views,cache}

# Buat File Config Caddy Terpisah (Fix Syntax Error)
RUN printf ':80 {\n    root * /var/www/html/public\n    php_fastcgi localhost:9000\n    file_server\n}' > /etc/caddy/Caddyfile

EXPOSE 80

# Start Services
CMD ["sh", "-c", "php artisan migrate --force && php artisan db:seed --force && php-fpm -D && caddy run --config /etc/caddy/Caddyfile --adapter caddyfile"]