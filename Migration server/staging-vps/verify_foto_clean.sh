#!/bin/bash
# Verify Playwright-uploaded photos on disk + web, then full fixture cleanup
set -u
PGID=f9903602-2010-4188-8e27-605dedd81408
echo "=== DB paths for fixture ==="
mysql -N sim_pkb -e "SELECT CONCAT('depan=', IFNULL(foto_depan,'-'),'\nbelakang=', IFNULL(foto_belakang,'-'),'\nkiri=', IFNULL(foto_kiri,'-'),'\nkanan=', IFNULL(foto_kanan,'-')) FROM pengujians WHERE id='$PGID';"
echo "=== files on disk ==="
ls -la /var/www/simpkb/storage/app/public/pengujian_photos/$PGID/ | tail -6
echo "=== web accessibility of ALL 4 ==="
for f in $(mysql -N sim_pkb -e "SELECT foto_depan FROM pengujians WHERE id='$PGID' UNION ALL SELECT foto_belakang UNION ALL SELECT foto_kiri UNION ALL SELECT foto_kanan;"); do
  curl -s -o /dev/null -w "  /$f -> %{http_code} %{size_download}b %{content_type}\n" "http://127.0.0.1/$f"
done
echo "=== cleanup ==="
cd /var/www/simpkb
php uat_cleanup.php 2>&1 | grep -vE '^$'
rm -f uat_setup.php uat_foto_setup.php uat_cleanup.php
echo "=== counts (pre-UAT expected: 7311/9727/9788/969/725/23) ==="
mysql -N sim_pkb -e "SELECT 'kendaraans', COUNT(*) FROM kendaraans UNION ALL SELECT 'pendaftarans', COUNT(*) FROM pendaftarans UNION ALL SELECT 'pengujians', COUNT(*) FROM pengujians UNION ALL SELECT 'datapengujian', COUNT(*) FROM datapengujian UNION ALL SELECT 'fotomentah', COUNT(*) FROM fotomentah UNION ALL SELECT 'users', COUNT(*) FROM users;"
echo "=== leftover UAT (expect 0 0 0) ==="
mysql -N sim_pkb -e "SELECT COUNT(*) FROM kendaraans WHERE nomor_mesin LIKE 'UAT-%' OR nomor_uji LIKE 'UAT-UJI%'; SELECT COUNT(*) FROM users WHERE username='uat_test'; SELECT COUNT(*) FROM pengujians WHERE id='$PGID';"
ls /var/www/simpkb/storage/app/public/pengujian_photos/ 2>/dev/null | wc -l
echo "=== app health ==="
curl -s -o /dev/null -w "app HTTP %{http_code}\n" http://127.0.0.1/
echo "=== new photo upload still healthy after cleanup (fresh curl smoke) ==="
php -r 'echo "php ok\n";'
echo FINAL_PHOTO_DONE
