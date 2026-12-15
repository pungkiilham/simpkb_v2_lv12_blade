#!/bin/bash
echo "=== DataArea rows with area_code ==="
mysql -N sim_pkb -e "SELECT area_id, area_code, area_name FROM DataArea WHERE area_code IS NOT NULL AND area_code != '' LIMIT 10;"
echo "=== count ==="
mysql -N sim_pkb -e "SELECT COUNT(*) FROM DataArea;"
echo AREA_DONE
