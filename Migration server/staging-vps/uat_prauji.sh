#!/bin/bash
# UAT: pra-uji write path with prod-format value (tinyint 1 = LULUS)
set -u
source /tmp/uat_env.sh
BASE=http://127.0.0.1
JAR=/tmp/uat_cookies2.txt
rm -f "$JAR"
get_token() { grep -oE 'name="_token"[^>]*value="[^"]+"' | head -1 | grep -oE 'value="[^"]+"' | cut -d'"' -f2; }

PAGE=$(curl -s -c "$JAR" "$BASE/login")
T=$(echo "$PAGE" | get_token)
curl -s -b "$JAR" -c "$JAR" -o /dev/null -X POST "$BASE/login" --data-urlencode "_token=$T" --data-urlencode "username=uat_test" --data-urlencode "password=$UAT_PW"

PENGID=$(mysql -N sim_pkb -e "SELECT pg.id FROM pengujians pg JOIN pendaftarans p ON p.id=pg.pendaftaran_id JOIN kendaraans k ON k.id=p.kendaraan_id WHERE k.nomor_mesin='UAT-MESIN-20261215' ORDER BY pg.created_at DESC LIMIT 1;")
echo "target pengujian: $PENGID"
T2=$(curl -s -b "$JAR" -c "$JAR" "$BASE/dashboard" | get_token)
echo "csrf: ${T2:0:12}..."
echo "POST /pengujian/$PENGID/prauji (hasil_pra_uji=1)"
curl -s -b "$JAR" -X POST "$BASE/pengujian/$PENGID/prauji" --data-urlencode "_token=$T2" --data-urlencode "hasil_pra_uji=1" -w "\nHTTP %{http_code}\n" | head -c 300
echo "DB check: $(mysql -N sim_pkb -e "SELECT CONCAT('hasil_pra_uji=', IFNULL(hasil_pra_uji,'NULL'), ' pic=', IFNULL(pic_pra_uji,'NULL')) FROM pengujians WHERE id='$PENGID';")"
echo PRAUJI_DONE