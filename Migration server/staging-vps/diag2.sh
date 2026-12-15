#!/bin/bash
echo "=== latest ERROR lines ==="
grep production.ERROR /var/www/simpkb/storage/logs/laravel.log | tail -6 | cut -c1-420
echo "=== UAT kendaraan ==="
mysql -N sim_pkb -e "SELECT id, nomor_kendaraan, nomor_mesin, IFNULL(nomor_uji,'-') FROM kendaraans WHERE nomor_mesin LIKE 'UAT-%' OR nomor_uji LIKE 'UAT-UJI%' ORDER BY nomor_mesin;"
echo "=== UAT pendaftarans ==="
mysql -N sim_pkb -e "SELECT p.id, p.jenis_pengujian_id, p.status_pendaftaran, k.nomor_mesin FROM pendaftarans p JOIN kendaraans k ON k.id=p.kendaraan_id WHERE k.nomor_mesin LIKE 'UAT-%' ORDER BY p.jenis_pengujian_id;"
echo "=== pengujians per kendaraan ==="
mysql -N sim_pkb -e "SELECT k.nomor_mesin, COUNT(pg.id) AS pg_count FROM kendaraans k JOIN pendaftarans p ON p.kendaraan_id=k.id LEFT JOIN pengujians pg ON pg.pendaftaran_id=p.id WHERE k.nomor_mesin LIKE 'UAT-%' GROUP BY k.nomor_mesin ORDER BY k.nomor_mesin;"
echo "=== FotoMentah errors ==="
grep FotoMentah /var/www/simpkb/storage/logs/laravel.log | grep -iE 'error|gagal|exception|not found' | tail -3 | cut -c1-320
echo DIAG2_DONE