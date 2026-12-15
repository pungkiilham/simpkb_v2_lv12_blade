#!/bin/bash
# Chained: install PHP 8.4 -> re-run full deploy
sed -i 's/\r$//' /root/install_php84.sh /root/migration/deploy_simpkb.sh 2>/dev/null || true
bash /root/install_php84.sh > /root/migration/php84_install.log 2>&1
IE=$?
echo "INSTALL_EXIT=$IE"
tail -14 /root/migration/php84_install.log
if [ $IE -ne 0 ]; then
  echo "PHP84 INSTALL FAILED - deploy not started"
  exit 1
fi
bash /root/migration/deploy_simpkb.sh > /root/migration/deploy.log 2>&1
DE=$?
echo "DEPLOY_EXIT=$DE"
echo "===DEPLOY_TAIL==="
tail -55 /root/migration/deploy.log