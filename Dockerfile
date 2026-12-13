# VoltCart image for Railway (or any Docker host).
# Built from the repository root because the seeders read ../DATA/sample-data.
FROM php:8.3-apache

RUN apt-get update \
 && apt-get install -y --no-install-recommends unzip libzip-dev \
 && docker-php-ext-install pdo_mysql zip opcache \
 && a2enmod rewrite headers \
 && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Dependencies first, so a code change does not reinstall them.
COPY CODE/composer.json CODE/composer.lock ./CODE/
RUN cd CODE && composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction

COPY DATA ./DATA
COPY CODE ./CODE
RUN cd CODE \
 && composer dump-autoload --optimize --no-dev \
 && chown -R www-data:www-data storage bootstrap/cache

# Apache serves CODE/public and lets Laravel's .htaccess rewrite every URL to index.php.
COPY deploy/apache-site.conf /etc/apache2/sites-available/000-default.conf
COPY deploy/start.sh /usr/local/bin/voltcart-start
RUN chmod +x /usr/local/bin/voltcart-start

# Railway sets PORT; 8080 is only the default for a local "docker run".
ENV PORT=8080
CMD ["voltcart-start"]
