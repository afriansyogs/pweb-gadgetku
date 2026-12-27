FROM php:8.3-apache

RUN docker-php-ext-install pdo_mysql opcache \
    && a2enmod rewrite headers

COPY docker/php.ini /usr/local/etc/php/conf.d/99-production.ini
COPY docker/apache.conf /etc/apache2/conf-available/gadgetku-security.conf
RUN a2enconf gadgetku-security

WORKDIR /var/www/html

COPY . /var/www/html/
COPY docker/db.php /var/www/html/db.php
RUN rm -rf /var/www/html/docker \
    && mkdir -p /var/www/html/uploads/products /var/www/html/uploads/gallery \
    && chown -R www-data:www-data /var/www/html/uploads \
    && chmod -R 755 /var/www/html/uploads

EXPOSE 80
