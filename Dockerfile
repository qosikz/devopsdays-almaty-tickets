FROM docker-registry.egs.kz/docker-images/php-fpm:alpine3.16-8.0

ARG ENVIRONMENT=main

RUN apk --no-cache add nginx supervisor \
    && mkdir -p /etc/nginx/sites-available /autostart/ /var/cache/nginx \
    && chmod 777 /var/cache/nginx

# Configure nginx
COPY ./configurations/nginx/nginx.conf /etc/nginx/nginx.conf
COPY ./configurations/nginx/vhost.conf /sites/vhost.conf

# Configure supervisord
COPY ./configurations/supervisor/supervisord.conf /etc/supervisor/conf.d/
COPY ./configurations/supervisor/init.d/* /autostart/

COPY ./platform /var/www 

RUN chown -R www-data:www-data /var/www \
    && cp /var/www/.env.$ENVIRONMENT /var/www/.env \
    && chmod +x /var/www/docker-entrypoint.sh

WORKDIR /var/www
RUN php artisan storage:link

#CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/conf.d/supervisord.conf"]
CMD ["/var/www/docker-entrypoint.sh"]

CMD ["sh","/var/www/docker-entrypoint.sh"]
