# Stage 1: Build frontend assets
FROM node:22-bookworm-slim AS frontend

WORKDIR /app

COPY package*.json ./

RUN if [ -f package-lock.json ]; then npm ci; else npm install; fi

COPY . .

RUN npm run build


# Stage 2: Laravel application
FROM php:8.3-apache

# Install system dependencies and PHP extensions
RUN apt-get update && apt-get install -y git unzip libzip-dev libpng-dev libjpeg62-turbo-dev libfreetype6-dev libsqlite3-dev libonig-dev && docker-php-ext-configure gd --with-freetype --with-jpeg && docker-php-ext-install pdo pdo_sqlite mbstring zip bcmath gd opcache && a2enmod rewrite headers && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Configure Apache document root
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

RUN sed -ri 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf && sed -ri 's!/var/www/!/var/www/html/public/!g' /etc/apache2/apache2.conf

# Set working directory
WORKDIR /var/www/html

# Copy Laravel application
COPY . .

# Copy compiled frontend assets
COPY --from=frontend /app/public/build ./public/build

# Install Laravel dependencies
RUN composer validate --no-check-publish && composer install --no-dev --no-scripts --no-interaction --prefer-dist --optimize-autoloader --ignore-platform-reqs -vvv

# Prepare Laravel directories and SQLite database
RUN mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache database && touch database/database.sqlite && chown -R www-data:www-data storage bootstrap/cache database && chmod -R 775 storage bootstrap/cache database

# Production environment
ENV APP_ENV=production
ENV DB_CONNECTION=sqlite
ENV DB_DATABASE=/var/www/html/database/database.sqlite

# Expose Apache port
EXPOSE 80

# Start Apache
CMD ["sh", "-c", "php artisan package:discover --ansi && apache2-foreground"]
