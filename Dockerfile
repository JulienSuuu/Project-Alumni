FROM php:8.2-apache
# Installation des dépendances pour PostgreSQL
RUN apt-get update && apt-get install -y libpq-dev \
    && docker-php-ext-install pdo pdo_pgsql
RUN a2enmod rewrite
RUN curl -sL https://github.com/axllent/mailpit/releases/download/v1.15.0/mailpit-linux-amd64.tar.gz | tar xz \
    && mv mailpit /usr/local/bin/ \
    && echo 'sendmail_path = "/usr/local/bin/mailpit sendmail -S mailpit:1025"' > /usr/local/etc/php/conf.d/mailpit.ini
COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf