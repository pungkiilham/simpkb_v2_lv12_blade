#!/bin/bash
# Why is the rekom record missing from /listrekom?
set -u
echo "=== rekom pendaftaran + pengujian state ==="
mysql -N sim_pkb -e "SELECT CONCAT('pfd=', p.id, ' jenis=', p.jenis_pengujian_id, ' tgl_uji=', IFNULL(p.tanggal_uji,'NULL'), ' status=', p.status_pendaftaran) FROM pendaftarans p JOIN kendaraans k ON k.id=p.kendaraan_id WHERE k.nomor_mesin='UAT-REKOM-MES-001' ORDER BY p.created_at;"
mysql -N sim_pkb -e "SELECT CONCAT('pg=', pg.id, ' hasil=', IFNULL(pg.hasil_pengujian,'NULL'), ' pendaftaran_id=', pg.pendaftaran_id) FROM pengujians pg JOIN pendaftarans p ON p.id=pg.pendaftaran_id JOIN kendaraans k ON k.id=p.kendaraan_id WHERE k.nomor_mesin='UAT-REKOM-MES-001';"
echo "=== today server date ==="
date +%F
echo "=== /listrekom as uat_test: rows rendered? ==="
JAR=/tmp/rekdiag.txt; rm -f $JAR
BASE=http://127.0.0.1
get_token() { grep -oE 'name="_token"[^>]*value="[^"]+"' | head -1 | grep -oE 'value="[^"]+"' | cut -d'"' -f2; }
PAGE=$(curl -s -c $JAR "$BASE/login"); T=$(echo "$PAGE" | get_token)
curl -s -b $JAR -c $JAR -o /dev/null -X POST "$BASE/login" --data-urlencode "_token=$T" --data-urlencode "username=uat_test" --data-urlencode "password=Uat#Migrasi2026!"
L1=$(curl -s -b $JAR -c $JAR "$BASE/listrekom")
echo "default view: data-id buttons = $(echo "$L1" | grep -c 'data-id=')"
echo "$L1" | grep -oE 'data-id="[0-9a-f-]+"' | head -5
L2=$(curl -s -b $JAR -c $JAR "$BASE/listrekom?search=UAT-REKOM")
echo "search view: data-id buttons = $(echo "$L2" | grep -c 'data-id=')"
echo "$L2" | grep -oE 'data-id="[0-9a-f-]+"' | head -5
echo "empty-state text present: $(echo "$L2" | grep -ciE 'tidak ada|kosong|no data')"
echo "=== Constant::REKOM value ==="
cd /var/www/simpkb && php -r "require 'vendor/autoload.php'; \$app=require 'bootstrap/app.php'; \$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); echo App\Models\Constant::REKOM, PHP_EOL;"
echo REKDIAG_DONE
