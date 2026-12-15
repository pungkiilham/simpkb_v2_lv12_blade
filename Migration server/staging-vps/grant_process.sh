#!/bin/bash
echo "=== grant PROCESS to simpkb (removes mysqldump tablespace warning) ==="
mysql -e "GRANT PROCESS ON *.* TO 'simpkb'@'localhost'; FLUSH PRIVILEGES;"
mysql -N -e "SHOW GRANTS FOR 'simpkb'@'localhost';" | head -3
echo "=== re-run backup to verify clean ==="
rm -f /var/backups/simpkb/simpkb_*.sql.gz
bash /root/migration/setup_backup.sh && echo BACKUP_SCRIPT_EXIT_OK
tail -2 /var/log/simpkb-backup.log
ls -la /var/backups/simpkb/
echo GRANT_DONE