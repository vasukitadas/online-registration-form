FROM php:8.3-apache

# Copy project files into Apache document root
COPY . /var/www/html/

# Ensure Apache serves index.html and PHP files properly
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80
