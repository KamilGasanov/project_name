FROM node:22-bookworm-slim AS frontend

WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY vite.config.js ./
COPY resources/css resources/css
COPY resources/js resources/js
RUN npm run build

FROM php:8.4-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends libonig-dev unzip util-linux \
    && docker-php-ext-install mbstring pcntl \
    && a2enmod rewrite \
    && sed -i 's/^Listen 80$/Listen 10000/' /etc/apache2/ports.conf \
    && sed -i 's/\*:80/*:10000/; s|DocumentRoot /var/www/html$|DocumentRoot /var/www/html/public|' /etc/apache2/sites-available/000-default.conf \
    && printf '<Directory /var/www/html/public>\n    AllowOverride All\n</Directory>\n' > /etc/apache2/conf-available/laravel.conf \
    && a2enconf laravel \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
WORKDIR /var/www/html
COPY . .
COPY --from=frontend /app/public/build ./public/build

ENV DB_CONNECTION=sqlite \
    DB_DATABASE=/var/www/html/database/database.sqlite \
    QUEUE_CONNECTION=database

RUN php --ri pdo_sqlite \
    && composer install --no-interaction --prefer-dist \
    && touch "$DB_DATABASE" \
    && php artisan migrate --seed --seeder=ArticleSeeder --force \
    && composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chown www-data:www-data database "$DB_DATABASE"

EXPOSE 10000
STOPSIGNAL SIGTERM

CMD ["bash", "docker/start.sh"]
