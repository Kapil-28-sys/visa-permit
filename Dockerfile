FROM composer:2 AS vendor
WORKDIR /app
COPY . .
RUN mkdir -p bootstrap/cache storage/framework/views storage/framework/cache/data storage/framework/sessions \
 && composer install --no-dev --optimize-autoloader --no-interaction --ignore-platform-reqs

FROM php:8.3-apache
RUN apt-get update && apt-get install -y libpng-dev libjpeg62-turbo-dev \
 && docker-php-ext-configure gd --with-jpeg && docker-php-ext-install gd \
 && a2enmod rewrite && rm -rf /var/lib/apt/lists/*
RUN sed -ri 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf \
 && printf '<Directory /var/www/html/public>\nAllowOverride All\nRequire all granted\n</Directory>\nSetEnvIf X-Forwarded-Proto https HTTPS=on\n' > /etc/apache2/conf-available/app.conf \
 && a2enconf app
WORKDIR /var/www/html
COPY --from=vendor /app .
RUN rm -f public/images/mauritius-coat-of-arms.*
CMD sed -i "s/^Listen .*/Listen ${PORT:-10000}/" /etc/apache2/ports.conf \
 && sed -i "s/<VirtualHost \*:.*>/<VirtualHost *:${PORT:-10000}>/" /etc/apache2/sites-available/000-default.conf \
 && touch database/database.sqlite \
 && php artisan migrate --force && php artisan db:seed --force \
 && chown -R www-data:www-data storage bootstrap/cache database \
 && exec apache2-foreground
