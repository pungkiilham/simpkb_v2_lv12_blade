#!/bin/bash
# Fixup batch: pengujians JSON fix + June SQL imports + manual fixes
set -u
cd /root/migration

echo "=== [1] re-convert pengujians (JSON empty-string -> NULL) ==="
rm -rf /tmp/one sql_fix && mkdir -p /tmp/one sql_fix
cp csv_src/pengujians_202609111017_simpkbbatuv2.csv /tmp/one/
python3 csv2sql.py /tmp/one sql_fix
echo "=== [2] re-import pengujians ==="
if mysql sim_pkb < sql_fix/pengujians.sql; then echo "PENGUJIANS_IMPORT_OK"; else echo "PENGUJIANS_STILL_FAILING"; fi
mysql -N sim_pkb -e "SELECT COUNT(*) AS pengujians_rows FROM pengujians;"

echo "=== [3] import June penguji (signatures intact) ==="
if mysql sim_pkb < penguji_june2026.sql; then echo "PENGUJI_JUNE_OK"; else echo "PENGUJI_JUNE_FAILED"; fi
mysql -N sim_pkb -e "SELECT COUNT(*) AS penguji_rows FROM penguji;"

echo "=== [4] datapengujian: reset to June SQL (Sept CSV was 99.75% unparseable) ==="
mysql sim_pkb -e "TRUNCATE TABLE datapengujian;"
if mysql sim_pkb < datapengujian_june2026.sql; then echo "DP_JUNE_OK"; else echo "DP_JUNE_FAILED"; fi
mysql -N sim_pkb -e "SELECT COUNT(*) AS datapengujian_rows FROM datapengujian;"

echo "=== [5] import June fotomentah (raw photos up to 2 Jun 2026) ==="
if mysql sim_pkb < fotomentah_june2026.sql; then echo "FOTOMENTAH_JUNE_OK"; else echo "FOTOMENTAH_JUNE_FAILED"; fi
mysql -N sim_pkb -e "SELECT COUNT(*) AS fotomentah_rows FROM fotomentah;"

echo "=== [6] manual fixes (kepaladinas row) ==="
if mysql sim_pkb < manual_fixes.sql; then echo "MANUAL_FIXES_OK"; else echo "MANUAL_FIXES_FAILED"; fi
mysql sim_pkb -e "SELECT idx, nama, kodewilayah, flag_aktif FROM kepaladinas;"

echo "=== [7] final key row counts ==="
mysql sim_pkb -e "SELECT 'pengujians' AS tbl, COUNT(*) AS rows_n FROM pengujians UNION ALL SELECT 'kendaraans', COUNT(*) FROM kendaraans UNION ALL SELECT 'pendaftarans', COUNT(*) FROM pendaftarans UNION ALL SELECT 'datapengujian', COUNT(*) FROM datapengujian UNION ALL SELECT 'datapengujian_v1', COUNT(*) FROM datapengujian_v1 UNION ALL SELECT 'penguji', COUNT(*) FROM penguji UNION ALL SELECT 'fotomentah', COUNT(*) FROM fotomentah UNION ALL SELECT 'kepaladinas', COUNT(*) FROM kepaladinas UNION ALL SELECT 'users', COUNT(*) FROM users;"
echo "FIXUP_BATCH_DONE"