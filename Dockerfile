FROM php:8.0-apache

# Install mysqli extension and other dependencies
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Update the apache configuration to use the correct directory
RUN sed -i 's/\/var\/www\/html/\/var\/www\/html/g' /etc/apache2/sites-available/000-default.conf

# Enable mod_rewrite for Apache
RUN a2enmod rewrite

# Set the working directory
WORKDIR /var/www/html

RUN mkdir -p /var/www/html/uploads && \
    chown -R www-data:www-data /var/www/html/uploads && \
    chmod -R 775 /var/www/html/uploads
# Set upload directory permissions

# Expose port 80
EXPOSE 80

# Update controller to use absolute paths instead of relative
CMD ["apache2-foreground"]
