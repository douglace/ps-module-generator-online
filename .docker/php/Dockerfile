# =============================================================================
# PS Module Generator PHP Dockerfile - Multi-stage Build
# =============================================================================

# -----------------------------------------------------------------------------
# Stage 1: Base PHP Image with Extensions
# -----------------------------------------------------------------------------
FROM php:8.3-fpm-alpine AS base

# Install system dependencies (no postgresql-dev — using SQLite)
RUN apk add --no-cache \
    bash \
    curl \
    git \
    netcat-openbsd \
    su-exec \
    icu-dev \
    libpng-dev \
    libjpeg-turbo-dev \
    libwebp-dev \
    freetype-dev \
    libzip-dev \
    oniguruma-dev \
    linux-headers \
    $PHPIZE_DEPS

# Configure and install PHP extensions
RUN docker-php-ext-configure gd \
        --with-freetype \
        --with-jpeg \
        --with-webp \
    && docker-php-ext-install -j$(nproc) \
        bcmath \
        exif \
        gd \
        intl \
        mbstring \
        opcache \
        pcntl \
        zip

# Clean up
RUN apk del $PHPIZE_DEPS linux-headers \
    && rm -rf /var/cache/apk/* /tmp/*

# Create application user
RUN addgroup -g 1000 www && adduser -u 1000 -G www -s /bin/sh -D www

# Set working directory
WORKDIR /var/www/html

# -----------------------------------------------------------------------------
# Stage 2: Composer Dependencies
# -----------------------------------------------------------------------------
FROM base AS composer-deps

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Copy composer files first for better caching
COPY composer.json composer.lock ./

# Copy path repository packages before composer install
COPY packages/ packages/

# Install dependencies (no dev for production)
RUN composer install \
    --no-dev \
    --no-scripts \
    --no-autoloader \
    --prefer-dist \
    --no-interaction

# -----------------------------------------------------------------------------
# Stage 3: Node Builder (Assets)
# -----------------------------------------------------------------------------
FROM node:20-alpine AS node-builder

WORKDIR /var/www/html

# Copy package files
COPY package.json package-lock.json ./

# Install dependencies
RUN npm ci --no-audit --no-fund

# Copy source files needed for build
COPY resources/ resources/
COPY vite.config.ts tsconfig.json components.json ./

# Build assets
RUN npm run build

# -----------------------------------------------------------------------------
# Stage 4: Production Image
# -----------------------------------------------------------------------------
FROM base AS production

# Copy PHP configuration
COPY .docker/php/php.ini /usr/local/etc/php/conf.d/99-custom.ini
COPY .docker/php/www.conf /usr/local/etc/php-fpm.d/www.conf

# Copy Composer from composer-deps stage
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Copy vendor directory from composer-deps stage
COPY --from=composer-deps /var/www/html/vendor ./vendor

# Copy built assets from node-builder stage
COPY --from=node-builder /var/www/html/public/build ./public/build

# Copy application code
COPY --chown=www:www . .

# Generate optimized autoloader
RUN composer dump-autoload --optimize --classmap-authoritative

# Create necessary directories and set permissions
RUN mkdir -p storage/framework/{cache,sessions,views} storage/logs storage/modules bootstrap/cache database \
    && chown -R www:www storage bootstrap/cache database \
    && chmod -R 775 storage bootstrap/cache database

# Copy and set up entrypoint and health check
COPY .docker/php/entrypoint.sh /usr/local/bin/entrypoint.sh
COPY .docker/php/php-fpm-healthcheck /usr/local/bin/php-fpm-healthcheck
RUN chmod +x /usr/local/bin/entrypoint.sh /usr/local/bin/php-fpm-healthcheck

# Switch to non-root user
USER www

# Expose PHP-FPM port
EXPOSE 9000

# Health check
HEALTHCHECK --interval=30s --timeout=5s --start-period=10s --retries=3 \
    CMD php-fpm-healthcheck || exit 1

ENTRYPOINT ["entrypoint.sh"]
CMD ["php-fpm"]

# -----------------------------------------------------------------------------
# Stage 5: Development Image
# -----------------------------------------------------------------------------
FROM base AS development

# Install Xdebug and additional dependencies
RUN apk add --no-cache $PHPIZE_DEPS linux-headers netcat-openbsd su-exec \
    && pecl install xdebug \
    && docker-php-ext-enable xdebug \
    && apk del $PHPIZE_DEPS linux-headers \
    && rm -rf /var/cache/apk/* /tmp/*

# Copy development PHP configuration
COPY .docker/php/php-dev.ini /usr/local/etc/php/conf.d/99-custom.ini
COPY .docker/php/www.conf /usr/local/etc/php-fpm.d/www.conf

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Copy and set up entrypoint and health check
COPY .docker/php/entrypoint.sh /usr/local/bin/entrypoint.sh
COPY .docker/php/php-fpm-healthcheck /usr/local/bin/php-fpm-healthcheck
RUN chmod +x /usr/local/bin/entrypoint.sh /usr/local/bin/php-fpm-healthcheck

# Create log directory with proper permissions
RUN mkdir -p /var/log/php \
    && touch /var/log/php/access.log /var/log/php/slow.log /var/log/php/error.log /var/log/php/fpm-error.log \
    && chown -R www:www /var/log/php \
    && chmod -R 775 /var/log/php

# Set permissions for development (www-data can write)
RUN chown -R www:www /var/www/html

# Expose PHP-FPM port
EXPOSE 9000

# Run entrypoint as root, it will switch to www user for php-fpm
ENTRYPOINT ["entrypoint.sh"]
CMD ["php-fpm"]
