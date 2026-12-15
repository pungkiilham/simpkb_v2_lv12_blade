# Deployment Checklist - SIM-PKB

## Required PHP Extensions

Aplikasi SIM-PKB memerlukan extension berikut:

### ✅ Critical Extensions
- **GD** - Image processing (compress foto pengujian) - **WAJIB**
- **PDO** - Database connection
- **mbstring** - String handling
- **openssl** - Encryption
- **fileinfo** - File type detection

### ✅ Recommended Extensions
- **curl** - HTTP requests
- **zip** - Compression
- **xml** - XML processing

## Installation Commands

### Ubuntu/Debian
```bash
# Install semua extension yang dibutuhkan
sudo apt-get update
sudo apt-get install -y \
    php8.2-gd \
    php8.2-pdo \
    php8.2-mysql \
    php8.2-mbstring \
    php8.2-xml \
    php8.2-curl \
    php8.2-zip

# Restart PHP service
sudo systemctl restart php8.2-fpm
# atau jika pakai Apache:
sudo systemctl restart apache2
```

### CentOS/RHEL
```bash
sudo yum install -y \
    php-gd \
    php-pdo \
    php-mysqlnd \
    php-mbstring \
    php-xml \
    php-curl \
    php-zip

sudo systemctl restart php-fpm
```

### Checking Extensions
1. Upload file `public/check-extensions.php` ke server
2. Akses: `http://your-domain.com/check-extensions.php`
3. Pastikan semua extension status "✓ Installed"

## Common Issues

### Error: "Call to undefined function imagecreatefromjpeg()"
**Cause:** GD extension tidak terinstall atau tidak aktif
**Fix:** Install php-gd sesuai petunjuk di atas

### Verify After Installation
```bash
php -m | grep gd
# Output seharusnya: gd
```

## Docker Configuration (if applicable)
Jika menggunakan Docker, tambahkan di Dockerfile:
```dockerfile
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) gd pdo pdo_mysql
```

## Verifikasi Local vs Production
- **Local (working):** Extensions sudah terinstall
- **Production (error):** GD extension missing ❌

**Action Required:** Install GD extension di production server
