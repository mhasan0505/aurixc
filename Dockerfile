# ==============================================================================
# Stage 1: Build Frontend Assets (Vite + Tailwind CSS v4)
# ==============================================================================
FROM node:22-alpine AS frontend

WORKDIR /app

# Copy dependency definitions and install
COPY package*.json ./
RUN npm ci

# Copy project files needed for asset compilation
COPY vite.config.js ./
COPY resources ./resources
COPY public ./public

# Build production assets (outputs to public/build)
RUN npm run build

# ==============================================================================
# Stage 2: Application Runtime (PHP 8.4-FPM + Nginx on Alpine)
# ==============================================================================
FROM php:8.4-fpm-alpine

WORKDIR /var/www/html

# Install system dependencies
RUN apk add --no-cache \
    nginx \
    supervisor \
    curl \
    bash \
    git \
    unzip \
    libpng \
    libjpeg-turbo \
    freetype \
    libzip \
    icu-libs \
    sqlite \
    libpq

# Install official PHP Extension Installer helper
ADD --chmod=0755 https://github.com/mlocati/docker-php-extension-installer/releases/latest/download/install-php-extensions /usr/local/bin/

# Install required PHP extensions
RUN install-php-extensions \
    pdo \
    pdo_sqlite \
    pdo_pgsql \
    pdo_mysql \
    bcmath \
    mbstring \
    gd \
    exif \
    zip \
    intl \
    opcache \
    pcntl

# Install Composer from official image
COPY --from=composer:2.8 /usr/bin/composer /usr/bin/composer

# Copy configuration files
COPY docker/nginx.conf /etc/nginx/http.d/default.conf
COPY docker/supervisord.conf /etc/supervisor/conf.d/supervisord.conf
COPY docker/opcache.ini $PHP_INI_DIR/conf.d/opcache-recommended.ini
COPY docker/custom.ini $PHP_INI_DIR/conf.d/custom.ini
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

# Ensure PHP-FPM worker processes inherit all environment variables from Docker/Coolify/Render
RUN echo "clear_env = no" >> /usr/local/etc/php-fpm.d/zz-docker.conf

# Use the default production configuration
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

# Copy composer specifications and install vendors (utilizes Docker layer caching)
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist

# Copy entire application source code
COPY . .

# Copy compiled frontend assets from Stage 1 into public/build
COPY --from=frontend /app/public/build ./public/build

# Complete composer autoloading & optimization
RUN composer dump-autoload --optimize --no-dev

# Ensure storage, cache, and database directories exist with appropriate permissions
RUN mkdir -p \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache \
    database \
    && chown -R www-data:www-data /var/www/html \
    && chmod -R 775 storage bootstrap/cache database

# Default HTTP port (Coolify defaults to 80; overridable via $PORT)
EXPOSE 80
ENV PORT=80

# Container entrypoint
ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
