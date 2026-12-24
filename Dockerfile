FROM php:8.2-apache
RUN rm -f /etc/apache2/mods-enabled/mpm_event.* /etc/apache2/mods-enabled/mpm_worker.* \
 && a2enmod mpm_prefork rewrite headers \
 && sed -i 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf \
 && mkdir -p /var/www/html/datos && chmod 777 /var/www/html/datos
COPY . /var/www/html/
RUN chmod +x /var/www/html/start.sh
ENV PORT=8080
EXPOSE 8080
CMD ["/bin/sh","/var/www/html/start.sh"]
