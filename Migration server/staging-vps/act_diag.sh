#!/bin/bash
set -u
JAR=/tmp/actdiag.txt; rm -f $JAR
BASE=http://127.0.0.1
get_token() { grep -oE 'name="_token"[^>]*value="[^"]+"' | head -1 | grep -oE 'value="[^"]+"' | cut -d'"' -f2; }
PAGE=$(curl -s -c $JAR "$BASE/login"); T=$(echo "$PAGE" | get_token)
curl -s -b $JAR -c $JAR -o /dev/null -X POST "$BASE/login" --data-urlencode "_token=$T" --data-urlencode "username=uat_test" --data-urlencode "password=Uat#Migrasi2026!"
echo "=== listpengujian as uat_test (penguji, has 12.edit) ==="
curl -s -b $JAR -c $JAR -o /tmp/act_list.html -w "code=%{http_code} size=%{size_download}\n" "$BASE/listpengujian"
echo "Ubah buttons: $(grep -o 'title="Ubah"' /tmp/act_list.html | wc -l)"
echo "Lihat buttons: $(grep -o 'title="Lihat"' /tmp/act_list.html | wc -l)"
echo "Cetak buttons: $(grep -o 'title="Cetak"' /tmp/act_list.html | wc -l)"
echo "Sinkron buttons: $(grep -o 'title="Sinkron"' /tmp/act_list.html | wc -l)"
echo "=== a UAT-E2E row (hasil=2) should have Lihat+Sinkron ==="
grep -oE 'title="(Lihat|Sinkron|Ubah|Cetak)"' /tmp/act_list.html | sort | uniq -c
echo ACTDIAG_DONE
