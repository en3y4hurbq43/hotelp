# Backend Laravel para Render (PostgreSQL)
FROM php:8.2-cli

# Extensiones de PHP necesarias (incluye PostgreSQL)
RUN apt-get update && apt-get install -y \
    libpq-dev libzip-dev zip unzip git \
    && docker-php-ext-install pdo pdo_pgsql zip \
    && rm -rf /var/lib/apt/lists/*

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY . .

RUN composer install --no-dev --optimize-autoloader --no-interaction

# Al arrancar: aplica migraciones, siembra datos y levanta el servidor.
# Render asigna el puerto en la variable $PORT.
CMD php artisan migrate --force \
    && php artisan db:seed --force \
    && php artisan serve --host 0.0.0.0 --port ${PORT:-8000}
