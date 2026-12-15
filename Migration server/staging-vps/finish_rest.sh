#!/bin/bash
# Finish: cron entries (schedule ON HOLD commented, backup active) + smoke test
# NOTE: no set -e here; run everything and report
echo "=== current crontab ==="
crontab -l 2>/dev/null || echo "(none)"
echo "=== install schedule cron (commented / on hold) ==="
{ crontab -l 2>/dev/null | grep -v 'artisan schedule:run'; echo "# ON HOLD until go-live: * * * * * cd /var/www/simpkb && php artisan schedule:run >> /dev/null 2>&1"; } | crontab -
echo "=== install backup cron (daily 02:30 WIB) ==="
{ crontab -l 2>/dev/null | grep -v 'setup_backup.sh'; echo "30 2 * * * bash /root/migration/setup_backup.sh"; } | crontab -
echo "=== final crontab ==="
crontab -l
echo "=== smoke test ==="
curl -s -o /dev/null -w "HTTP %{http_code} from http://127.0.0.1/\n" http://127.0.0.1/ || true
echo "=== supervisor ==="
supervisorctl status 2>&1 || true
echo "=== artisan sanity (as www-data) ==="
su -s /bin/bash www-data -c 'cd /var/www/simpkb && php artisan --version' 2>&1 | tail -1
echo FINISH_REST_DONE