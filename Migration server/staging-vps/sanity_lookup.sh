#!/bin/bash
M=$(mysql -N sim_pkb -e "SELECT nomor_mesin FROM kendaraans WHERE nomor_mesin IS NOT NULL AND nomor_mesin != '' LIMIT 1")
echo "marker=$M"
bash /root/migration/e2e_lookup.sh "$M"
echo "--- LIST head ---"
bash /root/migration/e2e_lookup.sh LIST | head -c 150
echo
echo SANITY_OK
