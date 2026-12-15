#!/bin/bash
cd /root/migration
echo "=== FINAL ROW COUNTS ==="
mysql sim_pkb -e "SELECT 'kendaraans' AS tbl, COUNT(*) AS rows_n FROM kendaraans UNION ALL SELECT 'pendaftarans', COUNT(*) FROM pendaftarans UNION ALL SELECT 'pengujians', COUNT(*) FROM pengujians UNION ALL SELECT 'datapengujian', COUNT(*) FROM datapengujian UNION ALL SELECT 'datapengujian_v1', COUNT(*) FROM datapengujian_v1 UNION ALL SELECT 'sertifikasi_kendaraans', COUNT(*) FROM sertifikasi_kendaraans UNION ALL SELECT 'spesifikasi_kendaraans', COUNT(*) FROM spesifikasi_kendaraans UNION ALL SELECT 'uraian_sumbu_kendaraans', COUNT(*) FROM uraian_sumbu_kendaraans UNION ALL SELECT 'kemampuan_kendaraans', COUNT(*) FROM kemampuan_kendaraans UNION ALL SELECT 'fotomentah', COUNT(*) FROM fotomentah UNION ALL SELECT 'penguji', COUNT(*) FROM penguji UNION ALL SELECT 'kepaladinas', COUNT(*) FROM kepaladinas UNION ALL SELECT 'users', COUNT(*) FROM users UNION ALL SELECT 'roles', COUNT(*) FROM roles UNION ALL SELECT 'menus', COUNT(*) FROM menus UNION ALL SELECT 'activity_logs', COUNT(*) FROM activity_logs UNION ALL SELECT 'whatsapp_settings', COUNT(*) FROM whatsapp_settings UNION ALL SELECT 'vendor_settings', COUNT(*) FROM vendor_settings;"
echo "=== TEST BACKUP RUN ==="
bash /root/migration/setup_backup.sh && tail -2 /var/log/simpkb-backup.log
ls -la /var/backups/simpkb/ | tail -3
echo "=== CACHE FILES ==="
ls -la /var/www/simpkb/bootstrap/cache/ | head -8
echo "=== HTTP ==="
curl -s -o /dev/null -w "HTTP %{http_code}\n" http://127.0.0.1/
echo FINAL_CHECK_DONE