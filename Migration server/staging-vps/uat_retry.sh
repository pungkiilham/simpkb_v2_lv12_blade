#!/bin/bash
# Retry verifikasi + BAP for types 2-10 after null-safe code fixes
set -u
source /tmp/uat_env.sh
BASE=http://127.0.0.1
JAR=/tmp/uat3.txt
get_token() { grep -oE 'name="_token"[^>]*value="[^"]+"' | head -1 | grep -oE 'value="[^"]+"' | cut -d'"' -f2; }
db() { mysql -N sim_pkb -e "$1"; }

CODE=$(curl -s -b "$JAR" -o /dev/null -w "%{http_code}" "$BASE/dashboard")
if [ "$CODE" != "200" ]; then
  PAGE=$(curl -s -c "$JAR" "$BASE/login"); T=$(echo "$PAGE" | get_token)
  curl -s -b "$JAR" -c "$JAR" -o /dev/null -X POST "$BASE/login" --data-urlencode "_token=$T" --data-urlencode "username=uat_test" --data-urlencode "password=$UAT_PW"
fi
T=$(curl -s -b "$JAR" -c "$JAR" "$BASE/dashboard" | get_token)
echo "session ok, token refreshed"

for N in 2 3 4 5 6 7 8 9; do
  MARK="UAT-T$N-MESIN"
  PGID=$(db "SELECT pg.id FROM pengujians pg JOIN pendaftarans p ON p.id=pg.pendaftaran_id JOIN kendaraans k ON k.id=p.kendaraan_id WHERE k.nomor_mesin='$MARK' LIMIT 1")
  V=$(curl -s -b "$JAR" -X POST "$BASE/pengujian/$PGID/verifikasi" --data-urlencode "_token=$T" -w "|%{http_code}" | head -c 170)
  echo "TYPE $N verifikasi: $V"
  db "SELECT CONCAT('  FINAL=', IFNULL(hasil_pengujian,'-'), ' vpic=', IFNULL(pic_verifikator,'-'), ' dpidx=', IFNULL(data_pengujian_idx,'-')) FROM pengujians WHERE id='$PGID'"
  BP=$(curl -s -b "$JAR" -o /tmp/uat3_bap_$N.pdf -w "%{http_code}/%{size_download}" "$BASE/pengujian/$PGID/export-bap")
  echo "  BAP: $BP magic=$(head -c 5 /tmp/uat3_bap_$N.pdf)"
done
echo "=== FotoMentah log check (type 1) ==="
grep -c 'FotoMentah' /var/www/simpkb/storage/logs/laravel.log || true
grep -m1 'FotoMentah' /var/www/simpkb/storage/logs/laravel.log | cut -c1-200 || true
echo RETRY_DONE