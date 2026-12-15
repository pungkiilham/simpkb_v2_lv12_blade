#!/bin/bash
echo "=== all roles: name + menu12.edit + menu15.edit ==="
mysql -N sim_pkb -e "SELECT CONCAT(id,' | ',name,' | 12.edit=',IFNULL(JSON_UNQUOTE(JSON_EXTRACT(privileges,'$.\"12\".edit')),'-'),' | 15.edit=',IFNULL(JSON_UNQUOTE(JSON_EXTRACT(privileges,'$.\"15\".edit')),'-')) FROM roles ORDER BY id;"
echo "=== users per role ==="
mysql -N sim_pkb -e "SELECT CONCAT(r.name,' (',r.id,'): ',GROUP_CONCAT(u.username ORDER BY u.id)) FROM users u JOIN roles r ON r.id=u.role_id GROUP BY r.id, r.name;"
echo "=== hasil=3 (Berlangsung) rows count ==="
mysql -N sim_pkb -e "SELECT COUNT(*) FROM pengujians WHERE hasil_pengujian=3;"
echo ROLEPRIV_DONE
