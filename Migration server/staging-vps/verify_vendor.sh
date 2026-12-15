#!/bin/bash
# Verify vendor role can now do everything (buttons visible) - as uat_vendor
set -u
JAR=/tmp/vvend.txt; rm -f $JAR
BASE=http://127.0.0.1
get_token() { grep -oE 'name="_token"[^>]*value="[^"]+"' | head -1 | grep -oE 'value="[^"]+"' | cut -d'"' -f2; }
PAGE=$(curl -s -c $JAR "$BASE/login"); T=$(echo "$PAGE" | get_token)
curl -s -b $JAR -c $JAR -o /dev/null -X POST "$BASE/login" --data-urlencode "_token=$T" --data-urlencode "username=uat_vendor" --data-urlencode "password=Uat#Migrasi2026!"
echo "login done"

P3=$(mysql -N sim_pkb -e "SELECT k.nomor_kendaraan FROM pengujians pg JOIN pendaftarans p ON p.id=pg.pendaftaran_id JOIN kendaraans k ON k.id=p.kendaraan_id WHERE pg.hasil_pengujian=3 AND k.nomor_kendaraan IS NOT NULL LIMIT 1")
P1=$(mysql -N sim_pkb -e "SELECT k.nomor_kendaraan FROM pengujians pg JOIN pendaftarans p ON p.id=pg.pendaftaran_id JOIN kendaraans k ON k.id=p.kendaraan_id WHERE pg.hasil_pengujian=1 AND k.nomor_kendaraan IS NOT NULL LIMIT 1")
PG3=$(mysql -N sim_pkb -e "SELECT pg.id FROM pengujians pg JOIN pendaftarans p ON p.id=pg.pendaftaran_id JOIN kendaraans k ON k.id=p.kendaraan_id WHERE pg.hasil_pengujian=3 AND k.nomor_kendaraan='$P3' LIMIT 1")
T3=$(mysql -N sim_pkb -e "SELECT p.tanggal_uji FROM pendaftarans p JOIN pengujians pg ON pg.pendaftaran_id=p.id WHERE pg.id='$PG3' LIMIT 1")
T1=$(mysql -N sim_pkb -e "SELECT p.tanggal_uji FROM pendaftarans p JOIN pengujians pg ON pg.pendaftaran_id=p.id JOIN kendaraans k ON k.id=p.kendaraan_id WHERE pg.hasil_pengujian=1 AND k.nomor_kendaraan='$P1' LIMIT 1")
echo "sample plates: hasil3=$P3 (tgl $T3) hasil1=$P1 (tgl $T1) pg3=$PG3"

echo "--- listpengujian (hasil=3 row) ---"
curl -s -b $JAR -c $JAR -o /tmp/vv3.html -w "code=%{http_code}\n" "$BASE/listpengujian?search=$P3&tanggal=$T3"
echo "Ubah: $(grep -o 'title="Ubah"' /tmp/vv3.html | wc -l) | Lihat: $(grep -o 'title="Lihat"' /tmp/vv3.html | wc -l)"
echo "--- listpengujian (hasil=1 row) ---"
curl -s -b $JAR -c $JAR -o /tmp/vv1.html -w "code=%{http_code}\n" "$BASE/listpengujian?search=$P1&tanggal=$T1"
echo "Cetak: $(grep -o 'title="Cetak"' /tmp/vv1.html | wc -l) | Lihat: $(grep -o 'title="Lihat"' /tmp/vv1.html | wc -l)"
echo "--- listrekom (UAT-REKOM row) ---"
curl -s -b $JAR -c $JAR -o /tmp/vvr.html -w "code=%{http_code}\n" "$BASE/listrekom?search=UAT-REKOM"
echo "confirm-state buttons: $(grep -o 'data-state="confirm"' /tmp/vvr.html | wc -l)"
echo "--- pengujian edit form (hasil=3 record) ---"
curl -s -b $JAR -c $JAR -o /tmp/vve.html -w "code=%{http_code}\n" "$BASE/pengujian/$PG3/edit"
for id in foto-submit prauji-submit verifikasi-btn; do
  echo "  $id: $(grep -c "id=\"$id\"" /tmp/vve.html)"
done
echo "--- sidebar: privileged menus visible? ---"
curl -s -b $JAR -c $JAR -o /tmp/vvd.html "$BASE/dashboard"
echo "Manajemen User: $(grep -c 'Manajemen User' /tmp/vvd.html) | Pengaturan Role: $(grep -c 'Pengaturan Role' /tmp/vvd.html) | Rekom: $(grep -c '>/Rekom<\|Rekom</' /tmp/vvd.html)"
echo VENDOR_VERIFY_DONE
