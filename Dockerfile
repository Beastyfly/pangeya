# Используем официальный образ PHP с Apache
FROM php:8.1-apache

# Устанавливаем системные зависимости
RUN apt-get update && apt-get install -y \
    libzip-dev \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libonig-dev \
    libxml2-dev \
    libcurl4-openssl-dev \
    libssl-dev \
    libicu-dev \
    libmemcached-dev \
    libmcrypt-dev \
    libgd-dev \
    libwebp-dev \
    zip \
    unzip \
    git \
    curl \
    wget \
    nano \
    && rm -rf /var/lib/apt/lists/*

# Настраиваем GD расширение
RUN docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp

# Устанавливаем PHP расширения
RUN docker-php-ext-install -j$(nproc) \
    pdo_mysql \
    mysqli \
    zip \
    gd \
    mbstring \
    xml \
    curl \
    intl \
    opcache \
    bcmath \
    soap

# Включаем mod_rewrite для Apache
RUN a2enmod rewrite
RUN a2enmod headers
RUN a2enmod ssl

# Настраиваем Apache
RUN echo "ServerName localhost" >> /etc/apache2/apache2.conf

# Создаем директорию для проекта
WORKDIR /var/www/html

# Копируем файлы проекта
COPY . /var/www/html/

# Устанавливаем права доступа
RUN chown -R www-data:www-data /var/www/html
RUN chmod -R 755 /var/www/html

# Настраиваем PHP
RUN echo "memory_limit = 512M" >> /usr/local/etc/php/conf.d/custom.ini
RUN echo "upload_max_filesize = 100M" >> /usr/local/etc/php/conf.d/custom.ini
RUN echo "post_max_size = 100M" >> /usr/local/etc/php/conf.d/custom.ini
RUN echo "max_execution_time = 300" >> /usr/local/etc/php/conf.d/custom.ini
RUN echo "max_input_vars = 3000" >> /usr/local/etc/php/conf.d/custom.ini
RUN echo "date.timezone = Europe/Moscow" >> /usr/local/etc/php/conf.d/custom.ini

# Настраиваем OPcache
RUN echo "opcache.enable=1" >> /usr/local/etc/php/conf.d/opcache.ini
RUN echo "opcache.memory_consumption=128" >> /usr/local/etc/php/conf.d/opcache.ini
RUN echo "opcache.interned_strings_buffer=8" >> /usr/local/etc/php/conf.d/opcache.ini
RUN echo "opcache.max_accelerated_files=4000" >> /usr/local/etc/php/conf.d/opcache.ini
RUN echo "opcache.revalidate_freq=2" >> /usr/local/etc/php/conf.d/opcache.ini
RUN echo "opcache.fast_shutdown=1" >> /usr/local/etc/php/conf.d/opcache.ini

# Создаем директории для Битрикс
RUN mkdir -p /var/www/html/bitrix/cache \
    && mkdir -p /var/www/html/bitrix/managed_cache \
    && mkdir -p /var/www/html/bitrix/stack_cache \
    && mkdir -p /var/www/html/bitrix/tmp \
    && mkdir -p /var/www/html/upload \
    && chown -R www-data:www-data /var/www/html/bitrix \
    && chown -R www-data:www-data /var/www/html/upload

# Открываем порт 80
EXPOSE 80

# Запускаем Apache
CMD ["apache2-foreground"]


