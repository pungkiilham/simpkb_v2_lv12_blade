#!/bin/bash
# Type 10 fix: widen datapengujian.statuspenerbitan (legacy code writes 2-char '10'),
# then re-run verifikasi + BAP for the Ubah Sifat test record
set -u
source /tmp/uat_env.sh
BASE=http://127.0.0.1
JAR=/tmp/uat3.txt
get_token() { grep -oE 'name="_token"[^>]*value="[^"]+"' | head -1 | grep -oE 'value="[^"]+"' | cut -d'"' -f2; }
db() { mysql -N sim_pkb -e "$1"; }

echo "=== widen statuspenerbitan ==="
db "SELECT CONCAT('before: ', COLUMN_TYPE) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA='sim_pkb' AND TABLE_NAME='datapengujian' AND COLUMN_NAME='statuspenerbitan';"
mysql sim_pkb -e "ALTER TABLE datapengujian MODIFY statuspenerbitan varchar(3) NULL;"
db "SELECT CONCAT('after: ', COLUMN_TYPE) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA='sim_pkb' AND TABLE_NAME='datapengujian' AND COLUMN_NAME='statuspenerbitan';"

CODE=$(curl -s -b "$JAR" -o /dev/null -w "%{http_code}" "$BASE/dashboard")
if [ "$CODE" != "200" ]; then
  PAGE=$(curl -s -c "$JAR" "$BASE/login"); T=$(echo "$PAGE" | get_token)
  curl -s -b "$JAR" -c "$JAR" -o /dev/null -X POST "$BASE/login" --data-urlencode "_token=$T" --data-urlencode "username=uat_test" --data-urlencode "password=$UAT_PW"
fi
T=$(curl -s -b "$JAR" -c "$JAR" "$BASE/dashboard" | get_token)
PGID=$(db "SELECT pg.id FROM pengujians pg JOIN pendaftarans p ON p.id=pg.pendaftaran_id JOIN kendaraans k ON k.id=p.kendaraan_id WHERE k.nomor_mesin='UAT-T10-MESIN2' LIMIT 1")
echo "type10 pengujian: $PGID"
V=$(curl -s -b "$JAR" -X POST "$BASE/pengujian/$PGID/verifikasi" --data-urlencode "_token=$T" -w "|%{http_code}" | head -c 200)
echo "verifikasi: $V"
db "SELECT CONCAT('FINAL=', IFNULL(hasil_pengujian,'-'), ' vpic=', IFNULL(pic_verifikator,'-'), ' dpidx=', IFNULL(data_pengujian_idx,'-')) FROM pengujians WHERE id='$PGID'"
db "SELECT CONCAT('datapengujian=', (SELECT COUNT(*) FROM datapengujian WHERE nouji='UAT-UJI-0010'), ' fotomentah=', (SELECT COUNT(*) FROM fotomentah WHERE nouji='UAT-UJI-0010'))"
BP=$(curl -s -b "$JAR" -o /tmp/uat3_bap_10.pdf -w "%{http_code}/%{size_download}" "$BASE/pengujian/$PGID/export-bap")
echo "BAP: $BP magic=$(head -c 5 /tmp/uat3_bap_10.pdf)"
echo T10_DONE