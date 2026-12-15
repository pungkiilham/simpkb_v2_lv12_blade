#!/bin/bash
# SIM PKB - convert September 2026 CSV backup and import into MySQL
# Assumes: /root/migration/september_csv_20260911.tar.gz + csv2sql.py uploaded,
#          database sim_pkb created + schema migrated (deploy_simpkb.sh ran)
set -e
MIG=/root/migration
cd "$MIG"

echo "=== [0/4] schema patch: pengujians.kemenhub_api_log (missing prod column, all-empty) ==="
if ! mysql sim_pkb -N -e "SHOW COLUMNS FROM pengujians LIKE 'kemenhub_api_log';" | grep -q .; then
  mysql sim_pkb -e "ALTER TABLE pengujians ADD COLUMN kemenhub_api_log text NULL;"
  echo "ADDED kemenhub_api_log"
else
  echo "kemenhub_api_log already exists"
fi

echo "=== [1/4] Extract CSVs ==="
rm -rf csv_src && mkdir -p csv_src
tar -xzf september_csv_20260911.tar.gz -C csv_src
ls csv_src/*.csv | wc -l

echo "=== [2/4] Convert CSV -> SQL ==="
rm -rf sql_out && mkdir -p sql_out
python3 csv2sql.py csv_src sql_out 2>&1 | tail -70

echo "=== [3/4] Import into sim_pkb ==="
for f in sql_out/*.sql; do
  t=$(basename "$f" .sql)
  printf 'importing %-32s ' "$t"
  if mysql sim_pkb < "$f" 2>import_errors.log; then
    echo "OK"
  else
    echo "ERROR (see import_errors.log)"
    tail -2 import_errors.log
  fi
done

echo "=== [4/4] Verify row counts vs manifest ==="
MISSING=0
while IFS=$'\t' read -r t status rows; do
  [ "$status" = "OK" ] || continue
  actual=$(mysql -N sim_pkb -e "SELECT COUNT(*) FROM \`$t\`" 2>/dev/null || echo "TABLE-MISSING")
  if [ "$actual" = "$rows" ]; then
    printf '  %-32s %8s OK\n' "$t" "$rows"
  else
    printf '  %-32s expected=%s actual=%s  <<< MISMATCH\n' "$t" "$rows" "$actual"
    MISSING=$((MISSING+1))
  fi
done < sql_out/_manifest.txt
echo "MISMATCHED TABLES: $MISSING"
mysql sim_pkb -e "SELECT COUNT(*) AS users_total FROM users; SELECT COUNT(*) AS kendaraan_total FROM Kendaraans;" 2>/dev/null || true
echo "IMPORT_DONE"