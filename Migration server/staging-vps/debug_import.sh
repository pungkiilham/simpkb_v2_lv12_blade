#!/bin/bash
# Debug pengujians import failure + conversion stats
echo "=== import_errors.log tail ==="
tail -6 /root/migration/import_errors.log 2>/dev/null || echo "(no error log)"
echo "=== conversion summary lines (import.log) ==="
grep -E 'datapengujian|datarfid|penguji|direktur|kepaladinas|pengujians' /root/migration/import.log | grep -vE '^importing|expected' | head -12
echo "=== sql_out pengujians ==="
ls -la /root/migration/sql_out/pengujians.sql 2>/dev/null
grep -c 'INSERT INTO' /root/migration/sql_out/pengujians.sql 2>/dev/null
echo "=== bad-file sizes ==="
ls -la /root/migration/sql_out/*.bad.txt 2>/dev/null | head -12
echo "=== manual re-import pengujians (show error) ==="
mysql sim_pkb < /root/migration/sql_out/pengujians.sql
echo "REIMPORT_EXIT=$?"
mysql -N sim_pkb -e "SELECT COUNT(*) FROM pengujians;"
echo "=== manifest rows for problem tables ==="
grep -E '^(datapengujian|datapengujian_v1|datarfid|penguji|direktur|kepaladinas|pengujians)\b' /root/migration/sql_out/_manifest.txt
echo "DEBUG_DONE"