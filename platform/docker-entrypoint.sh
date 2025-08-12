#!/bin/bash

php artisan storage:link

/usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf
