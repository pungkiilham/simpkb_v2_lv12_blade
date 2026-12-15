#!/bin/bash
echo "=== Kota Batu areas ==="
mysql -N sim_pkb -e "SELECT area_id, area_code, area_name FROM DataArea WHERE area_name LIKE '%BATU%' OR area_code LIKE '%BTU%' LIMIT 6;"
echo "=== form area select sample (first options as rendered) ==="
grep -oE '<option value="[0-9]+"[^>]*>[^<]{0,50}' /dev/null 2>/dev/null
echo AREA2_DONE
