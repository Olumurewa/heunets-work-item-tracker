# Multi-stage build for Laravel application
FROM php:8.2-cli as composer-stage

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /app

# Copy composer files
COPY composer.json composer.lock ./

# Install dependencies
RUN composer install --no-dev --optimize-autoloader --no-scripts

# Copy application code
COPY . .

# Run Laravel optimizations
RUN composer dump-autoload --optimize && \
    php artisan config:cache && \
    php artisan route:cache && \
    php artisan view:cache

# Production stage
FROM nginx:alpine

# Install PHP-FPM
RUN apk add --no-cache \
    php82 \
    php82-fpm \
    php82-pdo \
    php82-pdo_mysql \
    php82-mbstring \
    php82-xml \
    php82-curl \
    php82-zip \
    php82-gd \
    php82-opcache \
    php82-tokenizer \
    php82-fileinfo \
    php82-ctype \
    php82-json \
    php82-bcmath \
    php82-openssl \
    php82-pcntl \
    php82-posix \
    php82-session \
    php82-simplexml \
    php82-xmlreader \
    php82-xmlwriter

# Create app directory
WORKDIR /var/www/html

# Copy application from composer stage
COPY --from=composer-stage /app .

# Set proper permissions
RUN chown -R www-data:www-data /var/www/html && \
    chmod -R 755 /var/www/html/storage && \
    chmod -R 755 /var/www/html/bootstrap/cache

# Copy Nginx configuration
COPY docker/nginx.conf /etc/nginx/conf.d/default.conf

# Copy PHP-FPM configuration
COPY docker/php-fpm.conf /etc/php82/php-fpm.d/www.conf

# Expose port
EXPOSE 80

# Start services
CMD ["sh", "-c", "php-fpm82 -D && nginx -g 'daemon off;'"]
