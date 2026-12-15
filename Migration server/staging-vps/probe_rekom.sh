#!/bin/bash
# READ-ONLY probe: lastexam lookup against Kemenhub using REAL September nouji from restored DB.
# Proves the integration + shows documented success shape (status:true, code:00).
# NO insertexam is sent (that would be a real business transaction).
set -u
TOKEN='eyJpdiI6IjBsa2VTQjc0V2VrdVBMWmp1Tk8zd3c9PSIsInZhbHVlIjoid29LUTNjU0ZEbGFmejloeU1VK2cyNk9jeUxmNURlMHJaaTJ3Yi9OYStJZDE3N2xqTTlSbmowYjUrWThGdmVGeUVsbTF2M3pWVE85RXB2REZxajRCSW0wQnZSYmN4UUk3ME4vMDJPaGNlcy91dU1KUnRaaDUya0ttR01zSGhGQ0ciLCJtYWMiOiIxNTcyMWJiOTE1NzViYWJhZGI3MmEwNTcwM2JlZTllOTc0MDg0ZjYzYTE5M2EwOTY5NDU4ZmZhYmFhYjgyYWExIn0='
URL='https://ujiberkala-middle.kemenhub.go.id/api/v1/global'
echo "=== candidate real nouji (recent datapengujian) ==="
mysql -N sim_pkb -e "SELECT CONCAT(nouji,' | tgluji=',IFNULL(tgluji,'-'),' | statuspenerbitan=',IFNULL(statuspenerbitan,'-')) FROM datapengujian WHERE nouji IS NOT NULL AND nouji != '' ORDER BY tgluji DESC LIMIT 4;"
echo "=== probe each (lastexam, read-only) ==="
mysql -N sim_pkb -e "SELECT nouji FROM datapengujian WHERE nouji IS NOT NULL AND nouji != '' ORDER BY tgluji DESC LIMIT 4;" | while read -r N; do
  RESP=$(curl -s -m 40 -X POST "$URL" -H 'Content-Type: application/json' -H 'Accept: application/json' --data "{\"token\":\"$TOKEN\",\"prefix\":\"lastexam\",\"param\":{\"nouji\":\"$N\"}}")
  echo "nouji=$N"
  echo "  resp: $(echo "$RESP" | head -c 260)"
done
echo PROBE_DONE
