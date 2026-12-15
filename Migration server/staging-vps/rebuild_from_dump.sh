#!/bin/bash
# Rebuild sim_pkb schema from the PROD dump (sim_pkb.sql), restore prod migrations
# table from Sept CSV, apply migration delta, re-run pre-check.
set -u
cd /root/migration

echo "=== [1] drop + recreate database (grants survive) ==="
mysql -e "DROP DATABASE IF EXISTS sim_pkb; CREATE DATABASE sim_pkb CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
echo "rebuilt empty"

echo "=== [2] import prod schema dump (66 tables) ==="
mysql sim_pkb < /root/migration/sim_pkb.sql && echo "SCHEMA_IMPORTED"
mysql -N sim_pkb -e "SHOW TABLES;" | wc -l

echo "=== [3] convert prod migrations CSV -> SQL ==="
python3 - <<'PYEOF'
import csv
src = '/root/migration/csv_src/migrations_202609111017_simpkbbatuv2.csv'
out = open('/root/migration/migrations_import.sql', 'w', encoding='utf-8')
out.write('SET NAMES utf8mb4;\n')
n = 0
with open(src, newline='', encoding='utf-8') as f:
    r = csv.reader(f, delimiter=';', quotechar='"')
    header = next(r)
    idx = {h: i for i, h in enumerate(header)}
    for row in r:
        if len(row) != len(header):
            continue
        mid = row[idx['id']].strip()
        mig = row[idx['migration']].strip().replace("'", "''")
        batch = row[idx['batch']].strip() or '1'
        if mid.isdigit():
            out.write("INSERT INTO migrations (id, migration, batch) VALUES (%s, '%s', %s);\n" % (mid, mig, batch))
            n += 1
out.close()
print('migrations rows written:', n)
PYEOF
mysql sim_pkb < /root/migration/migrations_import.sql && echo "MIGRATIONS_TABLE_RESTORED"

echo "=== [4] artisan migrate (delta only) ==="
cd /var/www/simpkb
php artisan migrate --force 2>&1 | tail -12

echo "=== [5] re-run pre-check ==="
bash /root/migration/check_columns.sh /root/migration/csv_src 2>&1 | tail -30
echo "REBUILD_DONE"