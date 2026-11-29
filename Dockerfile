
# Tahap 1: Install dependency Laravel
FROM composer:2 AS vendor
WORKDIR /app
COPY . .
RUN composer install \
    --no-dev \
    --prefer-dist \
    --no-interaction \
    --no-progress \
    --optimize-autoloader

# Tahap 2: Build CSS dan JavaScript
FROM node:22-alpine AS assets
WORKDIR /app
COPY package.json ./
COPY vite.config.js ./
COPY resources ./resources
RUN npm install
RUN npm run build

# Tahap 3: Image Laravel
FROM dunglas/frankenphp:1-php8.4-bookworm

RUN install-php-extensions \
    pdo_mysql \
    intl \
    zip \
    opcache

WORKDIR /app

COPY --from=vendor /app /app
COPY --from=assets /app/public/build /app/public/build
COPY Caddyfile /etc/caddy/Caddyfile

RUN mkdir -p \
    storage/framework/cache \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

ENV APP_ENV=production
ENV APP_DEBUG=false

CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile"]
