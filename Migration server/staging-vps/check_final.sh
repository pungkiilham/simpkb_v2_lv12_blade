#!/bin/bash
# Final: run UAT cleanup, remove helper scripts, verify DB restored to pre-UAT state
cd /var/www/simpkb
php uat_cleanup.php
rm -f uat_setup.php uat_cleanup.php
echo "=== counts after cleanup (expect pre-UAT values) ==="
mysql -N sim_pkb -e "SELECT 'kendaraans', COUNT(*) FROM kendaraans UNION ALL SELECT 'pendaftarans', COUNT(*) FROM pendaftarans UNION ALL SELECT 'pengujians', COUNT(*) FROM pengujians UNION ALL SELECT 'datapengujian', COUNT(*) FROM datapengujian UNION ALL SELECT 'fotomentah', COUNT(*) FROM fotomentah UNION ALL SELECT 'users', COUNT(*) FROM users UNION ALL SELECT 'queues', COUNT(*) FROM queues;"
echo "=== leftover UAT rows (expect 0/0/0) ==="
mysql -N sim_pkb -e "SELECT COUNT(*) FROM kendaraans WHERE nomor_mesin LIKE 'UAT-%' OR nomor_uji LIKE 'UAT-UJI%';"
mysql -N sim_pkb -e "SELECT COUNT(*) FROM users WHERE username='uat_test';"
mysql -N sim_pkb -e "SELECT COUNT(*) FROM fotomentah WHERE nouji LIKE 'UAT-UJI%';"
echo "=== photo dirs ==="
ls storage/app/public/pengujian_photos/ 2>/dev/null | head -5
curl -s -o /dev/null -w "app HTTP %{http_code}\n" http://127.0.0.1/
echo FINAL_CLEAN_DONE