FROM php:8.3-cli

RUN apt-get update \
    && apt-get install -y --no-install-recommends git unzip libpq-dev \
    && docker-php-ext-install pdo pdo_pgsql \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY composer.json composer.lock* ./
RUN composer install --no-interaction --prefer-dist --optimize-autoloader --no-scripts || true

COPY . .
RUN composer install --no-interaction --prefer-dist --optimize-autoloader
RUN chmod +x /var/www/html/docker-entrypoint.sh

EXPOSE 8000
CMD ["/var/www/html/docker-entrypoint.sh"]
