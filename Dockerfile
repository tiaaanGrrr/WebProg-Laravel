# Image untuk deploy ke Vercel (container runtime + FrankenPHP).
# Berdasarkan panduan resmi: https://vercel.com/kb/guide/laravel-php-with-docker

# 1) Build aset Vite (CSS/JS) -> public/build
FROM node:24-bookworm-slim AS assets

WORKDIR /app
COPY package.json package-lock.json .npmrc ./
RUN npm ci --no-audit --no-fund
COPY vite.config.js ./
COPY resources ./resources
RUN npm run build

# 2) PHP + FrankenPHP
FROM dunglas/frankenphp:1-php8.4-bookworm AS base

RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && install-php-extensions intl zip pdo_pgsql

WORKDIR /app

FROM base AS dependencies

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-interaction \
    --no-progress \
    --no-scripts \
    --optimize-autoloader \
    --prefer-dist

COPY . .
COPY --from=assets /app/public/build ./public/build
RUN mkdir -p \
        storage/app/private \
        storage/app/public \
        storage/framework/cache \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
        bootstrap/cache \
    && composer dump-autoload --no-dev --classmap-authoritative \
    && php artisan view:cache

FROM base AS runtime

COPY --from=dependencies --chown=www-data:www-data /app /app
COPY --chown=www-data:www-data Caddyfile /etc/frankenphp/Caddyfile

RUN setcap CAP_NET_BIND_SERVICE=+eip /usr/local/bin/frankenphp \
    && chown -R www-data:www-data /config/caddy /data/caddy

# Nilai rahasia (APP_KEY, DATABASE_URL) dan APP_URL diisi lewat Environment Variables di Vercel.
ENV PORT=80 \
    APP_NAME="Cahaya Sembahyang" \
    APP_ENV=production \
    APP_DEBUG=false \
    APP_LOCALE=id \
    LOG_CHANNEL=stderr \
    DB_CONNECTION=pgsql \
    SESSION_DRIVER=database \
    CACHE_STORE=database \
    QUEUE_CONNECTION=sync

USER www-data

# Jalankan migrasi database otomatis setiap server menyala (aman diulang: hanya migrasi yang belum jalan).
# Kalau migrasi gagal, server tetap dinyalakan supaya web tidak mati total.
CMD ["sh", "-c", "php artisan migrate --force --no-interaction || echo 'Peringatan: migrasi otomatis gagal, server tetap dijalankan.'; exec frankenphp run --config /etc/frankenphp/Caddyfile"]
