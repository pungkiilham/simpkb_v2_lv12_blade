#!/bin/bash
# SIM PKB - New VPS Phase 2: LEMP stack install
# Target: Ubuntu 26.04, 2 vCPU, 2GB RAM + 2GB swap
set -e
export DEBIAN_FRONTEND=noninteractive

echo "=== [1/6] Web server + MySQL + tools ==="
apt-get install -y nginx mysql-server unzip git curl gnupg ca-certificates
nginx -v
mysql --version

echo "=== [2/6] PHP-FPM + extensions ==="
apt-cache policy php-fpm 2>/dev/null | head -3
apt-get install -y php-fpm php-cli php-mbstring php-xml php-curl php-zip php-mysql php-gd php-bcmath php-intl php-sqlite3 php-bz2
php -v | head -1
php -m | grep -Ei 'gd|mbstring|xml|curl|zip|mysqlnd|pdo_mysql|bcmath|intl' | sort

echo "=== [3/6] Composer ==="
curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
composer --version

echo "=== [4/6] Node.js (for Vite build) ==="
apt-cache policy nodejs 2>/dev/null | head -3
apt-get install -y nodejs npm
node -v
npm -v

echo "=== [5/6] Firewall + fail2ban ==="
apt-get install -y ufw fail2ban
ufw allow OpenSSH
ufw allow 'Nginx Full'
ufw --force enable
ufw status numbered
systemctl enable --now fail2ban

echo "=== [6/6] App directory + MySQL check ==="
mkdir -p /var/www/simpkb
mysql -e "SELECT VERSION() AS mysql_version;"
systemctl is-active nginx mysql
free -h
df -h /
echo "PHASE2_DONE"