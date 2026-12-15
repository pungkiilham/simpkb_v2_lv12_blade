#!/bin/bash
mysql sim_pkb -e "SHOW CREATE TABLE penguji\G" | head -25
echo "---- nullability ----"
mysql -N sim_pkb -e "SELECT COLUMN_NAME, IS_NULLABLE, COLUMN_TYPE, COLUMN_DEFAULT FROM information_schema.COLUMNS WHERE TABLE_SCHEMA='sim_pkb' AND TABLE_NAME='penguji' ORDER BY ORDINAL_POSITION;"
echo SCHEMA_DONE