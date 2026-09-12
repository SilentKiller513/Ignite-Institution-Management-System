FROM php:8.3-apache

RUN docker-php-ext-install pdo pdo_mysql

RUN a2enmod rewrite

COPY apache/api.conf /etc/apache2/conf-available/api.conf

RUN a2enconf api

ENV APACHE_DOCUMENT_ROOT=/var/www/html/Frontend

RUN sed -ri \
    -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' \
    /etc/apache2/sites-available/*.conf \
    /etc/apache2/apache2.conf

WORKDIR /var/www/html

COPY Frontend /var/www/html/Frontend
COPY Backend /var/www/html/Backend
COPY uploads /var/www/html/uploads

RUN chown -R www-data:www-data /var/www/html/Frontend \
    /var/www/html/Backend \
    /var/www/html/uploads

RUN find /var/www/html/Frontend -type d -exec chmod 755 {} \; && \
    find /var/www/html/Frontend -type f -exec chmod 644 {} \;

EXPOSE 80