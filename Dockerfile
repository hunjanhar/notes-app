FROM php:8.2-alpine

RUN apk update && apk upgrade --no-cache

RUN docker-php-ext-install pdo pdo_mysql mysqli

RUN echo "output_buffering = On" > /usr/local/etc/php/conf.d/output-buffering.ini

COPY --chown=www-data:www-data . /var/www/html/

RUN mkdir -p /home/www-data && chown -R www-data:www-data /home/www-data
ENV HOME=/home/www-data

USER www-data

EXPOSE 80

CMD ["php", "-S", "0.0.0.0:80", "-t", "/var/www/html"]