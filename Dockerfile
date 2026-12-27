# Dipakai Railway untuk menjalankan web ini. XAMPP tidak memakai file ini.
FROM php:8.3-apache

RUN a2enmod rewrite \
 && printf '<Directory /var/www/html>\n    AllowOverride All\n    Options -Indexes\n</Directory>\nServerName localhost\n' > /etc/apache2/conf-available/webgis.conf \
 && a2enconf webgis \
 && mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

ENV CI_ENV=production PORT=8080

COPY . /var/www/html/

COPY docker/start.sh /usr/local/bin/start-webgis
RUN sed -i 's/\r$//' /usr/local/bin/start-webgis && chmod +x /usr/local/bin/start-webgis

CMD ["start-webgis"]
