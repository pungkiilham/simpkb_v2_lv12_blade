#!/bin/bash
# VPS state check after interrupted setup
echo "=== UPTIME ==="; uptime
echo "=== SERVICES ==="
for s in nginx mysql fail2ban supervisor; do
  printf '%-12s %s\n' "$s" "$(systemctl is-active "$s" 2>/dev/null)"
done
echo "=== PHP FPM SOCKETS ==="; ls /run/php/ 2>/dev/null || echo "no /run/php yet"
echo "=== BINARIES ==="
for b in nginx mysql php composer node npm unzip git tar python3; do
  p=$(command -v "$b" 2>/dev/null); printf '%-10s %s\n' "$b" "${p:-MISSING}"
done
php -v 2>/dev/null | head -1
node -v 2>/dev/null
echo "=== MEM/SWAP ==="; free -h | head -3
echo "=== UFW ==="; ufw status 2>/dev/null | head -8
echo "=== MIGRATION DIR ==="; ls -la /root/migration/ 2>/dev/null
echo "=== APP DIR ==="; ls /var/www/simpkb 2>/dev/null | head -5 || echo "empty/missing"
echo "=== DATABASES ==="; mysql -e "SHOW DATABASES;" 2>&1 | head -8
echo "=== PHP MODULES ==="; php -m 2>/dev/null | grep -Ei '^(gd|mbstring|xml|curl|zip|mysqlnd|pdo_mysql|bcmath|intl|sqlite3|bz2)$' | sort | tr '\n' ' '; echo
echo "=== COMPOSER ==="; composer --version 2>/dev/null | head -1
echo "=== DISK ==="; df -h / | tail -1