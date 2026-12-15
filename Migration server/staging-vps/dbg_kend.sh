#!/bin/bash
echo "=== UAT-E2E kendaraan rows ==="
mysql -N sim_pkb -e "SELECT COUNT(*) FROM kendaraans WHERE nomor_mesin LIKE 'UAT-E2E-%';"
echo "=== recent laravel log (validation/CSRF/exception) ==="
tail -40 /var/www/simpkb/storage/logs/laravel.log | grep -iE 'ERROR|WARN|token|valid|UAT-E2E' | tail -8 | cut -c1-300
echo "=== dashboard has csrf token? (fresh login + grep) ==="
JAR=/tmp/dbg.txt; rm -f $JAR
PAGE=$(curl -s -c $JAR http://127.0.0.1/login)
T=$(echo "$PAGE" | grep -oE 'name="_token"[^>]*value="[^"]+"' | head -1 | grep -oE 'value="[^"]+"' | cut -d'"' -f2)
curl -s -b $JAR -c $JAR -o /dev/null -X POST http://127.0.0.1/login --data-urlencode "_token=$T" --data-urlencode "username=uat_test" --data-urlencode "password=Uat#Migrasi2026!"
DASH=$(curl -s -b $JAR -c $JAR http://127.0.0.1/dashboard)
echo "meta csrf: $(echo "$DASH" | grep -c 'name="csrf-token"')"
echo "input _token: $(echo "$DASH" | grep -c 'name="_token"')"
echo "=== manual POST /kendaraan with that session (full fields) ==="
T2=$(echo "$DASH" | grep -oE 'name="_token"[^>]*value="[^"]+"' | head -1 | grep -oE 'value="[^"]+"' | cut -d'"' -f2)
R=$(curl -s -b $JAR -c $JAR -o /tmp/dbg_k.txt -w "%{http_code} redirect=%{redirect_url}" -X POST http://127.0.0.1/kendaraan \
  --data-urlencode "_token=$T2" \
  --data-urlencode "nomor_uji=UAT-E2E-UJI-099" --data-urlencode "nomor_kendaraan=UAT-E2E-099" \
  --data-urlencode "nama_pemilik=DBG PEMILIK" --data-urlencode "nomor_rangka=UAT-E2E-RNG-099" \
  --data-urlencode "nomor_mesin=UAT-E2E-MES-099" --data-urlencode "tanggal_mati_uji=2027-12-31" \
  --data-urlencode "tanggal_stnk=2026-01-15" --data-urlencode "kelasjalan_id=1" --data-urlencode "fuel_id=1" \
  --data-urlencode "vehicle_brand_id=1" --data-urlencode "vehicle_type_id=1" --data-urlencode "vehicle_varian_type_id=24" \
  --data-urlencode "vehicle_varian_id=14" --data-urlencode "vehicle_sub_id=1" --data-urlencode "kabupaten=Kota Batu" \
  --data-urlencode "jbb=0" --data-urlencode "muatan_sumbu_terberat=0" --data-urlencode "tempat_duduk=2" \
  --data-urlencode "daya_angkut_barang=0" --data-urlencode "mst=0" --data-urlencode "daya_mesin=0" \
  --data-urlencode "dimensi_panjang=4000" --data-urlencode "dimensi_lebar=1800" --data-urlencode "dimensi_tinggi=2000" \
  --data-urlencode "bak_panjang=0" --data-urlencode "bak_lebar=0" --data-urlencode "bak_tinggi=0" \
  --data-urlencode "roh=0" --data-urlencode "foh=0" --data-urlencode "jarak_terendah=150" \
  --data-urlencode "jumlah_sumbu=2" --data-urlencode "konfigurasi_sumbu_1=2" --data-urlencode "berat_sumbu_1=1000" \
  --data-urlencode "pemakaian_sumbu_1=DEPAN" --data-urlencode "daya_sumbu_1=2500" \
  --data-urlencode "merk=UATMERK" --data-urlencode "tipe=UATTIPE" --data-urlencode "jenis_pemilik_id=1" \
  --data-urlencode "jenis_identitas=KTP" --data-urlencode "nomor_identitas=3579000000000099" \
  --data-urlencode "alamat_pemilik=JL DBG NO 99" --data-urlencode "kelurahan=DBG" --data-urlencode "kecamatan=DBG" \
  --data-urlencode "provinsi=JAWA TIMUR" --data-urlencode "tahun=2026" --data-urlencode "nomor_wa=081234567899" --data-urlencode "status=Aktif")
echo "POST result: $R"
mysql -N sim_pkb -e "SELECT COUNT(*) FROM kendaraans WHERE nomor_mesin='UAT-E2E-MES-099';"
echo "=== errors in response body (if any) ==="
grep -oE 'error[^<]{0,120}|has been taken|required[^<]{0,60}' /tmp/dbg_k.txt | head -5
echo DBG_DONE
