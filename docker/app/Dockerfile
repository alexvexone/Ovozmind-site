FROM php:8.5-fpm-alpine

ADD https://github.com/mlocati/docker-php-extension-installer/releases/latest/download/install-php-extensions /usr/local/bin/

RUN apk --no-cache add \
    supervisor \
    dcron \
    tzdata

RUN chmod +x /usr/local/bin/install-php-extensions \
    && install-php-extensions \
    bcmath \
    ctype \
    fileinfo \
    json \
    mbstring \
    openssl \
    pdo \
    pdo_pgsql  \
    pgsql \
    mysqli \
    tokenizer \
    xml \
    gd \
    redis \
    memcached \
    zip \
    intl \
    pcntl \
    xdebug \
    exif

RUN install-php-extensions @composer

RUN apk add --no-cache git nano curl iputils \
    && rm -rf /var/cache/apk/* \
    && rm -rf /tmp/*

RUN mkdir -p /var/log/supervisor

#CMD ["sh", "-c", "./entrypoint.sh && /usr/bin/supervisord -c /etc/supervisord.conf"]


