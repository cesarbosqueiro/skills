# syntax=docker/dockerfile:1
ARG PHP_VERSION=8.5
ARG NODE_VERSION=24
ARG NGINX_VERSION=1.30
ARG COMPOSER_VERSION=2.9
ARG EXTENSION_INSTALLER_VERSION=2.9

FROM composer:${COMPOSER_VERSION} AS composer
FROM mlocati/php-extension-installer:${EXTENSION_INSTALLER_VERSION} AS extension-installer

FROM php:${PHP_VERSION}-fpm-alpine AS base
WORKDIR /app
COPY --from=extension-installer /usr/bin/install-php-extensions /usr/local/bin/
RUN install-php-extensions bcmath intl opcache pcntl pdo_mysql pdo_pgsql redis zip \
    && apk upgrade --no-cache \
    && apk add --no-cache fcgi \
    && addgroup -S -g 10001 app \
    && adduser -S -D -H -u 10001 -G app -h /app -s /sbin/nologin app
COPY docker/php/zz-app.conf /usr/local/etc/php-fpm.d/zz-app.conf
COPY --chmod=0755 docker/php/entrypoint.sh /usr/local/bin/app-entrypoint
STOPSIGNAL SIGQUIT
EXPOSE 9000

FROM base AS deps
COPY --from=composer /usr/bin/composer /usr/local/bin/composer
COPY composer.json composer.lock ./
RUN --mount=type=cache,target=/root/.composer/cache \
    composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction

FROM node:${NODE_VERSION}-trixie-slim AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN --mount=type=cache,target=/root/.npm \
    npm ci
COPY --from=deps /app/vendor ./vendor
COPY . .
RUN npm run build

FROM base AS dev
COPY --from=composer /usr/bin/composer /usr/local/bin/composer
RUN install-php-extensions xdebug \
    && cp "$PHP_INI_DIR/php.ini-development" "$PHP_INI_DIR/php.ini"
COPY composer.json composer.lock ./
RUN --mount=type=cache,target=/root/.composer/cache \
    composer install --no-scripts --no-autoloader --prefer-dist --no-interaction \
    && chown -R app:app /app
USER 10001:10001
CMD ["php-fpm"]

FROM base AS build
COPY --from=composer /usr/bin/composer /usr/local/bin/composer
COPY --from=deps /app/vendor ./vendor
COPY . .
COPY --from=assets /app/public/build ./public/build
RUN composer dump-autoload --no-dev --classmap-authoritative --no-interaction \
    && rm -rf tests node_modules

FROM dev AS test
COPY --chown=app:app . .
RUN composer dump-autoload --no-interaction
CMD ["sh", "-c", "vendor/bin/pint --test && vendor/bin/phpstan analyse && php artisan test"]

FROM nginxinc/nginx-unprivileged:${NGINX_VERSION}-alpine AS prod-web
USER 0
RUN apk upgrade --no-cache
USER 101
COPY docker/nginx/laravel.conf /etc/nginx/conf.d/default.conf
COPY --from=build /app/public /app/public
EXPOSE 8080

FROM base AS prod
ARG APP_VERSION=dev
ARG APP_REVISION=unknown
ENV APP_VERSION=${APP_VERSION} \
    APP_REVISION=${APP_REVISION}
RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"
COPY docker/php/opcache.ini "$PHP_INI_DIR/conf.d/zz-opcache.ini"
COPY --from=build /app /app
RUN mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs \
    && chown -R app:app storage bootstrap/cache
USER 10001:10001
ENTRYPOINT ["app-entrypoint"]
CMD ["php-fpm"]
