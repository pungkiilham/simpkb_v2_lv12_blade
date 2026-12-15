#!/bin/bash
# Post-migration smoke test
echo "=== HTTP checks ==="
curl -s -o /tmp/home.html -w "GET / -> HTTP %{http_code} (%{size_download} bytes, %{time_total}s)\n" http://127.0.0.1/
grep -o -m1 '<title>[^<]*</title>' /tmp/home.html || echo "(no <title> found)"
echo "=== nginx errors (last 5) ==="
tail -5 /var/log/nginx/simpkb.error.log 2>/dev/null || echo "(none)"
echo "=== laravel log (last 8 lines if any) ==="
tail -8 /var/www/simpkb/storage/logs/laravel.log 2>/dev/null | cut -c1-220 || echo "(no laravel log yet)"
echo "=== app DB connectivity (as www-data) ==="
su -s /bin/bash www-data -c 'cd /var/www/simpkb && php artisan db:show 2>&1 | head -10' || true
echo "=== data spot-checks ==="
mysql -N sim_pkb -e "SELECT CONCAT('users=', COUNT(*)) FROM users; SELECT CONCAT('kendaraans=', COUNT(*)) FROM kendaraans; SELECT CONCAT('pengujians=', COUNT(*)) FROM pengujians; SELECT CONCAT('fotomentah_with_photos=', COUNT(*)) FROM fotomentah WHERE fotodepanmentah IS NOT NULL;"
echo "=== disk/mem ==="
df -h / | tail -1
free -h | head -2
echo SMOKE_DONE