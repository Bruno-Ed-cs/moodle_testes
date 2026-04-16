FROM php:8.2-apache

RUN apt-get update && apt-get install -y \
    libpq-dev \
    libzip-dev \
    libicu-dev \
    libxml2-dev \
    libcurl4-openssl-dev \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libonig-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install \
        # Required extensions
        pdo_pgsql \
        pgsql \
        zip \
        intl \
        xml \
        gd \
        # Recommended extensions
        soap \
        exif \
        # Additional useful extensions
        curl \
        mbstring \
        iconv

RUN mkdir -p /var/www/moodledata && \
    chown -R www-data:www-data /var/www/moodledata && \
    chmod -R 755 /var/www/moodledata

RUN echo "max_input_vars = 5000" >> /usr/local/etc/php/conf.d/moodle.ini

# Also ensure the web root has proper ownership
RUN chown -R www-data:www-data /var/www/html
