FROM php:8.2-fpm

# Installer les dépendances
RUN apt-get update && apt-get install -y \
    git unzip curl libonig-dev libzip-dev zlib1g-dev \
    && docker-php-ext-install pdo_mysql mbstring zip

# Installer Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copier le projet
COPY . .

# Installer les dépendances Laravel
RUN composer install

# Exposer le port
EXPOSE 8000

# Commande par défaut
CMD php artisan serve --host=0.0.0.0 --port=8000
