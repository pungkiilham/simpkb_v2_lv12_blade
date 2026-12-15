#!/bin/bash
# Finish deployment: steps 7-9 (permissions, nginx, worker/cron) + smoke test
set -eo pipefail
APP=/var/www/simpkb

echo "=== [7/9] Permissions + caches ==="
chown -R www-data:www-data "$APP"
chmod -R u+rwX "$APP/storage" "$APP/bootstrap/cache"
find "$APP/storage" -type d -exec chmod g+s {} \; 2>/dev/null || true
cd "$APP"
php artisan config:cache 2>&1 | tail -1
php artisan route:cache 2>&1 | tail -1
php artisan view:cache 2>&1 | tail -1

echo "=== [8/9] Nginx site ==="
PHPV=$(php -r 'echo PHP_VERSION;' | cut -d. -f1,2)
echo "PHP: $PHPV"
cat > /etc/nginx/sites-available/simpkb <<NGINX
server {
    listen 80 default_server;
    listen [::]:80 default_server;
    server_name _;
    root $APP/public;
    index index.php index.html;
    client_max_body_size 64m;
    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";
    location / {
        try_files \$uri \$uri/ /index.php?\$query_string;
    }
    location ~ \.php\$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php$PHPV-fpm.sock;
        fastcgi_param SCRIPT_FILENAME \$realpath_root\$fastcgi_script_name;
        include fastcgi_params;
    }
    location ~ /\.(?!well-known).* {
        deny all;
    }
    access_log /var/log/nginx/simpkb.access.log;
    error_log /var/log/nginx/simpkb.error.log;
}
NGINX
ln -sf /etc/nginx/sites-available/simpkb /etc/nginx/sites-enabled/simpkb
rm -f /etc/nginx/sites-enabled/default
systemctl enable --now "php${PHPV}-fpm" 2>/dev/null || true
nginx -t && systemctl reload nginx

echo "=== [9/9] Backup cron ONLY - queue worker & scheduler ON HOLD until go-live approval ==="
echo "    (wa_vehicle_reminders + prod whatsapp_settings would let the every-minute"
echo "     WA reminder job message real owners with stale Sept dates. Start manually"
echo "     after UAT: supervisorctl start simpkb-worker:* && re-enable cron schedule:run)"
systemctl is-active --quiet supervisor || apt-get install -y supervisor >/dev/null
cat > /etc/supervisor/conf.d/simpkb-worker.conf <<SUP
[program:simpkb-worker]
process_name=%(program_name)s_%(process_num)02d
command=php $APP/artisan queue:work --sleep=3 --tries=3 --timeout=90
autostart=false
autorestart=true
user=www-data
numprocs=1
redirect_stderr=true
stdout_logfile=/var/log/simpkb-worker.log
SUP
systemctl enable --now supervisor
supervisorctl reread && supervisorctl update || true
supervisorctl stop simpkb-worker:* 2>/dev/null || true
# scheduler cron installed but commented out until go-live
( crontab -l 2>/dev/null | grep -v 'artisan schedule:run'; echo "# ON HOLD until go-live: * * * * * cd $APP && php artisan schedule:run >> /dev/null 2>&1" ) | crontab -

echo "=== BACKUP CRON (safe - dump only) ==="
( crontab -l 2>/dev/null | grep -v 'setup_backup.sh'; echo "30 2 * * * bash /root/migration/setup_backup.sh" ) | crontab -
crontab -l | grep -E 'schedule:run|setup_backup'

echo "=== SMOKE TEST ==="
sleep 2
curl -s -o /dev/null -w "HTTP %{http_code} from http://127.0.0.1/\n" http://127.0.0.1/ || true
supervisorctl status || true
echo "FINISH_DEPLOY_DONE"