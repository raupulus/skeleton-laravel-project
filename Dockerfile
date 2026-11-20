# ==============================================================================
# Stage 1: Compilación de assets frontend con Node + pnpm
# ==============================================================================
FROM node:22-alpine AS assets

WORKDIR /app

RUN corepack enable && corepack prepare pnpm@latest --activate

COPY package.json pnpm-lock.yaml vite.config.js ./
RUN pnpm install --frozen-lockfile

COPY resources ./resources
COPY public ./public
RUN pnpm run build

# ==============================================================================
# Stage 2: Base PHP 8.5 FPM con extensiones requeridas por Laravel/Filament/DomPDF
# ==============================================================================
FROM php:8.5-fpm-alpine AS base

RUN apk add --no-cache \
        freetype-dev \
        icu-dev \
        libjpeg-turbo-dev \
        libpng-dev \
        libwebp-dev \
        libxml2-dev \
        libzip-dev \
        oniguruma-dev \
        postgresql-dev \
    && apk add --no-cache --virtual .build-deps $PHPIZE_DEPS \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j$(nproc) \
        bcmath \
        exif \
        gd \
        intl \
        mbstring \
        pcntl \
        pdo \
        pdo_pgsql \
        xml \
        zip \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && apk del .build-deps

COPY docker/php/php.ini /usr/local/etc/php/conf.d/custom.ini
COPY docker/php/opcache.ini /usr/local/etc/php/conf.d/opcache.ini

WORKDIR /var/www/html

# ==============================================================================
# Stage 3: Target de desarrollo (OPcache recarga cambios, Composer disponible)
# ==============================================================================
FROM base AS dev

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

RUN echo "opcache.validate_timestamps = 1" > /usr/local/etc/php/conf.d/opcache-dev.ini

EXPOSE 9000
CMD ["php-fpm"]

# ==============================================================================
# Stage 4: Dependencias PHP de producción (sin dev)
# ==============================================================================
FROM base AS vendor

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction

COPY . .
RUN composer dump-autoload --optimize --no-dev --classmap-authoritative

# ==============================================================================
# Stage 5: Imagen final mínima de producción
# ==============================================================================
FROM base AS prod

COPY --chown=root:www-data . .
COPY --from=vendor --chown=root:www-data /var/www/html/vendor ./vendor
COPY --from=assets --chown=root:www-data /app/public/build ./public/build

RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

EXPOSE 9000
CMD ["php-fpm"]
