#!/bin/bash
# Align kendaraans schema with the deployed code's minimal-creation path
# (PendaftaranController@store creates kendaraan without nomor_uji/nomor_rangka;
#  form validation treats nomor_polisi as nullable). Documented deviation - prod
#  data always has these filled; relax only unblocks the legacy code path.
echo "=== ALTER kendaraans ==="
mysql sim_pkb -e "ALTER TABLE kendaraans MODIFY nomor_uji varchar(50) NULL, MODIFY nomor_kendaraan varchar(50) NULL, MODIFY nomor_rangka varchar(50) NULL;"
mysql -N sim_pkb -e "SELECT COLUMN_NAME, IS_NULLABLE FROM information_schema.COLUMNS WHERE TABLE_SCHEMA='sim_pkb' AND TABLE_NAME='kendaraans' AND COLUMN_NAME IN ('nomor_uji','nomor_kendaraan','nomor_rangka');"
echo "SCHEMA_FIX_DONE"