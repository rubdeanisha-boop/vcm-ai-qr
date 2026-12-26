FROM php:8.3-apache

# Install system dependencies for PostgreSQL, cURL, mbstring, SSL
RUN apt-get update && apt-get install -y --no-install-recommends \
    libpq-dev \
    libcurl4-openssl-dev \
    libonig-dev \
    libsqlite3-dev \
    ca-certificates \
    && docker-php-ext-install -j$(nproc) \
        pdo \
        pdo_pgsql \
        pgsql \
        pdo_mysql \
        pdo_sqlite \
        curl \
        mbstring \
    && a2enmod rewrite headers \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Configure Apache DocumentRoot to /var/www/html/public
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
    && printf '<Directory /var/www/html/public>\n    Options -Indexes +FollowSymLinks\n    AllowOverride All\n    Require all granted\n</Directory>\n' > /etc/apache2/conf-available/vcm-public.conf \
    && a2enconf vcm-public

# Production PHP defaults
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && printf "upload_max_filesize=10M\npost_max_size=12M\nmemory_limit=256M\nexpose_php=Off\n" > "$PHP_INI_DIR/conf.d/vcm.ini"

WORKDIR /var/www/html
COPY . /var/www/html

# Ensure writable directories for uploads, QR inventory & SQLite fallback
RUN mkdir -p /var/www/html/storage/qr-inventory /var/www/html/public/uploads /var/www/html/database \
    && chown -R www-data:www-data /var/www/html/storage /var/www/html/public/uploads /var/www/html/database \
    && chmod -R 775 /var/www/html/storage /var/www/html/public/uploads /var/www/html/database \
    && chmod +x /var/www/html/docker/entrypoint.sh

EXPOSE 10000
ENTRYPOINT ["/var/www/html/docker/entrypoint.sh"]
