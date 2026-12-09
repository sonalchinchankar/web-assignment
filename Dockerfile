FROM php:8.3-apache

WORKDIR /var/www/html

COPY index.html /var/www/html/index.html
COPY assignment-1/ /var/www/html/assignment-1/
COPY assignment-2/ /var/www/html/assignment-2/
RUN rm -f /var/www/html/assignment-2/Dockerfile

EXPOSE 80

CMD ["sh", "-c", "sed -i \"s/Listen .*/Listen ${PORT:-80}/\" /etc/apache2/ports.conf && sed -i \"s/<VirtualHost \\*:[0-9]*>/<VirtualHost *:${PORT:-80}>/\" /etc/apache2/sites-available/000-default.conf && apache2-foreground"]
