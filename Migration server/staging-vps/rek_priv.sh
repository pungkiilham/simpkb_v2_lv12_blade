#!/bin/bash
for RID in 1 2 3 4; do
  echo "-- role $RID ($(mysql -N sim_pkb -e "SELECT name FROM roles WHERE id=$RID"))"
  mysql -N sim_pkb -e "SELECT IFNULL(LEFT(privileges, 400),'NULL') FROM roles WHERE id=$RID;"
done
echo "=== keys only, role 2/3/4 ==="
mysql -N sim_pkb -e "SELECT id, JSON_KEYS(privileges) FROM roles WHERE id IN (2,3,4);" 2>/dev/null || echo "no JSON_KEYS support path"
echo PRIV_DONE
