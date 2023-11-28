# Устанавливаем образ PHP с нужной версией
FROM php:8.2-fpm

# Устанавливаем зависимости для работы расширений PHP
RUN apt-get update && apt-get install -y \
    libpq-dev \
    libzip-dev \
    libxml2-dev \
    git \
    && docker-php-ext-install \
    pdo_pgsql \
    pgsql \
    zip \
    soap

# Устанавливаем Composer
RUN curl -sS https://getcomposer.org/installer | php -- \
    --filename=composer \
    --install-dir=/usr/local/bin

# Устанавливаем рабочую директорию
WORKDIR /var/www

# Копируем исходный код приложения в контейнер
COPY . /var/www

# Устанавливаем зависимости Composer
RUN composer install --no-interaction


# Открываем порт 9000
EXPOSE 9000

# Запускаем PHP-FPM
CMD ["php-fpm"]
