FROM php:8.4-apache
RUN a2enmod headers && printf 'ServerTokens Prod\nServerSignature Off\n' > /etc/apache2/conf-available/security.conf
COPY deploy/apache.conf /etc/apache2/conf-enabled/cryptarc.conf
COPY deploy/php.ini /usr/local/etc/php/conf.d/cryptarc.ini
COPY index.php health.php /var/www/html/
COPY challenges /var/www/html/challenges
COPY includes /var/www/html/includes
COPY assets /var/www/html/assets
RUN find /var/www/html -name '*.php' -exec php -l {} \;
ENV PORT=10000 APP_ENV=production
EXPOSE 10000
CMD ["sh", "-c", "sed -i \"s/Listen 80/Listen ${PORT}/\" /etc/apache2/ports.conf && sed -i \"s/:80>/:${PORT}>/\" /etc/apache2/sites-available/000-default.conf && exec apache2-foreground"]
