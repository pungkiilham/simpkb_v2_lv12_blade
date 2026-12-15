#!/bin/bash
# Diagnose: what does the Aksi column + pengujian page render for UAT E2E PEMILIK TIPE 7?
set -u
echo "=== record state ==="
mysql -N sim_pkb -e "SELECT CONCAT('pg=', pg.id, ' hasil=', IFNULL(pg.hasil_pengujian,'NULL'), ' vpic=', IFNULL(pg.pic_verifikator,'-')) FROM pengujians pg JOIN pendaftarans p ON p.id=pg.pendaftaran_id JOIN kendaraans k ON k.id=p.kendaraan_id WHERE k.nama_pemilik='UAT E2E PEMILIK TIPE 7';"
PGID=$(mysql -N sim_pkb -e "SELECT pg.id FROM pengujians pg JOIN pendaftarans p ON p.id=pg.pendaftaran_id JOIN kendaraans k ON k.id=p.kendaraan_id WHERE k.nama_pemilik='UAT E2E PEMILIK TIPE 7' LIMIT 1")
echo "PGID=$PGID"
JAR=/tmp/diag7.txt; rm -f $JAR
BASE=http://127.0.0.1
get_token() { grep -oE 'name="_token"[^>]*value="[^"]+"' | head -1 | grep -oE 'value="[^"]+"' | cut -d'"' -f2; }
PAGE=$(curl -s -c $JAR "$BASE/login"); T=$(echo "$PAGE" | get_token)
curl -s -b $JAR -c $JAR -o /dev/null -X POST "$BASE/login" --data-urlencode "_token=$T" --data-urlencode "username=uat_test" --data-urlencode "password=Uat#Migrasi2026!"
echo "=== listpengujian row: buttons in Aksi cell (search=UAT-E2E) ==="
LIST=$(curl -s -b $JAR -c $JAR "$BASE/listpengujian?search=UAT-E2E-07")
echo "rows found: $(echo "$LIST" | grep -c 'pengujian/')"
echo "$LIST" | grep -oE "pengujian/$PGID/(edit|show)[^\"]*" | head -2
echo "title attrs near row: $(echo "$LIST" | grep -oE 'title=\"(Ubah|Lihat|Cetak|Sinkron)\"' | sort | uniq -c | tr '\n' ' ')"
echo "=== EDIT page: action buttons present? ==="
EDIT=$(curl -s -b $JAR -c $JAR "$BASE/pengujian/$PGID/edit")
for id in foto-submit prauji-submit emisi-submit pitlift-submit lampu-submit rem-submit kincup-submit speedo-submit verifikasi-btn batalkan-btn; do
  CNT=$(echo "$EDIT" | grep -c "id=\"$id\"")
  DIS=$(echo "$EDIT" | grep -oE "id=\"$id\"[^>]*" | grep -c 'disabled')
  echo "  $id: present=$CNT disabled_markers=$DIS"
done
echo "=== SHOW page (read-only): same check ==="
SHOW=$(curl -s -b $JAR -c $JAR "$BASE/pengujian/$PGID")
for id in foto-submit verifikasi-btn batalkan-btn; do
  CNT=$(echo "$SHOW" | grep -c "id=\"$id\"")
  echo "  $id: present=$CNT"
done
echo "=== laravel.log: last 3 min activity (is E2E run still hitting server?) ==="
find /var/www/simpkb/storage/logs -name 'laravel.log' -mmin -3 | head -1
tail -2 /var/www/simpkb/storage/logs/laravel.log | cut -c1-160
echo DIAG7_DONE
