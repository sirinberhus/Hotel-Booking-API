FROM php:8.2-fpm

# 1. Set working directory
WORKDIR /var/www/html

# 2. Install system dependencies
RUN apt-get update && apt-get install -y \
    libpq-dev \
    libicu-dev \
    zip \
    unzip \
    git \
    curl \
    libpng-dev \
    libjpeg-dev \
    libwebp-dev \
    libfreetype6-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev

# 3. Clear cache
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# 4. Configure and install PHP extensions
RUN docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install \
    gd \
    pdo \
    pdo_pgsql \
    bcmath \
    zip \
    exif \
    opcache \
    intl \
    mbstring \
    pcntl

# 5. Get Composer
COPY --from=composer:2.8.11 /usr/bin/composer /usr/bin/composer

# 6. Create non-root user
RUN groupadd -g 1000 laravel && \
    useradd -u 1000 -g laravel -m -s /bin/bash laravel

# 7. Set permissions
RUN chown -R laravel:laravel /var/www/html

# 8. Switch to user
USER laravel

# 9. Start PHP-FPM
CMD ["php-fpm"]