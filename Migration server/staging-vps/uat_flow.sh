#!/bin/bash
# UAT v2 - end-to-end pengujian flow (run on VPS). Sources /tmp/uat_env.sh
set -u
source /tmp/uat_env.sh
BASE=http://127.0.0.1
JAR=/tmp/uat_cookies.txt
rm -f "$JAR"

step() { echo; echo "=== $1 ==="; }
get_token() { grep -oE 'name="_token"[^>]*value="[^"]+"' | head -1 | grep -oE 'value="[^"]+"' | cut -d'"' -f2; }

step "1. LOGIN"
PAGE=$(curl -s -c "$JAR" "$BASE/login")
TOKEN=$(echo "$PAGE" | get_token)
echo "token: ${TOKEN:0:12}... (page ${#PAGE} bytes)"
RESP=$(curl -s -b "$JAR" -c "$JAR" -o /tmp/uat_login_resp.html -w "%{http_code}" -X POST "$BASE/login" --data-urlencode "_token=$TOKEN" --data-urlencode "username=uat_test" --data-urlencode "password=$UAT_PW")
echo "login -> HTTP $RESP : $(head -c 120 /tmp/uat_login_resp.html)"

step "2. KEY PAGES (incl. fixed laporanpelayanan)"
for p in /dashboard /listpengujian /laporanpelayanan /laporanpelayanan/export; do
  code=$(curl -s -b "$JAR" -o /dev/null -w "%{http_code}" "$BASE$p")
  printf "  %-28s %s\n" "$p" "$code"
done

step "3. CREATE PENDAFTARAN (status=diterima -> auto pengujian)"
FORM=$(curl -s -b "$JAR" -c "$JAR" "$BASE/newpendaftaran")
T2=$(echo "$FORM" | get_token); [ -z "$T2" ] && T2="$TOKEN"
RESP2=$(curl -s -b "$JAR" -c "$JAR" -o /tmp/uat_pfd_resp.txt -w "%{http_code}|%{redirect_url}" -X POST "$BASE/newpendaftaran" \
  --data-urlencode "_token=$T2" \
  --data-urlencode "nama_pemilik=UAT TEST MIGRASI 2026" \
  --data-urlencode "nomor_polisi=Z9999UAT" \
  --data-urlencode "nomor_mesin=UAT-MESIN-20261215" \
  --data-urlencode "nomor_whatsapp=081234567890" \
  --data-urlencode "alamat_pemilik=JL. UAT NO. 1" \
  --data-urlencode "jenis_layanan=$JENIS_ID" \
  --data-urlencode "status_pendaftaran=diterima" \
  --data-urlencode "tanggal_mati_uji=2027-12-31")
echo "POST -> $RESP2"
echo "body: $(head -c 300 /tmp/uat_pfd_resp.txt)"

step "4. VERIFY E2E RECORDS (kendaraan / pendaftaran / queue / pengujian)"
mysql sim_pkb -e "SELECT k.id AS kendaraan_id, k.nomor_kendaraan, p.id AS pendaftaran_id, p.status_pendaftaran AS pfd_status, q.queue_number, q.is_active AS queue_active FROM kendaraans k LEFT JOIN pendaftarans p ON p.kendaraan_id=k.id LEFT JOIN queues q ON q.pendaftaran_id=p.id WHERE k.nomor_mesin='UAT-MESIN-20261215'\G" 2>/dev/null || \
mysql -N sim_pkb -e "SELECT k.id, k.nomor_kendaraan, p.id, p.status_pendaftaran, q.queue_number FROM kendaraans k LEFT JOIN pendaftarans p ON p.kendaraan_id=k.id LEFT JOIN queues q ON q.pendaftaran_id=p.id WHERE k.nomor_mesin='UAT-MESIN-20261215';"
PGID=$(mysql -N sim_pkb -e "SELECT p.id FROM pendaftarans p JOIN kendaraans k ON k.id=p.kendaraan_id WHERE k.nomor_mesin='UAT-MESIN-20261215' ORDER BY p.created_at DESC LIMIT 1;")
PENGID=$(mysql -N sim_pkb -e "SELECT id FROM pengujians WHERE pendaftaran_id='$PGID' ORDER BY created_at DESC LIMIT 1;")
echo "pendaftaran_id: $PGID"
echo "pengujian_id:   $PENGID"

step "5. WRITE PATH: POST pra-uji ke pengujian test"
if [ -n "$PENGID" ]; then
  T3=$(curl -s -b "$JAR" -c "$JAR" "$BASE/dashboard" | get_token)
  curl -s -b "$JAR" -X POST "$BASE/pengujian/$PENGID/prauji" -H "X-CSRF-TOKEN: $T3" --data-urlencode "_token=$T3" --data-urlencode "hasil_pra_uji=LULUS" -w "\n  HTTP %{http_code}\n" | head -c 300
  echo "  DB check: $(mysql -N sim_pkb -e "SELECT CONCAT('hasil_pra_uji=', hasil_pra_uji, ' pic=', IFNULL(pic_pra_uji,'NULL')) FROM pengujians WHERE id='$PENGID';")"
  step "6. SHOW PAGE pengujian test"
  curl -s -b "$JAR" -o /dev/null -w "  HTTP %{http_code}\n" "$BASE/pengujian/$PENGID"
else
  echo "  SKIP - no pengujian created"
fi

step "7. BAP PDF (real Sept data, $BAP_ID)"
curl -s -b "$JAR" -o /tmp/uat_bap.pdf -w "  HTTP %{http_code}, %{content_type}, %{size_download} bytes\n" "$BASE/pengujian/$BAP_ID/export-bap"
echo "  magic: $(head -c 5 /tmp/uat_bap.pdf)"

step "8. KARTU INDUK PDF ($KARTU_ID)"
curl -s -b "$JAR" -o /tmp/uat_kartu.pdf -w "  HTTP %{http_code}, %{content_type}, %{size_download} bytes\n" "$BASE/kendaraan/$KARTU_ID/export-pdf"
echo "  magic: $(head -c 5 /tmp/uat_kartu.pdf)"

echo
echo "UAT_FLOW_V2_DONE"