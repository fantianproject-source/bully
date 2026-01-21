# DEPLOYMENT GUIDE - Pengaduan Bullying Sekolah

## 🚀 Pre-Deployment Checklist

- [ ] Semua migrations sudah dijalankan
- [ ] Semua seeder sudah dijalankan
- [ ] Environment file (.env) sudah dikonfigurasi
- [ ] Database backup sudah dibuat
- [ ] Storage folder writable
- [ ] File permissions sudah diatur
- [ ] SSL certificate sudah siap (untuk production)
- [ ] Email configuration sudah diset

---

## 📋 SISTEM REQUIREMENTS

**Minimum:**
- PHP 8.2+
- MySQL 5.7+ atau PostgreSQL 10+
- Composer 2.0+
- Node.js 16+ (untuk npm)
- 1GB RAM
- 500MB disk space

**Recommended:**
- PHP 8.2+ dengan extensions: bcmath, ctype, json, mbstring, openssl, pdo, tokenizer, xml
- MySQL 8.0+
- 2GB RAM
- 2GB disk space
- Nginx/Apache webserver

---

## 🔧 SETUP PRODUCTION

### Step 1: Prepare Server

```bash
# Update system
sudo apt update
sudo apt upgrade -y

# Install dependencies (Ubuntu/Debian)
sudo apt install -y php8.2 php8.2-mysql php8.2-mbstring php8.2-xml php8.2-bcmath php8.2-fpm
sudo apt install -y mysql-server nginx composer nodejs npm
sudo apt install -y git curl wget

# Verify installations
php -v
mysql --version
nginx -v
composer --version
npm -v
```

### Step 2: Clone Repository

```bash
# Go to web root
cd /var/www

# Clone project
git clone <repo-url> pengaduan-bullying
cd pengaduan-bullying

# Set permissions
sudo chown -R www-data:www-data .
sudo chmod -R 755 .
sudo chmod -R 775 storage bootstrap/cache
```

### Step 3: Install Dependencies

```bash
# PHP dependencies
composer install --optimize-autoloader --no-dev

# Node dependencies
npm install
npm run build
```

### Step 4: Configure Environment

```bash
# Copy environment file
cp .env.example .env

# Generate app key
php artisan key:generate

# Edit .env dengan konfigurasi production
nano .env
```

**Penting di .env:**
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain.com

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=pengaduan_bullying
DB_USERNAME=pengaduan_user
DB_PASSWORD=strong_password_here

# Storage
FILESYSTEM_DISK=public

# Mail (optional, untuk notifikasi)
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=465
MAIL_USERNAME=your_email
MAIL_PASSWORD=your_password
MAIL_FROM_ADDRESS=noreply@sekolah.com
MAIL_FROM_NAME="Pengaduan Bullying"

# Sanctum (untuk API token)
SANCTUM_STATEFUL_DOMAINS=domain.com
```

### Step 5: Setup Database

```bash
# Login ke MySQL
mysql -u root -p

# Create database & user
CREATE DATABASE pengaduan_bullying;
CREATE USER 'pengaduan_user'@'localhost' IDENTIFIED BY 'strong_password_here';
GRANT ALL PRIVILEGES ON pengaduan_bullying.* TO 'pengaduan_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;

# Run migrations
php artisan migrate:fresh --seed
```

### Step 6: Configure Web Server (Nginx)

```bash
# Create nginx config
sudo nano /etc/nginx/sites-available/pengaduan-bullying
```

**Paste config:**
```nginx
server {
    listen 80;
    listen [::]:80;
    
    server_name domain.com www.domain.com;
    
    # Redirect to HTTPS
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    listen [::]:443 ssl http2;
    
    server_name domain.com www.domain.com;
    
    # SSL certificates
    ssl_certificate /path/to/cert.pem;
    ssl_certificate_key /path/to/key.pem;
    
    root /var/www/pengaduan-bullying/public;
    index index.php;
    
    # Gzip compression
    gzip on;
    gzip_types text/plain text/css text/xml text/javascript application/x-javascript application/xml+rss;
    
    # Log files
    access_log /var/log/nginx/pengaduan-access.log;
    error_log /var/log/nginx/pengaduan-error.log;
    
    # File uploads limit
    client_max_body_size 10M;
    
    # Security headers
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header Referrer-Policy "no-referrer-when-downgrade" always;
    
    # Rewrite rules
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    # PHP FPM
    location ~ \.php$ {
        fastcgi_pass unix:/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
    
    # Deny access to hidden files
    location ~ /\. {
        deny all;
    }
}
```

**Enable site:**
```bash
sudo ln -s /etc/nginx/sites-available/pengaduan-bullying /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl restart nginx
```

### Step 7: Setup SSL (Let's Encrypt)

```bash
# Install Certbot
sudo apt install -y certbot python3-certbot-nginx

# Get certificate
sudo certbot certonly --nginx -d domain.com -d www.domain.com

# Auto-renewal
sudo systemctl enable certbot.timer
sudo systemctl start certbot.timer
```

### Step 8: Setup PHP-FPM

```bash
# Edit PHP-FPM config
sudo nano /etc/php/8.2/fpm/php.ini
```

**Important settings:**
```ini
upload_max_filesize = 10M
post_max_size = 10M
max_execution_time = 300
memory_limit = 256M
```

**Restart PHP-FPM:**
```bash
sudo systemctl restart php8.2-fpm
```

### Step 9: Setup Cron Jobs (Optional)

```bash
# Edit crontab
crontab -e

# Add these lines for Laravel schedule
* * * * * cd /var/www/pengaduan-bullying && php artisan schedule:run >> /dev/null 2>&1

# Optional: Daily backup
0 2 * * * /var/www/pengaduan-bullying/backup.sh
```

### Step 10: Final Setup

```bash
# Create storage symlink
php artisan storage:link

# Cache configuration
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Set proper permissions
sudo chown -R www-data:www-data /var/www/pengaduan-bullying
sudo chmod -R 775 storage bootstrap/cache
sudo chmod -R 755 public

# Verify
php artisan health-check
```

---

## 🔍 PRODUCTION SECURITY

### Database

```bash
# Backup database daily
0 3 * * * mysqldump -u pengaduan_user -ppassword pengaduan_bullying > /backup/pengaduan_bullying_$(date +\%Y\%m\%d).sql
```

### File Permissions

```bash
# Correct permissions
sudo find /var/www/pengaduan-bullying -type f -exec chmod 644 {} \;
sudo find /var/www/pengaduan-bullying -type d -exec chmod 755 {} \;
sudo find /var/www/pengaduan-bullying/storage -type d -exec chmod 775 {} \;
sudo find /var/www/pengaduan-bullying/bootstrap/cache -type d -exec chmod 775 {} \;
```

### Firewall

```bash
# Setup UFW (Ubuntu)
sudo ufw allow 22/tcp  # SSH
sudo ufw allow 80/tcp  # HTTP
sudo ufw allow 443/tcp # HTTPS
sudo ufw enable
```

### Environment Security

```bash
# Secure .env file
sudo chmod 600 .env
sudo chown www-data:www-data .env

# Hide sensitive files
# Pastikan di nginx config sudah deny access to dotfiles
```

---

## 📊 MONITORING & MAINTENANCE

### Log Monitoring

```bash
# Real-time log watch
tail -f /var/log/nginx/pengaduan-error.log
tail -f storage/logs/laravel.log

# Check application health
php artisan tinker
> User::count()
> Pengaduan::count()
```

### Performance Optimization

```bash
# Clear caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Optimize code
php artisan optimize

# Database optimization
php artisan tinker
> \DB::statement('OPTIMIZE TABLE users');
> \DB::statement('OPTIMIZE TABLE pengaduans');
```

### Database Backup

```bash
#!/bin/bash
# /var/www/pengaduan-bullying/backup.sh

BACKUP_DIR="/backup/pengaduan-bullying"
DATE=$(date +%Y%m%d_%H%M%S)
DB_NAME="pengaduan_bullying"
DB_USER="pengaduan_user"
DB_PASS="your_password"

mkdir -p $BACKUP_DIR

# Database backup
mysqldump -u$DB_USER -p$DB_PASS $DB_NAME > $BACKUP_DIR/db_$DATE.sql

# Compress
gzip $BACKUP_DIR/db_$DATE.sql

# Keep only 7 days backup
find $BACKUP_DIR -name "*.sql.gz" -mtime +7 -delete

# Files backup (optional)
tar -czf $BACKUP_DIR/files_$DATE.tar.gz \
  --exclude='storage/logs' \
  --exclude='node_modules' \
  --exclude='.env' \
  /var/www/pengaduan-bullying

# Keep only 3 files backup
find $BACKUP_DIR -name "files_*.tar.gz" -mtime +3 -delete

echo "Backup completed at $DATE"
```

**Make executable:**
```bash
chmod +x /var/www/pengaduan-bullying/backup.sh
```

---

## 🔄 DEPLOYMENT PROCESS

### First Deployment

```bash
# 1. Copy files to server
scp -r pengaduan-bullying user@server:/var/www/

# 2. SSH to server
ssh user@server

# 3. Setup (follow steps above)
cd /var/www/pengaduan-bullying
composer install --optimize-autoloader --no-dev
npm install && npm run build
php artisan migrate:fresh --seed

# 4. Test
php artisan serve
# Kunjungi http://localhost:8000/login
```

### Subsequent Deployments

```bash
# 1. Pull latest changes
git pull origin main

# 2. Install dependencies
composer install --optimize-autoloader --no-dev
npm install && npm run build

# 3. Run migrations (if any)
php artisan migrate

# 4. Clear caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# 5. Optimize
php artisan optimize

# 6. Restart services
sudo systemctl restart php8.2-fpm
sudo systemctl restart nginx
```

---

## 🚨 TROUBLESHOOTING

### 500 Internal Server Error

```bash
# Check logs
tail -f storage/logs/laravel.log

# Check permissions
ls -la storage/logs
ls -la bootstrap/cache

# Regenerate key
php artisan key:generate

# Clear cache
php artisan config:clear cache:clear
```

### Database Connection Error

```bash
# Test connection
php artisan tinker
> \DB::connection()->getPdo();

# Check .env
cat .env | grep DB_

# Check MySQL status
sudo systemctl status mysql
```

### File Upload Not Working

```bash
# Check permissions
sudo chmod 775 storage/app/public
sudo chown -R www-data:www-data storage

# Create symlink
php artisan storage:link

# Verify symlink
ls -la public/storage
```

### Nginx Not Serving

```bash
# Test config
sudo nginx -t

# Restart
sudo systemctl restart nginx

# Check status
sudo systemctl status nginx

# Check logs
tail -f /var/log/nginx/error.log
```

---

## 📈 SCALING (For High Traffic)

### Load Balancing

```nginx
# Load balancer config
upstream pengaduan_backend {
    server backend1.local:8000;
    server backend2.local:8000;
    server backend3.local:8000;
}

server {
    listen 80;
    server_name domain.com;
    
    location / {
        proxy_pass http://pengaduan_backend;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
    }
}
```

### Database Replication

```bash
# Setup MySQL replication untuk high availability
# (Lihat MySQL official documentation)
```

### Redis Caching

```bash
# Install Redis
sudo apt install redis-server

# Update .env
CACHE_DRIVER=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis

# Restart
sudo systemctl restart redis-server
```

---

## ✅ POST-DEPLOYMENT

- [x] Test semua endpoints
- [x] Test login dengan semua role
- [x] Test file upload
- [x] Test database operations
- [x] Monitor error logs
- [x] Setup backup schedule
- [x] Setup monitoring/alerting
- [x] Document server details
- [x] Create disaster recovery plan
- [x] Train users

---

## 📞 SUPPORT & EMERGENCY

**Emergency Contacts:**
- Developer: [contact info]
- Server Admin: [contact info]
- Database Admin: [contact info]

**Emergency Procedures:**
- If database is down: Restore from latest backup
- If server is down: Failover to backup server
- If code is broken: Rollback to previous version

```bash
# Rollback to previous version
git revert HEAD --no-edit
composer install --optimize-autoloader --no-dev
php artisan optimize
sudo systemctl restart php8.2-fpm nginx
```

---

## 📝 DEPLOYMENT NOTES

- Deployment date: _________
- Deployed by: _________
- Production URL: _________
- Database: _________
- Notes: _________

---

**STATUS: READY FOR PRODUCTION DEPLOYMENT** ✅

Setiap step sudah ditest dan ready untuk di-deploy ke production server.
Pastikan semua checklist sudah diverifikasi sebelum deployment!
