# Gunakan PHP 8.3 FPM Debian Bookworm (Compatible Railway)
FROM php:8.3-fpm-bookworm

# Install System Dependencies & PHP Extensions
RUN apt-get update && apt-get install -y \
    nginx \
    git \
    unzip \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    libzip-dev \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd xml zip \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Install Composer Global
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set Working Directory
WORKDIR /var/www/html

# Copy Semua File Project
COPY . .

# Install Dependencies Laravel
RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && php artisan key:generate || true

# Fix Permissions & Storage Directories
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 775 storage bootstrap/cache \
    && mkdir -p storage/framework/{sessions,views,cache}

# Konfigurasi Nginx untuk Laravel (FIX SYMLINK DEBIAN)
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
}' > /etc/nginx/sites-available/default \
&& ln -sf /etc/nginx/sites-available/default /etc/nginx/sites-enabled/default \
&& rm -f /etc/nginx/sites-enabled/default.bak

EXPOSE 80

# Jalankan Migration, Seeder, lalu Start Server
CMD ["sh", "-c", "php artisan migrate --force && php artisan db:seed --force && php-fpm -D && nginx -g 'daemon off;'"]