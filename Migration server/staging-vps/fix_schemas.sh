#!/bin/bash
# Schema alignment with production + finish migrations
DB=sim_pkb
echo "=== [1] convert datarfid to latin1 (prod charset) ==="
mysql $DB -e "ALTER TABLE datarfid CONVERT TO CHARACTER SET latin1 COLLATE latin1_swedish_ci;" 2>&1 && echo "datarfid OK" || echo "datarfid convert failed"
echo "=== [2] create datapengujian_v1 from prod dump ==="
if mysql $DB -N -e "SHOW TABLES LIKE 'datapengujian_v1';" | grep -q datapengujian_v1; then
  echo "datapengujian_v1 already exists"
else
  mysql $DB < /root/migration/schema_datapengujian_v1.sql && echo "datapengujian_v1 CREATED" || echo "datapengujian_v1 CREATE FAILED"
fi
echo "=== [3] run remaining migrations ==="
cd /var/www/simpkb
php artisan migrate --force 2>&1 | tail -15
echo "=== [4] convert remaining prod-latin1 tables (that exist) ==="
for t in akses_sertifikat direktur fotomentah jeniskendaraan kepaladinas kodepenerbitan kodewilayah nomorkendalivalid penguji; do
  if mysql $DB -N -e "SHOW TABLES LIKE '$t';" | grep -q "$t"; then
    mysql $DB -e "ALTER TABLE \`$t\` CONVERT TO CHARACTER SET latin1 COLLATE latin1_swedish_ci;" 2>&1 && echo "converted: $t" || echo "CONVERT FAILED: $t"
  else
    echo "MISSING (no migration created it): $t"
  fi
done
echo "=== [5] final state ==="
echo -n "table count: "; mysql $DB -N -e "SHOW TABLES;" | wc -l
echo "latin1 tables now:"
mysql $DB -N -e "SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA='$DB' AND TABLE_COLLATION LIKE 'latin1%';" | tr '\n' ' '; echo
echo "SCHEMA_FIX_DONE"