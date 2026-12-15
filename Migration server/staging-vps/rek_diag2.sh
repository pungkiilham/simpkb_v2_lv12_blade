#!/bin/bash
set -u
JAR=/tmp/rekdiag2.txt; rm -f $JAR
BASE=http://127.0.0.1
get_token() { grep -oE 'name="_token"[^>]*value="[^"]+"' | head -1 | grep -oE 'value="[^"]+"' | cut -d'"' -f2; }
PAGE=$(curl -s -c $JAR "$BASE/login"); T=$(echo "$PAGE" | get_token)
curl -s -b $JAR -c $JAR -o /dev/null -X POST "$BASE/login" --data-urlencode "_token=$T" --data-urlencode "username=uat_test" --data-urlencode "password=Uat#Migrasi2026!"
echo "=== HTTP code + size ==="
curl -s -b $JAR -c $JAR -o /tmp/rek_page.html -w "code=%{http_code} size=%{size_download}\n" "$BASE/listrekom"
echo "=== markers in body ==="
grep -c 'rekomModal' /tmp/rek_page.html
grep -c '<table' /tmp/rek_page.html
grep -oE '<title>[^<]*' /tmp/rek_page.html | head -1
grep -oiE 'whoops|exception|error|403|forbidden|not authorized' /tmp/rek_page.html | sort | uniq -c | head -5
echo "=== last error in laravel.log ==="
grep -E 'production.ERROR' /var/www/simpkb/storage/logs/laravel.log | tail -2 | cut -c1-400
echo "=== menu privilege check: does uat_test role see rekom menu? ==="
mysql -N sim_pkb -e "SELECT u.role_id, r.name FROM users u JOIN roles r ON r.id=u.role_id WHERE u.username='uat_test';"
mysql -N sim_pkb -e "SHOW TABLES LIKE '%privilege%'; SHOW TABLES LIKE '%menu%';"
echo REKDIAG2_DONE
