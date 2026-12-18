FROM php:8.2-apache

RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
 && sed -i '/<Directory \/var\/www\/>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf
COPY uploads.ini "$PHP_INI_DIR/conf.d/uploads.ini"

WORKDIR /var/www/html
COPY . .
RUN chown -R www-data:www-data /var/www/html/assets/uploads
