FROM php:8.2-apache

# Install system dependencies for GD (favicons) and PHP extensions
RUN apt-get update && apt-get install -y --no-install-recommends \
    libpng-dev \
    libjpeg62-turbo-dev \
    libwebp-dev \
    libfreetype6-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j$(nproc) mysqli gd \
    && rm -rf /var/lib/apt/lists/*

# Enable Apache modules required for .htaccess rules and security headers
RUN a2enmod rewrite headers

# Copy custom PHP configuration and preflight entrypoint
COPY docker/php/custom.ini /usr/local/etc/php/conf.d/custom.ini
COPY docker/entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN sed -i 's/\r$//' /usr/local/bin/docker-entrypoint.sh \
    && chmod +x /usr/local/bin/docker-entrypoint.sh

# Allow .htaccess overrides in /var/www/html
RUN sed -i '/<Directory \/var\/www\/>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf

WORKDIR /var/www/html

# Copy application source
COPY . /var/www/html/

# Ensure upload directories exist and are writable by Apache (www-data)
RUN mkdir -p /var/www/html/public/uploads/profiles \
    /var/www/html/public/assets/images/announcements \
    && chown -R www-data:www-data /var/www/html/public/uploads \
    /var/www/html/public/assets/images/announcements \
    && chmod -R 755 /var/www/html/public/uploads \
    /var/www/html/public/assets/images/announcements

EXPOSE 80

ENTRYPOINT ["/usr/local/bin/docker-entrypoint.sh"]
CMD ["apache2-foreground"]
