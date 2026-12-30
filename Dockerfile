FROM php:8.4-apache

# git and unzip let Composer download packages; pdo_mysql is not in the base image.
RUN apt-get update \
    && apt-get install -y --no-install-recommends git unzip \
    && rm -rf /var/lib/apt/lists/* \
    && docker-php-ext-install pdo_mysql \
    && a2enmod rewrite

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf

# A port above 1024 lets Apache run without root. Hosts such as Render set their own PORT.
ENV PORT=8080
RUN echo 'Listen ${PORT}' > /etc/apache2/ports.conf \
    && chown www-data:www-data /var/www/html

USER www-data
WORKDIR /var/www/html
# Composer and Tinker need a home directory that www-data can write to.
ENV HOME=/tmp

# Dependencies first, so code changes do not reinstall them.
# Dev packages are included because the seeder uses Faker.
COPY --chown=www-data:www-data composer.json composer.lock ./
# Fewer parallel downloads and up to three attempts, for slow or unstable networks.
ENV COMPOSER_MAX_PARALLEL_HTTP=6
RUN for attempt in 1 2 3; do \
        composer install --no-interaction --no-progress --no-scripts --no-autoloader && break; \
        [ "$attempt" = 3 ] && exit 1; \
        sleep 3; \
    done \
    && composer clear-cache

COPY --chown=www-data:www-data . .
RUN composer dump-autoload --optimize

EXPOSE 8080
ENTRYPOINT ["sh", "docker/entrypoint.sh"]
CMD ["apache2-foreground"]
