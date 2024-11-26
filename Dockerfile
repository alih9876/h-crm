FROM php:8.0-apache

# Install dependencies and MySQLi extension
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libxml2-dev \
    && docker-php-ext-install mysqli

# Enable mod_rewrite (if needed)
RUN a2enmod rewrite

# Restart Apache to apply changes
RUN service apache2 restart
