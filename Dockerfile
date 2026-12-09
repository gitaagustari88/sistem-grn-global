FROM php:8.2-apache

# Install system dependencies, CA certificates (for TiDB Cloud TLS), and PHP extensions
RUN apt-get update && apt-get install -y --no-install-recommends \
        ca-certificates \
        curl \
        git \
        unzip \
        libicu-dev \
        libonig-dev \
        libzip-dev \
        libpng-dev \
        libjpeg62-turbo-dev \
        libfreetype6-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" \
        intl \
        mbstring \
        mysqli \
        pdo_mysql \
        zip \
        gd \
        opcache \
    && update-ca-certificates \
    && rm -rf /var/lib/apt/lists/*

# Enable Apache modules required by CodeIgniter 4
RUN a2enmod rewrite headers

# Configure Apache VirtualHost to serve CodeIgniter's public/ directory with .htaccess support
RUN printf '%s\n' \
        '<VirtualHost *:80>' \
        '    DocumentRoot /var/www/html/public' \
        '    <Directory /var/www/html/public>' \
        '        Options Indexes FollowSymLinks' \
        '        AllowOverride All' \
        '        Require all granted' \
        '    </Directory>' \
        '    ErrorLog ${APACHE_LOG_DIR}/error.log' \
        '    CustomLog ${APACHE_LOG_DIR}/access.log combined' \
        '</VirtualHost>' \
        > /etc/apache2/sites-available/000-default.conf

# PHP runtime configuration
RUN printf "upload_max_filesize=20M\npost_max_size=25M\nmemory_limit=256M\n" \
    > /usr/local/etc/php/conf.d/app.ini

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Install PHP dependencies first for better layer caching
COPY composer.json composer.lock ./
RUN composer install --no-interaction --prefer-dist --optimize-autoloader

# Copy application source
COPY . /var/www/html

# Ensure writable and upload directories exist with proper permissions
RUN mkdir -p \
        /etc/ssl/tidb \
        writable/cache \
        writable/debugbar \
        writable/logs \
        writable/session \
        writable/uploads \
        public/uploads \
    && cp /var/www/html/isrgrootx1.pem /etc/ssl/tidb/isrgrootx1.pem \
    && chmod 644 /etc/ssl/tidb/isrgrootx1.pem \
    && chown -R www-data:www-data writable public/uploads \
    && chmod -R 775 writable public/uploads

EXPOSE 80
