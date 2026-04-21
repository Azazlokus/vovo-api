FROM php:8.4-fpm-alpine

# System deps
RUN apk add --no-cache \
    bash \
    curl \
    unzip \
    git \
    oniguruma-dev \
    libpng-dev \
    libxml2-dev \
    icu-dev \
    linux-headers \
    $PHPIZE_DEPS

# PHP extensions
RUN docker-php-ext-install \
    pdo_mysql \
    mbstring \
    bcmath \
    opcache \
    intl

# Redis extension via PECL
RUN pecl install redis && docker-php-ext-enable redis

# Opcache config (production-ready)
COPY opcache.ini /usr/local/etc/php/conf.d/opcache.ini

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

# Run as non-root
RUN addgroup -g 1000 www && adduser -u 1000 -G www -s /bin/sh -D www
USER www

EXPOSE 9000
