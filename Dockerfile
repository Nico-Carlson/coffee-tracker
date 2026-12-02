FROM php:8.5-apache

RUN apt-get update \
&& apt-get install -y --no-install-recommends libjpeg62-turbo-dev libpng-dev libwebp-dev \
&& rm -rf /var/lib/apt/lists/* \
&& docker-php-ext-configure gd --with-jpeg --with-webp \
&& docker-php-ext-install gd pdo_mysql

RUN printf 'upload_max_filesize=16M\npost_max_size=20M\nmemory_limit=256M\n' \
> /usr/local/etc/php/conf.d/app.ini

COPY . /var/www/html/

RUN cp /var/www/html/includes/db_connect.example.php /var/www/html/includes/db_connect.php