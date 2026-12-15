#!/bin/bash
# Proper web verification + real cleanup (uat_cleanup.php re-uploaded this time)
set -u
PGID=f9903602-2010-4188-8e27-605dedd81408
echo "=== web accessibility of stored photos ==="
mysql -N sim_pkb -e "SELECT foto_depan FROM pengujians WHERE id='$PGID';" > /tmp/f1.txt
mysql -N sim_pkb -e "SELECT foto_belakang FROM pengujians WHERE id='$PGID';" > /tmp/f2.txt
mysql -N sim_pkb -e "SELECT foto_kiri FROM pengujians WHERE id='$PGID';" > /tmp/f3.txt
mysql -N sim_pkb -e "SELECT foto_kanan FROM pengujians WHERE id='$PGID';" > /tmp/f4.txt
for i in 1 2 3 4; do
  F=$(cat /tmp/f$i.txt)
  curl -s -o /dev/null -w "  $F -> %{http_code} %{size_download}b %{content_type}\n" "http://127.0.0.1/$F"
done
echo "=== run cleanup ==="
cd /var/www/simpkb
php uat_cleanup.php
rm -f uat_setup.php uat_foto_setup.php uat_cleanup.php
echo "=== counts (expect 7311/9727/9788/969/725/23) ==="
mysql -N sim_pkb -e "SELECT 'kendaraans', COUNT(*) FROM kendaraans UNION ALL SELECT 'pendaftarans', COUNT(*) FROM pendaftarans UNION ALL SELECT 'pengujians', COUNT(*) FROM pengujians UNION ALL SELECT 'datapengujian', COUNT(*) FROM datapengujian UNION ALL SELECT 'fotomentah', COUNT(*) FROM fotomentah UNION ALL SELECT 'users', COUNT(*) FROM users;"
echo "=== leftovers (expect 0 0 0) ==="
mysql -N sim_pkb -e "SELECT COUNT(*) FROM kendaraans WHERE nomor_mesin LIKE 'UAT-%' OR nomor_uji LIKE 'UAT-UJI%';"
mysql -N sim_pkb -e "SELECT COUNT(*) FROM users WHERE username='uat_test';"
mysql -N sim_pkb -e "SELECT COUNT(*) FROM pengujians WHERE id='$PGID';"
echo "photo dirs left: $(ls /var/www/simpkb/storage/app/public/pengujian_photos/ 2>/dev/null | wc -l)"
ls /var/www/simpkb/*.php 2>/dev/null | head -3
curl -s -o /dev/null -w "app HTTP %{http_code}\n" http://127.0.0.1/
echo CLEAN2_DONE
