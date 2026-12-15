#!/bin/bash
echo "=== hasil_* column types ==="
mysql -N sim_pkb -e "SELECT COLUMN_NAME, COLUMN_TYPE FROM information_schema.COLUMNS WHERE TABLE_SCHEMA='sim_pkb' AND TABLE_NAME='pengujians' AND COLUMN_NAME LIKE 'hasil%';"
echo "=== distinct hasil_pra_uji values (Sept prod data) ==="
mysql -N sim_pkb -e "SELECT hasil_pra_uji, COUNT(*) FROM pengujians GROUP BY hasil_pra_uji;"
echo "=== distinct hasil_uji_emisi ==="
mysql -N sim_pkb -e "SELECT hasil_uji_emisi, COUNT(*) FROM pengujians GROUP BY hasil_uji_emisi;"
echo "=== distinct hasil_uji_rem ==="
mysql -N sim_pkb -e "SELECT hasil_uji_rem, COUNT(*) FROM pengujians GROUP BY hasil_uji_rem;"
echo "=== distinct hasil_pengujian ==="
mysql -N sim_pkb -e "SELECT hasil_pengujian, COUNT(*) FROM pengujians GROUP BY hasil_pengujian;"
echo PROBE_DONE