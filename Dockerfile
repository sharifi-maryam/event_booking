FROM php:8.3-cli

RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libzip-dev \
    libpng-dev \
    libonig-dev \
    libxml2-dev

RUN docker-php-ext-install pdo_mysql mbstring bcmath gd zip

RUN pecl install redis && docker-php-ext-enable redis

RUN apt-get update && apt-get install -y netcat-openbsd

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

COPY . .

RUN composer install --no-interaction --prefer-dist

CMD ["bash", "-c", "set -e; \
if [ ! -f .env ]; then cp .env.example .env; fi; \
if ! grep -q '^APP_KEY=base64' .env; then php artisan key:generate; fi; \
echo 'Waiting for MySQL...'; \
until nc -z mysql 3306; do sleep 1; done; \
echo 'MySQL is up'; \
php artisan migrate --force || true; \
php artisan db:seed --force || true; \
exec php artisan serve --host=0.0.0.0 --port=8000"]
