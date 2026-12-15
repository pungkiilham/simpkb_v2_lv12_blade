#!/bin/bash
echo "=== jenis_pengujians with group ==="
mysql -N sim_pkb -e "SELECT id, name, IFNULL(\`group\`,'-') FROM jenis_pengujians ORDER BY id;"
echo "=== DataArea sample (area_id, area_code, name) ==="
mysql -N sim_pkb -e "SELECT area_id, area_code, IFNULL(area,'?') FROM DataArea LIMIT 8;" 2>/dev/null || mysql -N sim_pkb -e "DESCRIBE DataArea;" | head -8
echo "=== pendaftarans date columns ==="
mysql -N sim_pkb -e "SHOW COLUMNS FROM pendaftarans LIKE '%tanggal%';"
echo "=== pengujians kemenhub col ==="
mysql -N sim_pkb -e "SHOW COLUMNS FROM pengujians LIKE 'kemenhub%';"
echo REKOM_DB_DONE
