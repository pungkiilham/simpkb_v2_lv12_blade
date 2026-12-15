#!/bin/bash
echo "=== symlink state ==="
ls -la /var/www/simpkb/public/ | grep -i storage || echo "no storage entry in public/"
readlink /var/www/simpkb/public/storage 2>/dev/null || echo "NOT A SYMLINK / MISSING"
echo "=== recreate ==="
cd /var/www/simpkb
php artisan storage:link
readlink /var/www/simpkb/public/storage
ls /var/www/simpkb/public/storage/pengujian_photos/ 2>/dev/null | head -2
echo "=== web test ==="
URL=$(mysql -N sim_pkb -e "SELECT foto_depan FROM pengujians WHERE id='f9903602-2010-4188-8e27-605dedd81408';")
echo "URL=$URL"
curl -s -o /dev/null -w "GET /$URL -> %{http_code} %{size_download}b %{content_type}\n" "http://127.0.0.1/$URL"
echo "=== nginx error tail ==="
tail -3 /var/log/nginx/simpkb.error.log 2>/dev/null
echo SYMLINK_FIX_DONE