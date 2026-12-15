#!/bin/bash
# SIM PKB - deploy app to new VPS (Ubuntu 26.04)
# Assumes: phase2 done (nginx, mysql, php-fpm, composer, node installed)
#          /root/migration/sim-pkbv2-code.zip uploaded
set -eo pipefail
export DEBIAN_FRONTEND=noninteractive
APP=/var/www/simpkb
MIG=/root/migration

echo "=== [1/9] Extract code ==="
rm -rf /tmp/simpkb-src && mkdir -p /tmp/simpkb-src
tar -xzf "$MIG/sim-pkbv2-code.tar.gz" -C /tmp/simpkb-src
SRC=/tmp/simpkb-src/sim-pkbv2-master
if [ ! -d "$SRC" ]; then
  echo "ERROR: sim-pkbv2-master not found after extract:"
  ls -la /tmp/simpkb-src
  exit 1
fi
mkdir -p "$APP"
cp -a "$SRC"/. "$APP"/
ls "$APP" | head -5

echo "=== [2/9] Composer install (no-dev) ==="
cd "$APP"
if composer install --no-dev --optimize-autoloader --no-interaction 2>&1 | tail -3; then
  :
fi
if [ ! -f vendor/autoload.php ]; then
  echo "PHP version conflict - retrying with --ignore-platform-req=php (runtime is newer than some locked deps declare)"
  composer install --no-dev --optimize-autoloader --no-interaction --ignore-platform-req=php 2>&1 | tail -3
fi
[ -f vendor/autoload.php ] || { echo "COMPOSER_FAILED"; exit 4; }

echo "=== [3/9] Build frontend assets ==="
npm ci --no-audit --no-fund 2>&1 | tail -2
npm run build 2>&1 | tail -3

echo "=== [4/9] MySQL database + user ==="
DBPASS=$(openssl rand -hex 16)
mysql <<SQL
CREATE DATABASE IF NOT EXISTS sim_pkb CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS 'simpkb'@'localhost' IDENTIFIED BY '$DBPASS';
ALTER USER 'simpkb'@'localhost' IDENTIFIED BY '$DBPASS';
GRANT ALL PRIVILEGES ON sim_pkb.* TO 'simpkb'@'localhost';
FLUSH PRIVILEGES;
SQL
echo "DB_PASSWORD=$DBPASS" > "$MIG/db_credentials.txt"
chmod 600 "$MIG/db_credentials.txt"
echo "credentials saved to $MIG/db_credentials.txt"

echo "=== [5/9] .env ==="
if [ ! -f "$APP/.env" ]; then
  cp "$MIG/env-production.template" "$APP/.env"
  sed -i "s/\[GENERATE strong password\]/$DBPASS/" "$APP/.env"
  sed -i "s/\[GENERATE via: php artisan key:generate\]//" "$APP/.env"
fi
php artisan key:generate --force 2>&1 | tail -1

echo "=== [6/9] Migrations + storage link ==="
php artisan migrate --force 2>&1 | tail -5
php artisan storage:link 2>&1 | tail -1

echo "=== [7/9] Permissions + caches ==="
chown -R www-data:www-data "$APP"
chmod -R u+rwX "$APP/storage" "$APP/bootstrap/cache"
find "$APP/storage" -type d -exec chmod g+s {} \; 2>/dev/null || true
php artisan config:cache 2>&1 | tail -1
php artisan route:cache 2>&1 | tail -1
php artisan view:cache 2>&1 | tail -1

echo "=== [8/9] Nginx site ==="
PHPV=$(php -r 'echo PHP_VERSION;' | cut -d. -f1,2)
echo "detected PHP $PHPV"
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
    location ~ \.php$ {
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
systemctl enable --now php${PHPV}-fpm 2>/dev/null || systemctl enable --now "php${PHPV}-fpm" 2>/dev/null || true
nginx -t && systemctl reload nginx

echo "=== [9/9] Queue worker (supervisor) + scheduler (cron) ==="
systemctl is-active --quiet supervisor || apt-get install -y supervisor >/dev/null
cat > /etc/supervisor/conf.d/simpkb-worker.conf <<SUP
[program:simpkb-worker]
process_name=%(program_name)s_%(process_num)02d
command=php $APP/artisan queue:work --sleep=3 --tries=3 --timeout=90
autostart=true
autorestart=true
user=www-data
numprocs=1
redirect_stderr=true
stdout_logfile=/var/log/simpkb-worker.log
SUP
systemctl enable --now supervisor
supervisorctl reread && supervisorctl update
( crontab -l 2>/dev/null | grep -v 'artisan schedule:run' ; echo '* * * * * cd '"$APP"' && php artisan schedule:run >> /dev/null 2>&1' ) | crontab -
echo "CRON_SET: $(crontab -l | grep schedule)"

echo "=== SMOKE TEST ==="
sleep 2
curl -s -o /dev/null -w "HTTP %{http_code} from http://127.0.0.1/\n" http://127.0.0.1/ || true
supervisorctl status || true
echo "DEPLOY_DONE"