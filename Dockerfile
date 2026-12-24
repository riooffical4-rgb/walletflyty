# Gunakan PHP 8.3 FPM Debian Bookworm (Compatible dengan Railway)
FROM php:8.3-fpm-bookworm

# Install Nginx, Git, Zip, dan Extension PHP Wajib Laravel
# Menggunakan apt-get untuk Debian & nama package yang sesuai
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
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd xml tokenizer zip \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Install Composer Global
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set Working Directory
WORKDIR /var/www/html

# Copy Semua File Project
COPY . .

# Install Dependencies Laravel (Tanpa Dev Tools biar Image Kecil)
RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && php artisan key:generate || true

# PERBAIKAN PENTING: Setup User & Permission untuk Railway/Linux
# Railway biasanya jalan sebagai root atau user non-standar, 
# tapi kita set permission storage agar aman
RUN mkdir -p storage/framework/{sessions,views,cache} \
    && chmod -R 775 storage bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache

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
}' > /etc/nginx/sites-available/default

EXPOSE 80

# Jalankan Migration DAN Seeder Otomatis Saat Startup
# --force WAJIB untuk production environment di Railway
CMD ["sh", "-c", "php artisan migrate --force && php artisan db:seed --force && php-fpm -D && nginx -g 'daemon off;'"]