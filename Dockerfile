FROM php:8.3-apache

WORKDIR /var/www/html
COPY index.php process.php style.css script.js ./

RUN a2enmod headers

CMD ["bash", "-lc", "set -e; port=${PORT:-10000}; sed -i \"s/Listen 80/Listen ${port}/\" /etc/apache2/ports.conf; sed -i \"s/:80>/:${port}>/\" /etc/apache2/sites-available/000-default.conf; exec apache2-foreground"]
