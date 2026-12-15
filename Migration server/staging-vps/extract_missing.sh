#!/bin/bash
# Create all missing tables from prod schema dump, fix charsets, extract CSVs, pre-check
set -u
echo "=== [1] create missing tables from prod dump + fix datapengujian charset ==="
python3 - <<'PYEOF'
import re, subprocess
content = open('/root/migration/sim_pkb.sql', encoding='utf-8', errors='replace').read()
existing = set(subprocess.run(['mysql', '-N', 'sim_pkb', '-e', 'SHOW TABLES;'],
                              capture_output=True, text=True).stdout.split())
created, failed = [], []
for m in re.finditer(r'CREATE TABLE `(\w+)`[\s\S]*?ENGINE[^;]+;', content):
    t = m.group(1)
    if t in existing:
        continue
    r = subprocess.run(['mysql', 'sim_pkb', '-e', m.group(0)], capture_output=True, text=True)
    if r.returncode == 0:
        created.append(t)
    else:
        failed.append(t + ': ' + r.stderr.strip()[:150])
print('CREATED (%d): %s' % (len(created), ', '.join(created)))
print('FAILED (%d): %s' % (len(failed), '; '.join(failed)))
PYEOF
echo "=== convert datapengujian to utf8mb4 (prod charset) ==="
mysql sim_pkb -e "ALTER TABLE datapengujian CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" && echo "datapengujian -> utf8mb4 OK"
echo "=== charset reconciliation check ==="
mysql -N -e "SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA='sim_pkb' AND TABLE_COLLATION LIKE 'latin1%' ORDER BY TABLE_NAME;" | tr '\n' ' '; echo "(latin1 tables - should match prod's 11)"
echo -n "total tables: "; mysql -N sim_pkb -e "SHOW TABLES;" | wc -l
echo "=== [2] extract September CSVs ==="
cd /root/migration
rm -rf csv_src && mkdir -p csv_src
tar -xzf september_csv_20260911.tar.gz -C csv_src
echo -n "csv files: "; ls csv_src/*.csv | wc -l
echo "=== [3] schema pre-check (CSV columns vs DB) ==="
bash /root/migration/check_columns.sh /root/migration/csv_src 2>&1 | tail -45
echo "PRECHECK_STAGE_DONE"