FROM php:8.2-apache

# Install packages + Node.js
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    zip \
    curl \
    libpq-dev \
    libzip-dev \
    libicu-dev \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    nodejs \
    npm

# PHP Extensions
RUN docker-php-ext-configure gd --with-freetype --with-jpeg

RUN docker-php-ext-install \
    pdo \
    pdo_pgsql \
    zip \
    intl \
    gd

# Enable Apache Rewrite
RUN a2enmod rewrite

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY . .

# Apache Configuration
COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf

# Install PHP Dependencies
RUN composer install --no-dev --optimize-autoloader

# Install Node Dependencies
RUN npm install

# Build Vite Assets
RUN npm run build

# Laravel Setup
RUN cp .env.example .env || true

RUN php artisan key:generate || true

RUN php artisan storage:link || true

RUN php artisan filament:assets || true

RUN php artisan optimize:clear

RUN chown -R www-data:www-data storage bootstrap/cache

EXPOSE 80

CMD php artisan migrate --force && apache2-foreground