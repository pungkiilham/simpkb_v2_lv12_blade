#!/bin/bash
# Diagnose the recurring row-size migration failure
echo "=== innodb_strict_mode (global) ==="
mysql -N -e "SHOW GLOBAL VARIABLES LIKE 'innodb_strict_mode';"
echo "=== row_format / version ==="
mysql -N -e "SHOW GLOBAL VARIABLES LIKE 'innodb_default_row_format'; SELECT VERSION();"
echo "=== tables existing so far ==="
mysql -N sim_pkb -e "SHOW TABLES;" 2>/dev/null | tr '\n' ' '; echo
echo "=== migrations applied count ==="
mysql -N sim_pkb -e "SELECT COUNT(*) FROM migrations;" 2>/dev/null || echo "no migrations table yet"
echo "=== deploy.log context around error ==="
grep -B12 'maximum row size' /root/migration/deploy.log | head -25
echo "=== rerun migrate (verbose tail) ==="
cd /var/www/simpkb
php artisan migrate --force 2>&1 | tail -30
echo "DIAG_DONE"