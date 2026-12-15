#!/bin/bash
# Fix MySQL row-size strictness + reset DB/env for clean re-deploy
echo "=== mysql version ==="
mysql -N -e 'SELECT VERSION();'
echo "=== innodb_strict_mode before ==="
mysql -N -e "SHOW GLOBAL VARIABLES LIKE 'innodb_strict_mode';"
echo "=== persist OFF in config ==="
grep -q innodb_strict_mode /etc/mysql/mysql.conf.d/mysqld.cnf || echo 'innodb_strict_mode=OFF' >> /etc/mysql/mysql.conf.d/mysqld.cnf
mysql -e 'SET GLOBAL innodb_strict_mode=OFF;'
systemctl restart mysql
sleep 2
mysql -N -e "SHOW GLOBAL VARIABLES LIKE 'innodb_strict_mode';"
echo "=== which migration failed (from deploy.log) ==="
grep -B3 'maximum row size' /root/migration/deploy.log | head -12
echo "=== reset DB + env ==="
mysql -e 'DROP DATABASE IF EXISTS sim_pkb; CREATE DATABASE sim_pkb CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;'
rm -f /var/www/simpkb/.env
echo "FIX_APPLIED"