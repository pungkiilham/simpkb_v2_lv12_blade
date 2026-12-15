#!/bin/bash
# Server-side setup for foto upload testing: PHP limits + fixtures + curl regression tests
set -u
echo "=== [1] PHP upload limits (fix: was 2M/8M defaults) ==="
cat > /etc/php/8.5/fpm/conf.d/99-simpkb-uploads.ini <<'INI'
upload_max_filesize = 64M
post_max_size = 68M
memory_limit = 256M
max_file_uploads = 40
INI
cp /etc/php/8.5/fpm/conf.d/99-simpkb-uploads.ini /etc/php/8.5/cli/conf.d/99-simpkb-uploads.ini
echo "=== [2] deploy fixed app files + clear caches + restart ==="
cd /var/www/simpkb
php artisan view:clear >/dev/null 2>&1
php artisan config:clear >/dev/null 2>&1
systemctl restart php8.5-fpm
sleep 2
php -r 'echo "cli ini check: upload=", ini_get("upload_max_filesize"), " post=", ini_get("post_max_size"), "\n";'
echo "=== [3] recreate uat user + fixture ==="
php uat_setup.php 2>&1 | tail -1
php uat_foto_setup.php
source /tmp/foto_env.sh
echo "=== [4] curl regression T1: single 2.5MB file (old limit 2M would DROP it) ==="
JAR=/tmp/fototest.txt; rm -f $JAR
BASE=http://127.0.0.1
get_token() { grep -oE 'name="_token"[^>]*value="[^"]+"' | head -1 | grep -oE 'value="[^"]+"' | cut -d'"' -f2; }
PAGE=$(curl -s -c $JAR "$BASE/login"); T=$(echo "$PAGE" | get_token)
curl -s -b $JAR -c $JAR -o /dev/null -X POST "$BASE/login" --data-urlencode "_token=$T" --data-urlencode "username=uat_test" --data-urlencode "password=Uat#Migrasi2026!"
T=$(curl -s -b $JAR -c $JAR "$BASE/dashboard" | get_token)
R1=$(curl -s -b $JAR -X POST "$BASE/pengujian/$PGID/foto" -F "_token=$T" -F "foto_depan=@/root/migration/foto_besar.jpg;type=image/jpeg" -w "|HTTP %{http_code}" | head -c 250)
echo "T1 single 2.5MB: $R1"
echo "=== [5] curl regression T4: 4x 2.5MB = 10MB total (old post_max 8M would DROP all) ==="
R4=$(curl -s -b $JAR -X POST "$BASE/pengujian/$PGID/foto" -F "_token=$T" -F "foto_depan=@/root/migration/foto_besar.jpg;type=image/jpeg" -F "foto_belakang=@/root/migration/foto_besar.jpg;type=image/jpeg" -F "foto_kiri=@/root/migration/foto_besar.jpg;type=image/jpeg" -F "foto_kanan=@/root/migration/foto_besar.jpg;type=image/jpeg" -w "|HTTP %{http_code}" | head -c 250)
echo "T4 4x2.5MB: $R4"
echo "=== [6] DB + disk verification ==="
mysql -N sim_pkb -e "SELECT CONCAT('foto_depan=', IFNULL(foto_depan,'NULL')) FROM pengujians WHERE id='$PGID';"
mysql -N sim_pkb -e "SELECT COUNT(*) FROM pengujians WHERE id='$PGID' AND foto_depan IS NOT NULL AND foto_belakang IS NOT NULL;"
ls -la /var/www/simpkb/storage/app/public/pengujian_photos/$PGID/ 2>/dev/null | head -8
echo "=== [7] web-accessibility of stored file ==="
URL=$(mysql -N sim_pkb -e "SELECT foto_depan FROM pengujians WHERE id='$PGID';")
curl -s -o /dev/null -w "GET /$URL -> HTTP %{http_code}, %{size_download} bytes\n" "http://127.0.0.1/$URL"
echo SETUP_FOTO_DONE