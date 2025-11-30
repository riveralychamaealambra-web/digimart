# -------------------------------
# Stage 1: Build PHP dependencies
# -------------------------------
FROM php:8.2-cli AS build

# Install system dependencies
RUN apt-get update && apt-get install -y \
    unzip \
    git \
    libzip-dev \
    libonig-dev \
    libxml2-dev

# Install PHP extensions needed by Laravel
RUN docker-php-ext-install pdo pdo_mysql zip

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copy app files
COPY . /var/www/html

# Install Laravel dependencies
RUN composer install --no-dev --optimize-autoloader

# ----------------------------
# Stage 2: Production Stage
# ----------------------------
FROM php:8.2-apache

# Enable Apache modules
RUN a2enmod rewrite

# Copy built application from Stage 1
COPY --from=build /var/www/html /var/www/html

# Set correct permissions
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# Expose port 80
EXPOSE 80

# Start Apache
CMD ["apache2-foreground"]
