FROM dunglas/frankenphp:php8.5-alpine@sha256:8b15993933947cce4fa9dc1f071f4c97cb58642d5ec7dd72ff8145330ca41dc6 AS base

WORKDIR /app

# Install required PHP extensions cleanly using the built-in helper script
RUN install-php-extensions \
      pdo_pgsql \
      mbstring \
      intl \
      zip \
      gd \
      xml \
      opcache

# Copy Composer binary from official image
COPY --from=composer:2.8@sha256:5248900ab8b5f7f880c2d62180e40960cd87f60149ec9a1abfd62ac72a02577c /usr/bin/composer /usr/bin/composer


# ── STAGE 2: Composer Dependencies ──────────────────────────────────────
FROM base AS vendor

# Use apk (Alpine's package manager) instead of apt-get
RUN apk add --no-cache git unzip

COPY composer.json composer.lock ./

RUN composer install --no-dev --no-interaction --prefer-dist \
      --optimize-autoloader --no-scripts


# ── STAGE 3: Production Runner ──────────────────────────────────────────
FROM base AS runner

# Copy vendor folder from Stage 2
COPY --from=vendor /app/vendor /app/vendor

# Copy the rest of the Laravel application source code
COPY . /app

# Set proper permissions for Laravel storage and cache directories
RUN mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache \
    && chown -R www-data:www-data /app/storage /app/bootstrap/cache \
    && chmod -R 775 /app/storage /app/bootstrap/cache

USER www-data

# Expose port 80 for HTTP traffic
EXPOSE 80

# Run FrankenPHP in embedded PHP server mode pointing to Laravel's public directory
CMD ["frankenphp", "php-server", "--root", "/app/public"]