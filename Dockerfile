FROM php:8.4-apache

RUN apt-get update && apt-get install -y libpq-dev git unzip \
    && docker-php-ext-install pdo pdo_pgsql

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

RUN a2enmod rewrite
RUN curl -sL https://github.com/axllent/mailpit/releases/download/v1.15.0/mailpit-linux-amd64.tar.gz | tar xz \
    && mv mailpit /usr/local/bin/ \
    && echo 'sendmail_path = "/usr/local/bin/mailpit sendmail -S mailpit:1025"' > /usr/local/etc/php/conf.d/mailpit.ini
COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf