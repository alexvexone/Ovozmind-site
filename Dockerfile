FROM php:8.4-fpm-alpine

#ADD https://github.com/mlocati/docker-php-extension-installer/releases/latest/download/install-php-extensions /usr/local/bin/
COPY --from=mlocati/php-extension-installer:2 /usr/bin/install-php-extensions /usr/local/bin/

WORKDIR /var/www

ARG TIMEZONE=Asia/Tashkent

RUN apk --no-cache add \
    supervisor \
    dcron \
    tzdata \
    nginx \
    netcat-openbsd \
    bash

RUN chmod +x /usr/local/bin/install-php-extensions \
    && install-php-extensions \
    bcmath \
    ctype \
    fileinfo \
    json \
    mbstring \
    openssl \
    pdo \
    pdo_mysql  \
    mysqli \
    tokenizer \
    xml \
    gd \
    redis \
    memcached \
    zip \
    intl \
    pcntl \
    exif

# RUN install-php-extensions @composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

RUN apk add --no-cache git nano curl iputils \
    && rm -rf /var/cache/apk/* \
    && rm -rf /tmp/*

RUN mkdir -p /var/log/supervisor

COPY docker/app/php.ini /usr/local/etc/php/conf.d/uploads.ini
COPY docker/app/supervisor/supervisord.conf /etc/supervisord.conf
COPY docker/app/supervisor/workers /etc/supervisor.d
COPY docker/app/cron/cron.d/root /etc/cron.d/root
COPY docker/nginx/nginx.conf /etc/nginx/nginx.conf
COPY docker/nginx/site.conf /etc/nginx/http.d/default.conf
COPY docker/php-fpm.conf /usr/local/etc/php-fpm.d/zz-docker.conf

COPY . /var/www/
# RUN echo "upstream php-upstream { server 127.0.0.1:9000; }" > /etc/nginx/conf.d/upstream.conf

COPY docker/migrate-db.sh /var/www/migrate-db.sh
RUN chmod +x /var/www/migrate-db.sh

RUN mkdir -p /var/log/php-fpm/

RUN ln -sf /dev/stdout /var/log/nginx/access.log \
    && ln -sf /dev/stderr /var/log/nginx/error.log


RUN chmod -R 777 /var/www/storage/

RUN composer install

EXPOSE 80

CMD ["/var/www/migrate-db.sh"]
