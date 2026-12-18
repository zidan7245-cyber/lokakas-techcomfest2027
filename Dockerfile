FROM php:8.3-cli

WORKDIR /var/www/html

# Install dependensi sistem dan ekstensi PHP yang dibutuhkan Laravel
RUN apt-get update && apt-get install -y --no-install-recommends \
    curl \
    git \
    unzip \
    pkg-config \
    libsqlite3-dev \
    libonig-dev \
    libzip-dev \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) pdo_sqlite pdo_mysql mbstring zip gd \
    && rm -rf /var/lib/apt/lists/*

# Install Node.js 20 LTS
RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y --no-install-recommends nodejs \
    && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Salin seluruh kode proyek
COPY . .

# Siapkan direktori writable untuk Laravel & SQLite
RUN mkdir -p \
    storage/framework/sessions \
    storage/framework/views \
    storage/framework/cache/data \
    storage/logs \
    bootstrap/cache \
    database \
    && chmod -R 775 storage bootstrap/cache database

# Install dependensi PHP & JS lalu build aset produksi
RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && npm install \
    && npm run build

# Pastikan script start memakai LF line endings dan executable
RUN sed -i 's/\r$//' /var/www/html/render-start.sh \
    && chmod +x /var/www/html/render-start.sh

EXPOSE 10000

CMD ["./render-start.sh"]
