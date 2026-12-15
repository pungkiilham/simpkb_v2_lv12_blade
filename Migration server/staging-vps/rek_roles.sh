#!/bin/bash
echo "=== role_menu schema ==="
mysql -N sim_pkb -e "DESCRIBE role_menu;"
echo "=== menu 15 identity ==="
mysql -N sim_pkb -e "SELECT * FROM ms_menu WHERE id=15;" 2>/dev/null || mysql -N sim_pkb -e "SELECT * FROM menus WHERE id=15;"
echo "=== roles with menu 15 ==="
mysql -N sim_pkb -e "SELECT rm.role_id, r.name FROM role_menu rm JOIN roles r ON r.id=rm.role_id WHERE rm.menu_id=15;"
echo "=== all menus of role penguji(2) vs verifikator vs admin ==="
for RID in 2 3 4; do
  echo "-- role $RID: $(mysql -N sim_pkb -e "SELECT name FROM roles WHERE id=$RID")"
  mysql -N sim_pkb -e "SELECT GROUP_CONCAT(menu_id ORDER BY menu_id) FROM role_menu WHERE role_id=$RID;"
done
echo ROLEMENU_DONE
