#!/bin/bash
# PHP 8.4 install attempt v2 — with PPA diagnostics, conditional install
export DEBIAN_FRONTEND=noninteractive
echo "=== sources entries (ondrej/php) ==="
grep -rE 'ondrej' /etc/apt/sources.list.d/ 2>/dev/null | head -5 || echo "NONE FOUND"
echo "=== apt-get update (errors/PPA lines only) ==="
apt-get update 2>&1 | grep -iE 'ondrej|^E:|^W:|err|fail' | head -12
echo "=== policy php8.4-fpm ==="
apt-cache policy php8.4-fpm 2>/dev/null | head -4
if apt-cache policy php8.4-fpm 2>/dev/null | grep -q 'Candidate:'; then
  echo "=== php8.4 AVAILABLE - installing ==="
  apt-get install -y php8.4-fpm php8.4-cli php8.4-mbstring php8.4-xml php8.4-curl php8.4-zip php8.4-mysql php8.4-gd php8.4-bcmath php8.4-intl php8.4-sqlite3 || { echo "INSTALL_FAILED"; exit 3; }
  update-alternatives --set php /usr/bin/php8.4
  php -v | head -1
  systemctl disable --now php8.5-fpm 2>/dev/null || true
  systemctl enable --now php8.4-fpm
  sleep 1
  ls /run/php/
  echo "PHP84_DONE"
else
  echo "PHP84_STILL_UNAVAILABLE"
fi