#!/bin/bash
echo "=== kept proof data ==="
mysql -N sim_pkb -e "SELECT CONCAT('UAT-E2E kendaraan=', (SELECT COUNT(*) FROM kendaraans WHERE nomor_mesin LIKE 'UAT-E2E-MES-%'), ' | pendaftaran=', (SELECT COUNT(*) FROM pendaftarans p JOIN kendaraans k ON k.id=p.kendaraan_id WHERE k.nomor_mesin LIKE 'UAT-E2E-MES-%'), ' | pengujian LULUS=', (SELECT COUNT(*) FROM pengujians pg JOIN pendaftarans p ON p.id=pg.pendaftaran_id JOIN kendaraans k ON k.id=p.kendaraan_id WHERE k.nomor_mesin LIKE 'UAT-E2E-MES-%' AND pg.hasil_pengujian=2), ' | dp_idx rows=', (SELECT COUNT(*) FROM datapengujian WHERE nouji LIKE 'UAT-E2E-UJI%'), ' | REKOM kendaraan=', (SELECT COUNT(*) FROM kendaraans WHERE nomor_mesin='UAT-REKOM-MES-001'), ' | users=', (SELECT COUNT(*) FROM users), ' | total kendaraans=', (SELECT COUNT(*) FROM kendaraans), ' | total pendaftarans=', (SELECT COUNT(*) FROM pendaftarans), ' | total pengujians=', (SELECT COUNT(*) FROM pengujians), ' | total fotomentah=', (SELECT COUNT(*) FROM fotomentah));"
echo "=== photo dirs on disk ==="
ls /var/www/simpkb/storage/app/public/pengujian_photos/ | wc -l
echo "=== dp idx range of proof run ==="
mysql -N sim_pkb -e "SELECT CONCAT(MIN(idx),'-',MAX(idx)) FROM datapengujian WHERE nouji LIKE 'UAT-E2E-UJI%' OR nouji LIKE 'UAT-REKOM%';"
echo PROOF_SUMMARY_DONE
