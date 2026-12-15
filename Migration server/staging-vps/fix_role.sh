#!/bin/bash
# Switch uat_test to penguji role (edit page requires vendor/verifikator/penguji, NOT superadmin)
mysql sim_pkb -e "UPDATE users u SET u.role_id=(SELECT r.id FROM (SELECT id,name FROM roles) r WHERE LOWER(r.name)='penguji' LIMIT 1) WHERE u.username='uat_test';"
mysql -N sim_pkb -e "SELECT u.username, r.name FROM users u JOIN roles r ON r.id=u.role_id WHERE u.username='uat_test';"
echo ROLE_DONE
