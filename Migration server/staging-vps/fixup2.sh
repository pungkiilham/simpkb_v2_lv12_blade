#!/bin/bash
# Fixup 2: rebuild truncated June SQLs, truncate partial tables, re-import
set -u
cd /root/migration
echo "=== [1] rebuild June SQL files (complete rows only) ==="
python3 rebuild_june.py
echo "=== [2] truncate partially-imported tables ==="
mysql sim_pkb -e "TRUNCATE TABLE fotomentah; TRUNCATE TABLE datapengujian; TRUNCATE TABLE penguji;"
echo "=== [3] import fixed fotomentah ==="
if mysql sim_pkb < fotomentah_june_fixed.sql; then echo "FOTOMENTAH_OK"; else echo "FOTOMENTAH_FAILED"; fi
echo "=== [4] import fixed datapengujian ==="
if mysql sim_pkb < datapengujian_june_fixed.sql; then echo "DATAPENGUJIAN_OK"; else echo "DATAPENGUJIAN_FAILED"; fi
echo "=== [5] import fixed penguji ==="
if mysql sim_pkb < penguji_june_fixed.sql; then echo "PENGUJI_OK"; else echo "PENGUJI_FAILED"; fi
echo "=== [6] counts ==="
mysql sim_pkb -e "SELECT 'fotomentah' AS tbl, COUNT(*) AS n FROM fotomentah UNION ALL SELECT 'fotomentah_with_blob', COUNT(*) FROM fotomentah WHERE fotodepanmentah IS NOT NULL UNION ALL SELECT 'datapengujian', COUNT(*) FROM datapengujian UNION ALL SELECT 'penguji', COUNT(*) FROM penguji;"
echo "FIXUP2_DONE"