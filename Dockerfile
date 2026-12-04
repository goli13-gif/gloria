FROM wordpress:php8.3-apache

RUN docker-php-ext-install pdo_mysql

COPY app/ /usr/src/wordpress/app/
