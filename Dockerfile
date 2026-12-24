# Gunakan image PHP 8.3 FPM Alpine (Ringan & Stabil)
FROM php:8.3-fpm-alpine

# Install Nginx, Git, Zip, dan Extension PHP Wajib Laravel
RUN apk add --no-cache nginx git unzip curl libpng-dev oniguruma-dev libxml2-dev \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd xml tokenizer

# Install Composer Global
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set Working Directory
WORKDIR /var/www/html

# Copy Semua File Project
COPY . .

# Install Dependencies Laravel (Tanpa Dev Tools biar Image Kecil)
RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && php artisan key:generate || true

# PERBAIKAN PENTING: Setup User & Permission untuk Render/Linux
# Kita pakai user 'nginx' bawaan Alpine agar sinkron dengan Nginx
RUN mkdir -p storage/framework/{sessions,views,cache} \
    && chmod -R 775 storage bootstrap/cache \
    && chown -R nginx:nginx storage bootstrap/cache /var/lib/nginx /tmp \
    && sed -i 's/user = www-data/user = nginx/' /usr/local/etc/php-fpm.d/www.conf \
    && sed -i 's/group = www-data/group = nginx/' /usr/local/etc/php-fpm.d/www.conf

# Konfigurasi Nginx untuk Laravel
RUN echo 'server { \
    listen 80; \
    server_name localhost; \
    root /var/www/html/public; \
    index index.php; \
    location / { \
        try_files $uri $uri/ /index.php?$query_string; \
    } \
    location ~ \.php$ { \
        fastcgi_pass 127.0.0.1:9000; \
        fastcgi_index index.php; \
        include fastcgi_params; \
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name; \
    } \
}' > /etc/nginx/http.d/default.conf

EXPOSE 80

# Jalankan Migration DAN Seeder Otomatis Saat Startup
# --force WAJIB untuk production environment di Render
CMD ["sh", "-c", "php artisan migrate --force && php artisan db:seed --force && php-fpm -D && nginx -g 'daemon off;'"]