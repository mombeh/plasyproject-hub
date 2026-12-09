# Node.js provides the frontend build environment.
FROM node:24-bookworm-slim AS node

# PHP build environment.
FROM serversideup/php:8.3-cli AS build

USER root

# Install the extensions required for the application and PostgreSQL.
RUN install-php-extensions intl bcmath pdo_pgsql

# Copy Node.js and npm from the Node image.
COPY --from=node /usr/local/bin/node /usr/local/bin/node
COPY --from=node /usr/local/lib/node_modules/npm /usr/local/lib/node_modules/npm

RUN ln -sf /usr/local/lib/node_modules/npm/bin/npm-cli.js /usr/local/bin/npm \
    && ln -sf /usr/local/lib/node_modules/npm/bin/npx-cli.js /usr/local/bin/npx

WORKDIR /var/www/html

COPY --chown=www-data:www-data . .

USER www-data

# Install production PHP dependencies.
RUN composer install \
    --no-dev \
    --no-interaction \
    --prefer-dist \
    --optimize-autoloader

# Install frontend dependencies and compile assets.
RUN npm ci \
    && npm run build \
    && rm -rf node_modules

# Production image with Nginx and PHP-FPM.
FROM serversideup/php:8.3-fpm-nginx AS production

USER root

RUN install-php-extensions intl bcmath pdo_pgsql

WORKDIR /var/www/html

COPY --from=build --chown=www-data:www-data /var/www/html /var/www/html

ENV APP_ENV=production
ENV APP_DEBUG=false
ENV LOG_CHANNEL=stderr
ENV PHP_OPCACHE_ENABLE=1
ENV NGINX_HTTP_PORT=10000

# On start: storage:link, wait for the database (up to 30s), migrate --force, then optimize.
# A failed step stops the container before Nginx starts, so a broken deploy never serves traffic.
# The admin account is NOT seeded automatically: run `php artisan db:seed --force` once.
ENV AUTORUN_ENABLED=true

EXPOSE 10000

USER www-data
