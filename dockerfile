# Stage 1: PHP dependencies
FROM php:8.4-fpm AS builder
RUN apt-get update && apt-get install -y --no-install-recommends \
    unzip libzip-dev libicu-dev libpng-dev libonig-dev \
    && docker-php-ext-install pdo_mysql zip intl bcmath opcache
WORKDIR /var/www
COPY . .
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Stage 2: Frontend assets (Vite)
FROM node:22-alpine AS assets
WORKDIR /var/www
COPY package*.json vite.config.js ./
RUN npm ci
COPY resources/ ./resources/
COPY public/ ./public/
RUN npm run build

# Stage 3: Final image (PHP-FPM + Nginx)
FROM php:8.4-fpm
RUN apt-get update && apt-get install -y --no-install-recommends \
    nginx supervisor libzip-dev libicu-dev libonig-dev \
    && docker-php-ext-install pdo_mysql opcache zip intl bcmath \
    && rm -rf /var/lib/apt/lists/*
RUN rm -f /etc/nginx/sites-enabled/default
WORKDIR /var/www
COPY --from=builder /var/www ./
COPY --from=assets /var/www/public/build ./public/build
COPY docker/nginx.conf /etc/nginx/conf.d/default.conf
RUN chown -R www-data:www-data storage bootstrap/cache
EXPOSE 80
COPY docker/supervisord.conf /etc/supervisor/conf.d/supervisord.conf
COPY docker/entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh
CMD ["/entrypoint.sh"]