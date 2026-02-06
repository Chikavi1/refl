FROM php:8.3-fpm

# Instalar dependencias del sistema
RUN apt-get update && apt-get install -y \
    git curl unzip zip \
    libpng-dev libonig-dev libxml2-dev libzip-dev libicu-dev libpq-dev \
    && docker-php-ext-configure intl \
    && docker-php-ext-install pdo pdo_pgsql pgsql mbstring exif pcntl bcmath gd zip intl \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Instalar Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Crear usuario y grupo para la aplicación
ARG USER_ID=1000
ARG GROUP_ID=1000
RUN groupadd -g ${GROUP_ID} www-user || true
RUN useradd -u ${USER_ID} -g www-user -m -d /home/www-user -s /bin/bash www-user || true

# Crear directorio de la aplicación y establecer permisos
WORKDIR /var/www

# Copiar archivos de la aplicación (se hace en docker-compose)
# COPY . .

# Establecer permisos
RUN chown -R www-user:www-user /var/www

# Cambiar al usuario no root
USER www-user

# Exponer el puerto
EXPOSE 9000

# Comando de inicio
CMD ["php-fpm"]
