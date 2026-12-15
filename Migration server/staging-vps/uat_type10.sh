#!/bin/bash
# UAT: TYPE 10 (Ubah Sifat) full lifecycle - standalone (previous run died on SIGPIPE before N=10)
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

N=10; MARK="UAT-T10-MESIN"; PLATE="UAT00010"; NUJI="UAT-UJI-0010"
JNAME=$(db "SELECT name FROM jenis_pengujians WHERE id=10")
echo "TYPE 10 ($JNAME)"
RR=$(curl -s -b "$JAR" -c "$JAR" -o /tmp/uat3_p10.txt -w "%{http_code}" -X POST "$BASE/newpendaftaran" \
  --data-urlencode "_token=$T" --data-urlencode "nama_pemilik=UAT PEMILIK TIPE 10" \
  --data-urlencode "nomor_polisi=$PLATE" --data-urlencode "nomor_mesin=$MARK" \
  --data-urlencode "jenis_layanan=10" --data-urlencode "status_pendaftaran=diterima" \
  --data-urlencode "tanggal_mati_uji=2027-12-31")
PFID=$(db "SELECT p.id FROM pendaftarans p JOIN kendaraans k ON k.id=p.kendaraan_id WHERE k.nomor_mesin='$MARK' ORDER BY p.created_at DESC LIMIT 1")
if [ -z "$PFID" ]; then echo "PENDAFTARAN FAILED"; head -c 200 /tmp/uat3_p10.txt; exit 1; fi
db "UPDATE kendaraans SET nomor_uji='$NUJI' WHERE id=(SELECT kendaraan_id FROM pendaftarans WHERE id='$PFID')"
PGID=$(db "SELECT id FROM pengujians WHERE pendaftaran_id='$PFID' LIMIT 1")
QN=$(db "SELECT CONCAT(IFNULL(q.type,'-'),IFNULL(q.queue_number,'-')) FROM queues q WHERE q.pendaftaran_id='$PFID' LIMIT 1")
echo "http=$RR pfd=${PFID:0:8} pg=${PGID:0:8} queue=$QN"
[ -z "$PGID" ] && { echo "NO PENGUJIAN - ABORT"; exit 1; }
FR=$(curl -s -b "$JAR" -X POST "$BASE/pengujian/$PGID/foto" -F "_token=$T" -F "foto_depan=@/tmp/uat_foto.png;type=image/png" -F "foto_belakang=@/tmp/uat_foto.png;type=image/png" | head -c 90)
echo "foto: $FR"
for ep in "prauji:hasil_pra_uji" "emisi:hasil_uji_emisi" "pitlift:hasil_uji_pit_lift" "lampu:hasil_uji_lampu" "kincup:hasil_uji_kuncup" "speedo:hasil_uji_speedo"; do
  E=${ep%%:*}; F=${ep##*:}
  R2=$(curl -s -b "$JAR" -X POST "$BASE/pengujian/$PGID/$E" --data-urlencode "_token=$T" --data-urlencode "$F=2" -w "|%{http_code}" -o /dev/null)
  printf "  %-8s -> %s\n" "$E" "$R2"
done
curl -s -b "$JAR" -X POST "$BASE/pengujian/$PGID/rem" --data-urlencode "_token=$T" --data-urlencode "hasil_uji_rem=2" --data-urlencode "daya_rem_sumbu_1=180" -o /dev/null -w "  rem      ->|%{http_code}\n"
A1=$(curl -s -b "$JAR" -X POST "$BASE/pengujian/approval/initialize" --data-urlencode "_token=$T" --data-urlencode "pengujian_id=$PGID" | head -c 80)
A2=$(curl -s -b "$JAR" -X POST "$BASE/pengujian/approval/update" --data-urlencode "_token=$T" --data-urlencode "pengujian_id=$PGID" --data-urlencode "status=approved" | head -c 110)
echo "appr: $A1 | $A2"
V=$(curl -s -b "$JAR" -X POST "$BASE/pengujian/$PGID/verifikasi" --data-urlencode "_token=$T" -w "|%{http_code}" | head -c 220)
echo "verifikasi: $V"
db "SELECT CONCAT('  FINAL=', IFNULL(hasil_pengujian,'-'), ' vpic=', IFNULL(pic_verifikator,'-'), ' dpidx=', IFNULL(data_pengujian_idx,'-')) FROM pengujians WHERE id='$PGID'"
db "SELECT CONCAT('  datapengujian=', (SELECT COUNT(*) FROM datapengujian WHERE nouji='$NUJI'), ' fotomentah=', (SELECT COUNT(*) FROM fotomentah WHERE nouji='$NUJI'))"
BP=$(curl -s -b "$JAR" -o /tmp/uat3_bap_10.pdf -w "%{http_code}/%{size_download}" "$BASE/pengujian/$PGID/export-bap")
echo "  BAP: $BP magic=$(head -c 5 /tmp/uat3_bap_10.pdf)"
echo TYPE10_DONE