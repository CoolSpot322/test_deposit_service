FROM php:8.4-fpm

ARG APP_ID=1000
RUN groupadd -g "$APP_ID" app \
  && useradd -u "$APP_ID" -g app -d /var/www -s /bin/bash app

RUN mkdir -p /sock /var/www \
 && chown -R app:app /sock /var/www 

RUN apt-get update && apt-get install -y \
    libpq-dev \
    libicu-dev \
    git \
    unzip \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libwebp-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    curl \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

RUN pecl channel-update pecl.php.net && pecl install xdebug-3.4.0 redis && docker-php-ext-enable redis

# Установка расширений PHP
RUN docker-php-ext-install pdo_pgsql pgsql mbstring exif xml zip gd sockets intl

RUN docker-php-ext-enable xdebug

# Установка Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

CMD ["php-fpm"]

USER app:app

VOLUME /var/www
WORKDIR /var/www