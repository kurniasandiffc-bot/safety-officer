FROM php:8.2-apache

# ============================================================
# SYSTEM DEPENDENCIES
# ============================================================

RUN apt-get update && apt-get install -y \
    git \
    unzip \
    zip \
    curl \
    nodejs \
    npm \
    libzip-dev \
    libicu-dev \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libsqlite3-dev \
    sqlite3 \
    && rm -rf /var/lib/apt/lists/*


# ============================================================
# PHP EXTENSIONS
# ============================================================

RUN docker-php-ext-configure gd \
    --with-freetype \
    --with-jpeg

RUN docker-php-ext-install \
    pdo \
    pdo_sqlite \
    zip \
    intl \
    gd


# ============================================================
# APACHE
# ============================================================

RUN a2enmod rewrite


# ============================================================
# COMPOSER
# ============================================================

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer


# ============================================================
# APPLICATION
# ============================================================

WORKDIR /var/www/html

COPY . .


# ============================================================
# APACHE CONFIG
# ============================================================

COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf


# ============================================================
# COMPOSER
# ============================================================

RUN composer install \
    --no-dev \
    --optimize-autoloader \
    --no-interaction


# ============================================================
# NODE / VITE
# ============================================================

RUN npm install

RUN npm run build


# ============================================================
# SQLITE DATABASE
# ============================================================

RUN mkdir -p database

RUN touch database/database.sqlite


# ============================================================
# LARAVEL DIRECTORIES
# ============================================================

RUN mkdir -p \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache


# ============================================================
# STORAGE LINK
# ============================================================

RUN php artisan storage:link || true


# ============================================================
# CLEAR CACHE
# ============================================================

RUN php artisan optimize:clear || true


# ============================================================
# PERMISSIONS
# ============================================================

RUN chown -R www-data:www-data \
    storage \
    bootstrap/cache \
    database

RUN chmod -R 775 \
    storage \
    bootstrap/cache \
    database


# ============================================================
# PORT
# ============================================================

EXPOSE 80


# ============================================================
# START APPLICATION
# ============================================================

CMD php artisan migrate --force && \
    php artisan db:seed --force && \
    chown -R www-data:www-data storage bootstrap/cache database && \
    chmod -R 775 storage bootstrap/cache database && \
    exec apache2-foreground