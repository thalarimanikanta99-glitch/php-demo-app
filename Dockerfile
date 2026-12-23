
FROM php:8.2-apache

WORKDIR /var/www/html

COPY index.php .

COPY style.css .

EXPOSE 80

CMD ["apache2-foreground"]
