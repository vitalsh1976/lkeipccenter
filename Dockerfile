FROM php:8.1-fpm

ARG uid=1000
ARG user=admin

RUN apt-get update && apt-get install -y \
git \
curl \
libpng-dev \
libonig-dev \
libxml2-dev \
zip \
unzip
# чистка кэша
RUN apt-get clean && rm -rf /var/lib/apt/lists/*
# установка расширений PHP
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd


RUN useradd -G www-data,root -u $uid -d /home/$user $user
RUN mkdir -p /home/$user/.composer && \
    chown -R $user:$user /home/$user
# получение последней версии Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Install supervisord
RUN apt-get update && apt-get upgrade -y && apt-get install -y supervisor

# Make supervisor log directory
RUN mkdir -p /var/log/supervisor

# Copy local supervisord.conf to the conf.d directory
COPY --chown=root:root ./docker-compose/supervisor/supervisord.conf /etc/supervisor/conf.d/supervisord.conf

# Start supervisord
CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/supervisord.conf"]