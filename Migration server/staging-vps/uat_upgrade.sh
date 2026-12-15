#!/bin/bash
# Upgrade types 2-10: complete kendaraan (prod-realistic) + re-link + re-verifikasi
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
KLSJ=$(db "SELECT kelasjalan_id FROM DataKlsJln ORDER BY 1 LIMIT 1")
FUEL=$(db "SELECT fuel_id FROM DataFuel ORDER BY 1 LIMIT 1")
BRAND=$(db "SELECT vehicle_brand_id FROM DataBrand ORDER BY 1 LIMIT 1")
VTYPE=$(db "SELECT vehicle_type_id FROM DataVehicleType ORDER BY 1 LIMIT 1")
VTY=$(db "SELECT vehicle_varian_type_id FROM DataVarianType ORDER BY 1 LIMIT 1")
VAR=$(db "SELECT vehicle_varian_id FROM VarianData ORDER BY 1 LIMIT 1")
SUB=$(db "SELECT vehicle_sub_id FROM DataSubVehicle ORDER BY 1 LIMIT 1")
echo "unique idx on kendaraans:"
db "SHOW INDEX FROM kendaraans" | awk -F'\t' '{if ($3=="0") print $5}' | sort -u

for N in 2 3 4 5 6 7 8 9 10; do
  MARK="UAT-T$N-MESIN"; MARK2="UAT-T$N-MESIN2"; PLATE="UAT000$N"; NUJI="UAT-UJI-00$N"
  PFID=$(db "SELECT p.id FROM pendaftarans p JOIN kendaraans k ON k.id=p.kendaraan_id WHERE k.nomor_mesin='$MARK' ORDER BY p.created_at DESC LIMIT 1")
  PGID=$(db "SELECT id FROM pengujians WHERE pendaftaran_id='$PFID' LIMIT 1")
  if [ -z "$PFID" ]; then echo "TYPE $N: no pendaftaran - skip"; continue; fi
  RC=$(curl -s -b "$JAR" -c "$JAR" -o /tmp/u3_k$N.txt -w "%{http_code}" -X POST "$BASE/kendaraan" \
    --data-urlencode "_token=$T" --data-urlencode "nomor_uji=$NUJI" --data-urlencode "nomor_kendaraan=$PLATE" \
    --data-urlencode "nama_pemilik=UAT PEMILIK TIPE $N" --data-urlencode "nomor_rangka=UAT-RANGKA-00$N" \
    --data-urlencode "nomor_mesin=$MARK2" --data-urlencode "tanggal_mati_uji=2027-12-31" \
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
    --data-urlencode "jenis_identitas=KTP" --data-urlencode "nomor_identitas=3579000000000$N" \
    --data-urlencode "alamat_pemilik=JL UAT NO $N" --data-urlencode "kelurahan=UAT" --data-urlencode "kecamatan=UAT" \
    --data-urlencode "provinsi=JAWA TIMUR" --data-urlencode "tahun=2026" --data-urlencode "nomor_wa=0812345678$N" --data-urlencode "status=Aktif")
  KID2=$(db "SELECT id FROM kendaraans WHERE nomor_uji='$NUJI' AND nomor_mesin='$MARK2' LIMIT 1")
  echo "TYPE $N: create_http=$RC kid2=${KID2:0:8}"
  if [ -z "$KID2" ]; then head -c 150 /tmp/u3_k$N.txt; echo; continue; fi
  db "UPDATE pendaftarans SET kendaraan_id='$KID2' WHERE id='$PFID'"
  db "UPDATE pengujians SET kendaraan_id='$KID2' WHERE id='$PGID'"
  db "DELETE FROM kendaraans WHERE nomor_mesin='$MARK'"
  V=$(curl -s -b "$JAR" -X POST "$BASE/pengujian/$PGID/verifikasi" --data-urlencode "_token=$T" -w "|%{http_code}" | head -c 150)
  echo "  verifikasi: $V"
  db "SELECT CONCAT('  FINAL=', IFNULL(hasil_pengujian,'-'), ' vpic=', IFNULL(pic_verifikator,'-'), ' dpidx=', IFNULL(data_pengujian_idx,'-')) FROM pengujians WHERE id='$PGID'"
  db "SELECT CONCAT('  datapengujian=', (SELECT COUNT(*) FROM datapengujian WHERE nouji='$NUJI'), ' fotomentah=', (SELECT COUNT(*) FROM fotomentah WHERE nouji='$NUJI'))"
  BP=$(curl -s -b "$JAR" -o /tmp/uat3_bap_$N.pdf -w "%{http_code}/%{size_download}" "$BASE/pengujian/$PGID/export-bap")
  echo "  BAP: $BP magic=$(head -c 5 /tmp/uat3_bap_$N.pdf)"
done
echo UPGRADE_DONE