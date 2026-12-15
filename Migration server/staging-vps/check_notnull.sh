#!/bin/bash
# List NOT NULL columns without defaults (insert blockers) for flow tables
for t in kendaraans pendaftarans queues pengujians antrians; do
  echo "=== $t ==="
  mysql -N sim_pkb -e "SELECT COLUMN_NAME, COLUMN_TYPE FROM information_schema.COLUMNS WHERE TABLE_SCHEMA='sim_pkb' AND TABLE_NAME='$t' AND IS_NULLABLE='NO' AND COLUMN_DEFAULT IS NULL AND EXTRA NOT LIKE '%auto_increment%';"
done
echo "=== existing null-ish data check (prod behavior probe) ==="
mysql -N sim_pkb -e "SELECT CONCAT('kendaraan nomor_uji empty/null: ', SUM(nomor_uji IS NULL OR nomor_uji=''), ' of ', COUNT(*)) FROM kendaraans;"
echo NOTNULL_CHECK_DONE