<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="360" alt="Laravel Logo"></a></p>

## SIM-PKB — Development & Deployment Guide

This repository contains the SIM-PKB web application (Laravel). The sections below describe how to run the project locally for development and how to deploy it on an Ubuntu server with Nginx + PHP-FPM.

For more framework details refer to the official Laravel docs: https://laravel.com/docs

## Local development (quick start)

Requirements

-   PHP 8.2+ (adjust versions below if you use a different PHP minor)
-   Composer
-   Node.js 18+ and npm (or pnpm/yarn)
-   Database: Sqlite (easy local), MySQL, or PostgreSQL

Steps

1. Clone repository and enter directory

```bash
git clone <repo-url> simpkb
cd simpkb
```

2. Install PHP dependencies

```bash
composer install --prefer-dist --no-interaction
```

3. Copy environment and generate app key

```bash
cp .env.example .env
php artisan key:generate
```

4. (Sqlite) Create local sqlite file and configure `.env` if you want sqlite

```bash
touch database/database.sqlite
# then set DB_CONNECTION=sqlite in .env (or configure MySQL/Postgres as needed)
```

5. Run migrations and seeders

```bash
php artisan migrate --seed
```

6. Install frontend dependencies and build assets (development)

```bash
npm install
npm run dev   # or `npm run build` for production build
```

7. Link storage and run the dev server

```bash
php artisan storage:link
php artisan serve --host=127.0.0.1 --port=8000
```

The app should now be available at http://127.0.0.1:8000

Notes

-   If you use MySQL/Postgres, update `.env` DB\_\* variables and create the database before running migrations.
-   If you run into permission errors, ensure directories `storage` and `bootstrap/cache` are writable by your user.

## Production deployment on Ubuntu (Nginx + PHP-FPM)

This covers a minimal, repeatable deployment flow for Ubuntu 22.04+ (adjust PHP package names if you use a different PHP version).

1. Install system packages (run as root or via sudo)

```bash
apt update
apt install -y git curl unzip nginx build-essential
# Install PHP and extensions (adjust php8.2 to your installed version)
apt install -y php8.2-fpm php8.2-cli php8.2-mbstring php8.2-xml php8.2-bcmath php8.2-zip php8.2-mysql php8.2-sqlite3 php8.2-gd php8.2-curl
# Install Composer (if not already available)
curl -sS https://getcomposer.org/installer | php
mv composer.phar /usr/local/bin/composer

# (Optional) Install Node.js + npm if you will build assets on the server
curl -fsSL https://deb.nodesource.com/setup_18.x | bash -
apt install -y nodejs npm
```

2. Clone the app and install PHP deps

```bash
cd /var/www
git clone <repo-url> simpkb
cd simpkb
composer install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate
php artisan storage:link
```

3. Configure environment and DB

-   Edit `./.env` to set `APP_ENV=production`, `APP_DEBUG=false`, database credentials, mail, and other services.
-   Run migrations and (optionally) seed data:

```bash
php artisan migrate --force
php artisan db:seed --force   # only if you want seeded data
```

4. Build frontend assets for production (on server or CI)

```bash
npm ci
npm run build
```

5. Set file permissions

```bash
chown -R www-data:www-data /var/www/simpkb
chmod -R 775 /var/www/simpkb/storage /var/www/simpkb/bootstrap/cache
```

6. Nginx site configuration

Create `/etc/nginx/sites-available/simpkb` with the following content (adjust `server_name` and paths):

```nginx
server {
	listen 80;
	server_name example.com www.example.com;

	root /var/www/simpkb/public;
	index index.php index.html;

	add_header X-Frame-Options "SAMEORIGIN";
	add_header X-Content-Type-Options "nosniff";

	location / {
		try_files $uri $uri/ /index.php?$query_string;
	}

	location ~ \.php$ {
		include snippets/fastcgi-php.conf;
		fastcgi_pass unix:/run/php/php8.2-fpm.sock; # adjust PHP version
		fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
		include fastcgi_params;
	}

	location ~ /\.ht {
		deny all;
	}

	access_log /var/log/nginx/simpkb.access.log;
	error_log  /var/log/nginx/simpkb.error.log;
}
```

Enable site and reload Nginx:

```bash
ln -s /etc/nginx/sites-available/simpkb /etc/nginx/sites-enabled/
nginx -t && systemctl reload nginx
systemctl restart php8.2-fpm
```

7. Background workers (optional)

-   If you use Laravel queues, manage workers with supervisor or systemd. Example supervisor conf (/etc/supervisor/conf.d/simpkb-worker.conf):

```ini
[program:simpkb-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/simpkb/artisan queue:work --sleep=3 --tries=3 --timeout=90
autostart=true
autorestart=true
user=www-data
numprocs=1
redirect_stderr=true
stdout_logfile=/var/log/simpkb-worker.log
```

Then reload supervisor:

```bash
supervisorctl reread
supervisorctl update
supervisorctl start simpkb-worker:*
```

## Useful commands

-   Run migrations: `php artisan migrate` (add `--force` on production)
-   Create symbolic storage link: `php artisan storage:link`
-   Clear caches: `php artisan route:clear && php artisan config:clear && php artisan cache:clear`
-   Generate key: `php artisan key:generate`

## Troubleshooting

-   500 or permissions errors: ensure `storage` and `bootstrap/cache` are writable and owned by the web user (`www-data`).
-   PHP version mismatch: confirm `fastcgi_pass` socket path matches installed PHP-FPM version (e.g. `/run/php/php8.1-fpm.sock` or `/run/php/php8.2-fpm.sock`).
-   Migration errors "table already exists": we made many migrations idempotent; if you still hit errors, inspect the failing migration and the database schema.

If you want, I can:

-   run a quick static/syntax check across modified files,
-   or apply the migration we added earlier and report the output (`php artisan migrate`).

---

If you'd like the README shortened or translated (Indonesian), tell me which parts to prioritize and I will adjust it.
