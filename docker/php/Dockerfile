FROM php:8.6-fpm

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
COPY --from=ghcr.io/php/pie:bin /pie /usr/local/bin/pie

RUN apt-get update && apt-get install -y --no-install-recommends \
        git curl zip unzip automake libtool \
        libfreetype6-dev libjpeg62-turbo-dev libpng-dev libwebp-dev \
        libicu-dev libonig-dev libpq-dev libxml2-dev libzip-dev \
        libmemcached-dev libsasl2-dev zlib1g-dev \
    && rm -rf /var/lib/apt/lists/* \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j"$(nproc)" \
        bcmath exif gd intl mbstring pdo_mysql pdo_pgsql soap sockets zip \
    && pie install --no-interaction --no-cache 'phpredis/phpredis:dev-develop' \
    && pie install --no-interaction --no-cache 'php-memcached/php-memcached:dev-master' \
    && pie install --no-interaction --no-cache 'xdebug/xdebug:dev-master'

ENV XDEBUG_MODE=off

# установка пользователя с UID и GID текущего пользователя
ARG UID=1000
ARG GID=1000
ARG USER=appuser

RUN groupadd -g ${GID} ${USER} \
    && useradd -u ${UID} -g ${GID} -m -s /bin/bash ${USER}

# отключение уведомлений NOTICE: 'user' directive is ignored when FPM is not running as root
RUN sed -i '/^user =/d; /^group =/d' /usr/local/etc/php-fpm.d/www.conf

WORKDIR /var/www/html
RUN mkdir -p /var/run/php && chown -R ${USER}:${USER} /var/www/html /var/run/php
USER ${USER}

CMD ["php-fpm"]