FROM php:8.3-apache

RUN docker-php-ext-install pdo_mysql \
    && printf "upload_max_filesize=10M\npost_max_size=12M\noutput_buffering=4096\n" > /usr/local/etc/php/conf.d/app.ini

COPY ["Final Project/", "/var/www/html/"]
RUN chown -R www-data:www-data /var/www/html/uploads
