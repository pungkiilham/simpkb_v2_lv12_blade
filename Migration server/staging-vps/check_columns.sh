#!/bin/bash
# Schema-drift pre-check v2: CSV header columns vs DB columns (fixed table-name parsing)
set -u
CSV_DIR=${1:-/root/migration/csv_src}
SUFFIX='_202609111017_simpkbbatuv2.csv'
ENVF=/var/www/simpkb/.env
DB=$(grep -E '^DB_DATABASE=' "$ENVF" | head -1 | cut -d= -f2 | tr -d "\"'\r")
U=$(grep -E '^DB_USERNAME=' "$ENVF" | head -1 | cut -d= -f2 | tr -d "\"'\r")
P=$(grep -E '^DB_PASSWORD=' "$ENVF" | head -1 | cut -d= -f2 | tr -d "\"'\r")
echo "DB=$DB USER=$U PASSLEN=${#P}"
if ! mysql -h127.0.0.1 -u"$U" -p"$P" "$DB" -N -B -e 'SELECT 1;' >/dev/null 2>&1; then
  echo "DB CONNECTION FAILED - check .env"
  exit 1
fi
ISSUES=0
for f in "$CSV_DIR"/*"$SUFFIX"; do
  [ -e "$f" ] || { echo "NO CSV FILES IN $CSV_DIR"; exit 1; }
  t=$(basename "$f" "$SUFFIX")
  case "$t" in cache|cache_locks|sessions|jobs|job_batches|failed_jobs|migrations) continue;; esac
  sed 's/"//g; s/\r//g' < "$f" | head -1 | tr ';' '\n' | grep -v '^[[:space:]]*$' | sort > /tmp/csv_cols.txt
  mysql -h127.0.0.1 -u"$U" -p"$P" "$DB" -N -B -e "SHOW COLUMNS FROM \`$t\`;" 2>/tmp/db_err.txt | cut -f1 | tr -d '\r' | sort > /tmp/db_cols.txt
  if [ ! -s /tmp/db_cols.txt ]; then
    echo "TABLE-MISSING: $t -- $(head -1 /tmp/db_err.txt)"
    ISSUES=$((ISSUES+1)); continue
  fi
  missing=$(comm -23 /tmp/csv_cols.txt /tmp/db_cols.txt | tr '\n' ' ')
  if [ -n "$missing" ]; then
    echo "MISSING-IN-DB [$t]: $missing"
    ISSUES=$((ISSUES+1))
  else
    echo "OK: $t"
  fi
done
echo "==== TOTAL ISSUES: $ISSUES ===="
[ "$ISSUES" -eq 0 ] && echo "PRECHECK_PASS" || echo "PRECHECK_FAILED"