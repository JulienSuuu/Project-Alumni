FROM php:8.2-apache
# Installation des dépendances pour PostgreSQL
RUN apt-get update && apt-get install -y libpq-dev \
    && docker-php-ext-install pdo pdo_pgsql
RUN a2enmod rewrite
COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf