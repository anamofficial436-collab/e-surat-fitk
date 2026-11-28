# Menggunakan image resmi PHP 8.5 FPM (dengan argumen default PHP 8.5)
ARG PHP_VERSION=8.5
FROM php:${PHP_VERSION}-fpm

# Set direktori kerja
WORKDIR /var/www/html

# Install dependensi sistem untuk ekstensi PHP
RUN apt-get update && apt-get install -y --no-install-recommends \
    git \
    curl \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libzip-dev \
    libicu-dev \
    libonig-dev \
    zip \
    unzip \
    && rm -rf /var/lib/apt/lists/*

# Konfigurasi dan install ekstensi PHP:
# pdo_mysql, mbstring, zip, gd, intl, opcache
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        pdo_mysql \
        mbstring \
        zip \
        gd \
        intl \
        opcache

# Salin Composer resmi
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Salin konfigurasi PHP kustom
COPY docker/php.ini /usr/local/etc/php/conf.d/custom.ini

# Salin seluruh kode proyek ke container
COPY . /var/www/html

# Install dependensi produksi Composer (tanpa dependensi dev & optimasi autoloader)
RUN composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist

# Atur kepemilikan dan hak akses untuk storage dan bootstrap/cache
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Port PHP-FPM
EXPOSE 9000

# Perintah utama
CMD ["php-fpm"]
