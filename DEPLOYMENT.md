# Deployment Guide - Artha Global Manpower Website

Panduan lengkap untuk deployment website ke VPS production.

## 📋 Pre-Deployment Checklist

### ✅ 1. Environment Configuration

**File `.env` untuk production harus di-set dengan benar:**

```env
APP_NAME="Artha Global Manpower"
APP_ENV=production
APP_KEY=base64:YOUR_APP_KEY_HERE
APP_DEBUG=false
APP_URL=https://yourdomain.com

# Database Configuration
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_user
DB_PASSWORD=your_secure_password

# Session Configuration
SESSION_DRIVER=database
SESSION_LIFETIME=120

# Cache Configuration
CACHE_DRIVER=file
QUEUE_CONNECTION=sync

# Mail Configuration (jika diperlukan)
MAIL_MAILER=smtp
MAIL_HOST=your_smtp_host
MAIL_PORT=587
MAIL_USERNAME=your_email
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yourdomain.com
MAIL_FROM_NAME="${APP_NAME}"

# Logging
LOG_CHANNEL=daily
LOG_LEVEL=error
```

### ✅ 2. Security Settings

- [x] `APP_DEBUG=false` (WAJIB untuk production)
- [x] `APP_ENV=production`
- [x] `APP_KEY` sudah di-generate
- [x] Database credentials aman
- [x] Tidak ada hardcoded credentials di code

### ✅ 3. Asset Build

Pastikan assets sudah di-build:
```bash
npm run build
```

File yang harus ada:
- `public/build/manifest.json`
- `public/build/assets/*.css`
- `public/build/assets/*.js`

### ✅ 4. Storage & Permissions

Pastikan direktori berikut writable:
```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

### ✅ 5. Dependencies

Install production dependencies:
```bash
composer install --optimize-autoloader --no-dev
npm ci --production
```

---

## 🚀 Deployment Steps

### Step 1: Server Requirements

Pastikan VPS memenuhi requirements:
- **PHP**: >= 8.2
- **Composer**: Latest version
- **Node.js**: >= 18.x (untuk build assets)
- **NPM**: Latest version
- **MySQL/MariaDB**: >= 5.7 atau >= 10.3
- **Web Server**: Nginx atau Apache
- **SSL Certificate**: Let's Encrypt (recommended)

### Step 2: Clone & Setup

```bash
# Clone repository
git clone <your-repo-url> /var/www/porto_website
cd /var/www/porto_website

# Install dependencies
composer install --optimize-autoloader --no-dev
npm install
npm run build

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### Step 3: Configure Environment

Edit `.env` file dengan konfigurasi production:
```bash
nano .env
```

Pastikan set:
- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_URL=https://yourdomain.com`
- Database credentials
- Mail configuration (jika diperlukan)

### Step 4: Database Setup

```bash
# Run migrations
php artisan migrate --force

# (Optional) Run seeders jika ada
# php artisan db:seed --force
```

### Step 5: Storage Link

```bash
# Create symbolic link untuk storage
php artisan storage:link
```

### Step 6: Optimize Application

```bash
# Cache configuration
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views
php artisan view:cache

# Optimize autoloader
composer dump-autoload --optimize
```

### Step 7: Set Permissions

```bash
# Set ownership (ganti www-data dengan user web server Anda)
sudo chown -R www-data:www-data /var/www/porto_website

# Set permissions
sudo chmod -R 755 /var/www/porto_website
sudo chmod -R 775 /var/www/porto_website/storage
sudo chmod -R 775 /var/www/porto_website/bootstrap/cache
```

### Step 8: Web Server Configuration

#### Nginx Configuration

Buat file `/etc/nginx/sites-available/porto_website`:

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name yourdomain.com www.yourdomain.com;
    root /var/www/porto_website/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Enable site:
```bash
sudo ln -s /etc/nginx/sites-available/porto_website /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

#### Apache Configuration

Jika menggunakan Apache, pastikan `.htaccess` sudah ada di `public/` (sudah ada).

### Step 9: SSL Certificate (Let's Encrypt)

```bash
# Install certbot
sudo apt install certbot python3-certbot-nginx

# Get SSL certificate
sudo certbot --nginx -d yourdomain.com -d www.yourdomain.com

# Auto-renewal (sudah otomatis dengan cron)
```

### Step 10: Final Checks

```bash
# Test application
curl -I https://yourdomain.com

# Check logs
tail -f storage/logs/laravel.log

# Verify permissions
ls -la storage/
ls -la bootstrap/cache/
```

---

## 🔧 Post-Deployment Tasks

### 1. Setup Cron Job

Laravel memerlukan cron job untuk scheduled tasks. Edit crontab:

```bash
sudo crontab -e -u www-data
```

Tambahkan:
```
* * * * * cd /var/www/porto_website && php artisan schedule:run >> /dev/null 2>&1
```

### 2. Setup Queue Worker (jika menggunakan queue)

```bash
# Create systemd service untuk queue worker
sudo nano /etc/systemd/system/porto-queue.service
```

Isi file:
```ini
[Unit]
Description=Porto Website Queue Worker
After=network.target

[Service]
User=www-data
Group=www-data
Restart=always
ExecStart=/usr/bin/php /var/www/porto_website/artisan queue:work --sleep=3 --tries=3 --max-time=3600

[Install]
WantedBy=multi-user.target
```

Enable service:
```bash
sudo systemctl enable porto-queue
sudo systemctl start porto-queue
```

### 3. Monitor Logs

```bash
# View Laravel logs
tail -f /var/www/porto_website/storage/logs/laravel.log

# View Nginx error logs
sudo tail -f /var/log/nginx/error.log

# View PHP-FPM logs
sudo tail -f /var/log/php8.2-fpm.log
```

---

## 🔒 Security Recommendations

1. **Firewall**: Setup UFW atau firewalld
   ```bash
   sudo ufw allow 22/tcp
   sudo ufw allow 80/tcp
   sudo ufw allow 443/tcp
   sudo ufw enable
   ```

2. **Fail2Ban**: Install untuk proteksi brute force
   ```bash
   sudo apt install fail2ban
   ```

3. **Regular Updates**: Update sistem secara berkala
   ```bash
   sudo apt update && sudo apt upgrade
   ```

4. **Backup**: Setup automated backup untuk database dan files
   ```bash
   # Contoh backup script
   mysqldump -u user -p database_name > backup_$(date +%Y%m%d).sql
   ```

5. **Environment File**: Pastikan `.env` tidak accessible via web
   - Nginx/Apache sudah dikonfigurasi untuk block `.env`
   - File permissions: `chmod 600 .env`

---

## 📊 Performance Optimization

### 1. Enable OPcache

Edit `/etc/php/8.2/fpm/php.ini`:
```ini
opcache.enable=1
opcache.memory_consumption=128
opcache.interned_strings_buffer=8
opcache.max_accelerated_files=10000
opcache.revalidate_freq=2
opcache.fast_shutdown=1
```

### 2. Enable Gzip Compression (Nginx)

Tambahkan di nginx config:
```nginx
gzip on;
gzip_vary on;
gzip_min_length 1024;
gzip_types text/plain text/css text/xml text/javascript application/x-javascript application/xml+rss application/json;
```

### 3. Cache Static Assets

Tambahkan di nginx config:
```nginx
location ~* \.(jpg|jpeg|png|gif|ico|css|js|svg|woff|woff2|ttf|eot)$ {
    expires 1y;
    add_header Cache-Control "public, immutable";
}
```

---

## 🐛 Troubleshooting

### Issue: 500 Internal Server Error
```bash
# Check Laravel logs
tail -f storage/logs/laravel.log

# Check permissions
ls -la storage/ bootstrap/cache/

# Clear cache
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

### Issue: CSS/JS tidak ter-load
```bash
# Rebuild assets
npm run build

# Check manifest file
ls -la public/build/manifest.json

# Clear view cache
php artisan view:clear
```

### Issue: Permission Denied
```bash
# Fix ownership
sudo chown -R www-data:www-data /var/www/porto_website

# Fix permissions
sudo chmod -R 755 /var/www/porto_website
sudo chmod -R 775 storage bootstrap/cache
```

### Issue: Database Connection Error
- Pastikan database credentials di `.env` benar
- Pastikan database user memiliki privileges
- Test connection: `php artisan tinker` lalu `DB::connection()->getPdo();`

---

## 📝 Maintenance Commands

```bash
# Clear all caches
php artisan optimize:clear

# Re-optimize
php artisan optimize

# View routes
php artisan route:list

# Check Laravel version
php artisan --version

# Run migrations
php artisan migrate

# Rollback last migration
php artisan migrate:rollback
```

---

## 🔄 Update Deployment

Saat ada update code:

```bash
cd /var/www/porto_website

# Pull latest code
git pull origin main

# Install new dependencies (jika ada)
composer install --optimize-autoloader --no-dev
npm install
npm run build

# Run migrations (jika ada)
php artisan migrate --force

# Clear and re-cache
php artisan optimize:clear
php artisan optimize

# Restart queue worker (jika ada)
sudo systemctl restart porto-queue
```

---

## 📞 Support

Jika ada masalah saat deployment, check:
1. Laravel logs: `storage/logs/laravel.log`
2. Web server logs: `/var/log/nginx/error.log` atau `/var/log/apache2/error.log`
3. PHP-FPM logs: `/var/log/php8.2-fpm.log`

---

**Last Updated**: December 2024
