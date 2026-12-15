#!/bin/bash
# Remove artifacts of the FAILED e2e run only (kendaraan-only rows, no pendaftaran existed)
mysql sim_pkb -e "
SET @ids = (SELECT GROUP_CONCAT(id) FROM kendaraans WHERE nomor_mesin LIKE 'UAT-E2E-MES-%' OR nomor_mesin='UAT-E2E-MES-099');
" 2>/dev/null
for T in spesifikasi_kendaraans kemampuan_kendaraans uraian_sumbu_kendaraans sertifikasi_kendaraans; do
  mysql sim_pkb -e "DELETE FROM $T WHERE kendaraan_id IN (SELECT id FROM kendaraans WHERE nomor_mesin LIKE 'UAT-E2E-MES-%');"
done
mysql sim_pkb -e "DELETE FROM pendaftarans WHERE kendaraan_id IN (SELECT id FROM kendaraans WHERE nomor_mesin LIKE 'UAT-E2E-MES-%');"
mysql sim_pkb -e "DELETE FROM pengujians WHERE kendaraan_id IN (SELECT id FROM kendaraans WHERE nomor_mesin LIKE 'UAT-E2E-MES-%');"
mysql sim_pkb -e "DELETE FROM queues WHERE pendaftaran_id IN (SELECT id FROM pendaftarans WHERE kendaraan_id IN (SELECT id FROM kendaraans WHERE nomor_mesin LIKE 'UAT-E2E-MES-%'));"
mysql sim_pkb -e "DELETE FROM kendaraans WHERE nomor_mesin LIKE 'UAT-E2E-MES-%';"
echo "leftover kendaraan: $(mysql -N sim_pkb -e "SELECT COUNT(*) FROM kendaraans WHERE nomor_mesin LIKE 'UAT-E2E-MES-%';")"
echo "counts: $(mysql -N sim_pkb -e "SELECT CONCAT((SELECT COUNT(*) FROM kendaraans),'/',(SELECT COUNT(*) FROM pendaftarans),'/',(SELECT COUNT(*) FROM pengujians),'/',(SELECT COUNT(*) FROM users));")"
echo RESET_DONE
