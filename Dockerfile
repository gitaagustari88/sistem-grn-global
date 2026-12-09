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

# Set Apache DocumentRoot to CodeIgniter's public/ directory
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
    && printf '<Directory /var/www/html/public>\n\tOptions Indexes FollowSymLinks\n\tAllowOverride All\n\tRequire all granted\n</Directory>\n' \
        > /etc/apache2/conf-available/codeigniter.conf \
    && a2enconf codeigniter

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
