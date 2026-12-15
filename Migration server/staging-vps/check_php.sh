#!/bin/bash
echo "=== php-fpm packages in default repos ==="
apt-cache search --names-only 'php-fpm' | sort
apt-cache search --names-only 'php8' | grep -E 'fpm|common' | sort | head -10
echo "=== policy php8.4-fpm / php8.3-fpm ==="
apt-cache policy php8.4-fpm php8.3-fpm 2>/dev/null | head -12
echo "=== ondrej PPA: resolute (26.04) available? ==="
curl -s -o /dev/null -w 'resolute: %{http_code}\n' --max-time 15 https://ppa.launchpadcontent.net/ondrej/php/ubuntu/dists/resolute/Release
curl -s -o /dev/null -w 'noble:    %{http_code}\n' --max-time 15 https://ppa.launchpadcontent.net/ondrej/php/ubuntu/dists/noble/Release
echo "=== currently installed php pkgs ==="
dpkg -l | awk '/^ii/ && $2 ~ /^php[0-9]/ {print $2, $3}'
echo "=== php alternatives ==="
update-alternatives --list php 2>/dev/null
echo "CHECK_PHP_DONE"