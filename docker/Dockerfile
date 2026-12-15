FROM php:8.3-apache

# --- PHP extensions the app needs (MySQL/MariaDB access) ---
RUN docker-php-ext-install mysqli pdo pdo_mysql \
    && a2enmod rewrite headers

# --- Apache: basic-auth gate in front of the whole lab -------------------
# This is the "reachable by my teammates, not the whole internet" control
# recommended in the design chat. It is NOT one of the lab's findings; it is
# the deployment safety gate. Default gate login:  team / your local password
COPY docker/.htpasswd /etc/apache2/.htpasswd
COPY docker/vulnlab.conf /etc/apache2/conf-available/vulnlab.conf
RUN a2enconf vulnlab

# --- Application code ----------------------------------------------------
COPY src/ /var/www/html/

# uploads/ must be writable by the web-server user so the upload feature works.
RUN chown -R www-data:www-data /var/www/html/uploads \
    && chmod -R 775 /var/www/html/uploads

EXPOSE 80
