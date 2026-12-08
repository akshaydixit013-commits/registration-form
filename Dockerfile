FROM php:8.4-apache
WORKDIR /var/www/html
COPY index.html style.css script.js result.js jquery.min.js jquery-LICENSE.txt submit.php /var/www/html/
EXPOSE 80
