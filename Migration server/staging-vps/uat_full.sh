#!/bin/bash
# UAT v3: new kendaraan + 10 jenis pendaftaran + full lifecycle per type
set -u
source /tmp/uat_env.sh
BASE=http://127.0.0.1
JAR=/tmp/uat3.txt
rm -f "$JAR"
get_token() { grep -oE 'name="_token"[^>]*value="[^"]+"' | head -1 | grep -oE 'value="[^"]+"' | cut -d'"' -f2; }
db() { mysql -N sim_pkb -e "$1"; }
step() { echo; echo "=== $1 ==="; }

echo 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==' | base64 -d > /tmp/uat_foto.png

step "0. LOGIN"
PAGE=$(curl -s -c "$JAR" "$BASE/login")
T=$(echo "$PAGE" | get_token)
curl -s -b "$JAR" -c "$JAR" -o /dev/null -X POST "$BASE/login" --data-urlencode "_token=$T" --data-urlencode "username=uat_test" --data-urlencode "password=$UAT_PW"
T=$(curl -s -b "$JAR" -c "$JAR" "$BASE/dashboard" | get_token)
echo "logged in (token ${T:0:8}...)"

step "1. NEW KENDARAAN (formal form)"
KLSJ=$(db "SELECT kelasjalan_id FROM DataKlsJln ORDER BY 1 LIMIT 1")
FUEL=$(db "SELECT fuel_id FROM DataFuel ORDER BY 1 LIMIT 1")
BRAND=$(db "SELECT vehicle_brand_id FROM DataBrand ORDER BY 1 LIMIT 1")
VTYPE=$(db "SELECT vehicle_type_id FROM DataVehicleType ORDER BY 1 LIMIT 1")
VTY=$(db "SELECT vehicle_varian_type_id FROM DataVarianType ORDER BY 1 LIMIT 1")
VAR=$(db "SELECT vehicle_varian_id FROM VarianData ORDER BY 1 LIMIT 1")
SUB=$(db "SELECT vehicle_sub_id FROM DataSubVehicle ORDER BY 1 LIMIT 1")
echo "FK ids: klsj=$KLSJ fuel=$FUEL brand=$BRAND vtype=$VTYPE varty=$VTY varian=$VAR sub=$SUB"
R=$(curl -s -b "$JAR" -c "$JAR" -o /tmp/uat3_kend.txt -w "%{http_code}" -X POST "$BASE/kendaraan" \
 --data-urlencode "_token=$T" --data-urlencode "nomor_uji=UAT-UJI-001" --data-urlencode "nomor_kendaraan=UAT0001" \
 --data-urlencode "nama_pemilik=UAT PEMILIK SATU" --data-urlencode "nomor_rangka=UAT-RANGKA-001" \
 --data-urlencode "nomor_mesin=UAT-MESIN-001" --data-urlencode "tanggal_mati_uji=2027-12-31" \
 --data-urlencode "tanggal_stnk=2026-01-15" --data-urlencode "kelasjalan_id=$KLSJ" --data-urlencode "fuel_id=$FUEL" \
 --data-urlencode "vehicle_brand_id=$BRAND" --data-urlencode "vehicle_type_id=$VTYPE" \
 --data-urlencode "vehicle_varian_type_id=$VTY" --data-urlencode "vehicle_varian_id=$VAR" \
 --data-urlencode "vehicle_sub_id=$SUB" --data-urlencode "kabupaten=Kota Batu" \
 --data-urlencode "jbb=0" --data-urlencode "muatan_sumbu_terberat=0" --data-urlencode "tempat_duduk=2" \
 --data-urlencode "daya_angkut_barang=0" --data-urlencode "mst=0" --data-urlencode "daya_mesin=0" \
 --data-urlencode "dimensi_panjang=4000" --data-urlencode "dimensi_lebar=1800" --data-urlencode "dimensi_tinggi=2000" \
 --data-urlencode "bak_panjang=0" --data-urlencode "bak_lebar=0" --data-urlencode "bak_tinggi=0" \
 --data-urlencode "roh=0" --data-urlencode "foh=0" --data-urlencode "jarak_terendah=150" \
 --data-urlencode "jumlah_sumbu=2" --data-urlencode "konfigurasi_sumbu_1=2" --data-urlencode "berat_sumbu_1=1000" \
 --data-urlencode "pemakaian_sumbu_1=DEPAN" --data-urlencode "daya_sumbu_1=2500" \
 --data-urlencode "merk=UATMERK" --data-urlencode "tipe=UATTIPE" --data-urlencode "jenis_pemilik_id=1" \
 --data-urlencode "jenis_identitas=KTP" --data-urlencode "nomor_identitas=3579000000000001" \
 --data-urlencode "alamat_pemilik=JL UAT NO 1" --data-urlencode "kelurahan=UAT" --data-urlencode "kecamatan=UAT" \
 --data-urlencode "provinsi=JAWA TIMUR" --data-urlencode "tahun=2026" --data-urlencode "nomor_wa=081234567890")
echo "POST /kendaraan -> HTTP $R"
head -c 200 /tmp/uat3_kend.txt; echo
KENDID=$(db "SELECT id FROM kendaraans WHERE nomor_uji='UAT-UJI-001'")
echo "kendaraan id: $KENDID"
db "SELECT CONCAT('spesifikasi=', (SELECT COUNT(*) FROM spesifikasi_kendaraans WHERE kendaraan_id='$KENDID'), ' kemampuan=', (SELECT COUNT(*) FROM kemampuan_kendaraans WHERE kendaraan_id='$KENDID'), ' uraian_sumbu=', (SELECT COUNT(*) FROM uraian_sumbu_kendaraans WHERE kendaraan_id='$KENDID'))"

step "2. TEN JENIS: pendaftaran + full lifecycle"
for N in 1 2 3 4 5 6 7 8 9 10; do
  JNAME=$(db "SELECT name FROM jenis_pengujians WHERE id=$N")
  if [ "$N" = "1" ]; then MARK="UAT-MESIN-001"; PLATE="UAT0001"; EXTRA="--data-urlencode kendaraan_id=$KENDID"; NUJI="UAT-UJI-001";
  else MARK="UAT-T$N-MESIN"; PLATE="UAT000$N"; EXTRA=""; NUJI="UAT-UJI-00$N"; fi
  RR=$(curl -s -b "$JAR" -c "$JAR" -o /tmp/uat3_p$N.txt -w "%{http_code}" -X POST "$BASE/newpendaftaran" \
    --data-urlencode "_token=$T" --data-urlencode "nama_pemilik=UAT PEMILIK TIPE $N" \
    --data-urlencode "nomor_polisi=$PLATE" --data-urlencode "nomor_mesin=$MARK" \
    --data-urlencode "jenis_layanan=$N" --data-urlencode "status_pendaftaran=diterima" \
    --data-urlencode "tanggal_mati_uji=2027-12-31" $EXTRA)
  PFID=$(db "SELECT p.id FROM pendaftarans p JOIN kendaraans k ON k.id=p.kendaraan_id WHERE k.nomor_mesin='$MARK' ORDER BY p.created_at DESC LIMIT 1")
  if [ "$N" != "1" ]; then db "UPDATE kendaraans SET nomor_uji='$NUJI' WHERE id=(SELECT kendaraan_id FROM pendaftarans WHERE id='$PFID')"; fi
  PGID=$(db "SELECT id FROM pengujians WHERE pendaftaran_id='$PFID' LIMIT 1")
  QN=$(db "SELECT CONCAT(IFNULL(q.type,'-'),IFNULL(q.queue_number,'-')) FROM queues q WHERE q.pendaftaran_id='$PFID' LIMIT 1")
  echo "TYPE $N ($JNAME): http=$RR pfd=${PFID:0:8} pg=${PGID:0:8} queue=$QN"
  if [ -z "$PGID" ]; then echo "  !! no pengujian - skip lifecycle"; continue; fi
  FR=$(curl -s -b "$JAR" -X POST "$BASE/pengujian/$PGID/foto" -F "_token=$T" -F "foto_depan=@/tmp/uat_foto.png;type=image/png" -F "foto_belakang=@/tmp/uat_foto.png;type=image/png" | head -c 100)
  echo "  foto: $FR"
  for ep in "prauji:hasil_pra_uji" "emisi:hasil_uji_emisi" "pitlift:hasil_uji_pit_lift" "lampu:hasil_uji_lampu" "kincup:hasil_uji_kuncup" "speedo:hasil_uji_speedo"; do
    E=${ep%%:*}; F=${ep##*:}
    R2=$(curl -s -b "$JAR" -X POST "$BASE/pengujian/$PGID/$E" --data-urlencode "_token=$T" --data-urlencode "$F=2" -w "|%{http_code}" -o /dev/null)
    printf "  %-8s -> %s\n" "$E" "$R2"
  done
  R2=$(curl -s -b "$JAR" -X POST "$BASE/pengujian/$PGID/rem" --data-urlencode "_token=$T" --data-urlencode "hasil_uji_rem=2" --data-urlencode "daya_rem_sumbu_1=180" --data-urlencode "daya_rem_sumbu_2=170" --data-urlencode "daya_rem_sumbu_parkir=100" -w "|%{http_code}" -o /dev/null)
  printf "  %-8s -> %s\n" "rem" "$R2"
  A1=$(curl -s -b "$JAR" -X POST "$BASE/pengujian/approval/initialize" --data-urlencode "_token=$T" --data-urlencode "pengujian_id=$PGID" | head -c 90)
  A2=$(curl -s -b "$JAR" -X POST "$BASE/pengujian/approval/update" --data-urlencode "_token=$T" --data-urlencode "pengujian_id=$PGID" --data-urlencode "status=approved" | head -c 120)
  echo "  appr-init: $A1"
  echo "  appr-upd:  $A2"
  V=$(curl -s -b "$JAR" -X POST "$BASE/pengujian/$PGID/verifikasi" --data-urlencode "_token=$T" -w "|%{http_code}" | head -c 260)
  echo "  verifikasi: $V"
  db "SELECT CONCAT('  hasil prauji=',IFNULL(hasil_pra_uji,'-'),' emisi=',IFNULL(hasil_uji_emisi,'-'),' pit=',IFNULL(hasil_uji_pit_lift,'-'),' lampu=',IFNULL(hasil_uji_lampu,'-'),' rem=',IFNULL(hasil_uji_rem,'-'),' knc=',IFNULL(hasil_uji_kuncup,'-'),' spd=',IFNULL(hasil_uji_speedo,'-'),' FINAL=',IFNULL(hasil_pengujian,'-'),' vpic=',IFNULL(pic_verifikator,'-')) FROM pengujians WHERE id='$PGID'"
  db "SELECT CONCAT('  datapengujian rows=', (SELECT COUNT(*) FROM datapengujian WHERE nouji='$NUJI'), ' fotomentah rows=', (SELECT COUNT(*) FROM fotomentah WHERE nouji='$NUJI'))"
  BP=$(curl -s -b "$JAR" -o /tmp/uat3_bap_$N.pdf -w "%{http_code}/%{size_download}" "$BASE/pengujian/$PGID/export-bap")
  echo "  BAP: $BP magic=$(head -c 5 /tmp/uat3_bap_$N.pdf)"
done

step "3. SUMMARY TABLE"
db "SELECT p.jenis_pengujian_id AS jenis, p.status_pendaftaran AS pfd, pg.hasil_pengujian AS final, k.nomor_uji FROM kendaraans k JOIN pendaftarans p ON p.kendaraan_id=k.id LEFT JOIN pengujians pg ON pg.pendaftaran_id=p.id WHERE k.nomor_mesin LIKE 'UAT-%' ORDER BY p.jenis_pengujian_id"
echo "UAT_FULL_PART1_DONE"