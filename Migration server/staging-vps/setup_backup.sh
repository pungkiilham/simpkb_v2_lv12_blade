#!/bin/bash
# SIM PKB daily DB backup — runs via cron on the VPS (02:30 WIB)
# Creates gzipped logical dumps with 14-day retention + a monthly copy kept 12 months.
set -euo pipefail
BACKUP_DIR=/var/backups/simpkb
MONTHLY_DIR=/var/backups/simpkb-monthly
ENVF=/var/www/simpkb/.env
CNF=/root/.my-backup.cnf

DB=$(grep -E '^DB_DATABASE=' "$ENVF" | head -1 | cut -d= -f2)
U=$(grep -E '^DB_USERNAME=' "$ENVF" | head -1 | cut -d= -f2)
P=$(grep -E '^DB_PASSWORD=' "$ENVF" | head -1 | cut -d= -f2)

# credentials file (avoid password in process list)
if [ ! -f "$CNF" ]; then
  printf '[client]\nuser=%s\npassword=%s\nhost=127.0.0.1\n' "$U" "$P" > "$CNF"
  chmod 600 "$CNF"
fi

mkdir -p "$BACKUP_DIR" "$MONTHLY_DIR"
STAMP=$(date +%Y%m%d_%H%M)
OUT="$BACKUP_DIR/simpkb_${STAMP}.sql.gz"

mysqldump --defaults-file="$CNF" --single-transaction --quick --routines --triggers \
  --default-character-set=utf8mb4 "$DB" | gzip -6 > "$OUT"

SIZE=$(du -h "$OUT" | cut -f1)
# sanity: dump must not be suspiciously small (empty DB = broken dump)
BYTES=$(stat -c%s "$OUT")
if [ "$BYTES" -lt 10000 ]; then
  echo "$(date '+%F %T') BACKUP SUSPICIOUSLY SMALL ($SIZE) - CHECK!" >> /var/log/simpkb-backup.log
  exit 1
fi

# monthly copy: keep first backup of each month for 12 months
if [ "$(date +%d)" = "01" ] || [ ! -e "$MONTHLY_DIR/simpkb_$(date +%Y_%m).sql.gz" ]; then
  cp "$OUT" "$MONTHLY_DIR/simpkb_$(date +%Y_%m).sql.gz"
fi

# retention
find "$BACKUP_DIR" -name 'simpkb_*.sql.gz' -mtime +14 -delete
find "$MONTHLY_DIR" -name 'simpkb_*.sql.gz' -mtime +365 -delete

COUNT=$(ls -1 "$BACKUP_DIR" | wc -l)
echo "$(date '+%F %T') backup OK: $OUT ($SIZE) daily_copies=$COUNT" >> /var/log/simpkb-backup.log