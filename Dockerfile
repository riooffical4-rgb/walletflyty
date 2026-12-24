# Gunakan PHP 8.3 FPM Alpine (Lebih ringan & cepat buat Railway)
FROM php:8.3-fpm-alpine

# Install Caddy Web Server & PHP Extensions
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

# Fix Permissions (Wajib untuk Alpine)
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 775 storage bootstrap/cache \
    && mkdir -p storage/framework/{sessions,views,cache}

# Konfigurasi Caddy (Otomatis HTTPS & Proxy ke PHP-FPM)
RUN echo ':80 {
    root * /var/www/html/public
    php_fastcgi localhost:9000
    file_server
}' > /etc/caddy/Caddyfile

EXPOSE 80

# Jalankan Migration, Seeder, lalu Start Caddy & PHP-FPM
CMD ["sh", "-c", "php artisan migrate --force && php artisan db:seed --force && php-fpm -D && caddy run --config /etc/caddy/Caddyfile --adapter caddyfile"]