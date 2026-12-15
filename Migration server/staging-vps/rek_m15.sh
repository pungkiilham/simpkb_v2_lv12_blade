#!/bin/bash
echo "role 2 (penguji) menu 15:"
mysql -N sim_pkb -e "SELECT JSON_EXTRACT(privileges, '$.\"15\"') FROM roles WHERE id=2;"
echo "role 3 (verifikator) menu 15:"
mysql -N sim_pkb -e "SELECT JSON_EXTRACT(privileges, '$.\"15\"') FROM roles WHERE id=3;"
echo "role 4 (vendor) menu 15:"
mysql -N sim_pkb -e "SELECT JSON_EXTRACT(privileges, '$.\"15\"') FROM roles WHERE id=4;"
echo M15_DONE
