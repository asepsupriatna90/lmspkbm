# 🚀 Deployment Strategy — PKBM THI

End-to-end deployment strategy untuk production-ready Laravel modular application.

---

## Environment Hierarchy

```
Local Dev          → Feature Development & Testing
Staging            → Pre-production Testing & Review
Production         → Live System
```

---

## Pre-Deployment Checklist

### Code Quality

```bash
# Run all quality checks
php artisan test                    # Unit & Feature tests
./vendor/bin/phpstan analyse        # Static analysis
./vendor/bin/php-cs-fixer fix --dry-run  # Code standards
./vendor/bin/psalm --show-info      # Security analysis
```

### Database

```bash
# Test migrations on staging
php artisan migrate --force         # Apply all migrations
php artisan db:seed                 # Seed test data
php artisan tinker                  # Manual testing

# Check database consistency
php artisan db:validate-schema      # If using package
```

### Performance

```bash
# Check key metrics
php artisan optimize                # Cache config/routes
php artisan storage:link            # Symlink storage
npm run production                  # Build assets

# Load testing
ab -n 1000 -c 10 https://staging.pkbmthi.local/
```

---

## Deployment Environments

### 1. Local Development

**Requirements:**
```
PHP 8.1+ (local)
MySQL 5.7+ (local)
Node.js 16+ (local)
```

**Setup:**
```bash
git clone https://github.com/asepsupriatna90/lmspkbm.git
cd lmspkbm
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run dev
php artisan serve
```

### 2. Staging Server

**Requirements:**
```
Ubuntu 20.04 LTS
PHP 8.1-fpm
MySQL 5.7
Redis 6.0 (optional)
Nginx 1.18+
```

**Specs:**
- 2 CPU cores
- 4 GB RAM
- 50 GB SSD

**Setup:**
```bash
# SSH to staging server
ssh deploy@staging.pkbmthi.local

# Create app directory
sudo mkdir -p /var/www/lmspkbm
sudo chown deploy:deploy /var/www/lmspkbm

# Clone repository
cd /var/www/lmspkbm
git clone -b develop https://github.com/asepsupriatna90/lmspkbm.git .

# Setup environment
cp .env.example .env
# Edit .env for staging
php artisan key:generate
php artisan migrate --force
php artisan storage:link

# Install dependencies
composer install --no-dev --optimize-autoloader
npm ci --production
npm run production

# Setup permissions
sudo chown -R www-data:www-data /var/www/lmspkbm
sudo chmod -R 775 /var/www/lmspkbm/storage
sudo chmod -R 775 /var/www/lmspkbm/bootstrap/cache
```

### 3. Production Server

**Requirements:**
```
Ubuntu 20.04 LTS (or higher)
PHP 8.1-fpm (with extensions)
MySQL 5.7+ or PostgreSQL 13+
Redis 6.0+
Nginx 1.18+
SSL Certificate
```

**Specs:**
- 4+ CPU cores
- 8+ GB RAM
- 100+ GB SSD
- Load balancer (if scaling)
- CDN for static assets

---

## Deployment Methods

### Method 1: GitHub Actions (Recommended)

Automated deployment via GitHub Actions on push to main.

**Setup:**
1. Add deployment secrets to GitHub:
   - `DEPLOY_HOST`
   - `DEPLOY_USER`
   - `DEPLOY_KEY` (SSH private key)
   - `DEPLOY_PORT`
   - `PRODUCTION_URL`

2. Workflow runs on push to main:
   ```bash
   - Run tests (PHPUnit, PHPStan, PHP-CS-Fixer)
   - Build assets (npm run production)
   - Deploy to production
   - Verify deployment
   ```

3. See `.github/workflows/ci.yml` for full config.

### Method 2: Manual Deployment

**Prerequisites:**
```bash
# Local: Prepare release
git fetch origin
git checkout origin/main

# Run all tests
php artisan test
./vendor/bin/phpstan analyse

# Build assets
npm run production

# Create release tag
git tag -a v1.2.0 -m "Release 1.2.0"
git push origin v1.2.0
```

**On Server:**
```bash
cd /var/www/lmspkbm

# Backup current version
cp -r . ../lmspkbm-backup-$(date +%Y%m%d-%H%M%S)

# Pull latest main
git fetch origin
git checkout origin/main

# Install dependencies
composer install --no-dev --optimize-autoloader
npm ci --production

# Database
php artisan migrate --force

# Cache
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Restart services
sudo systemctl restart php-fpm nginx
php artisan queue:restart
```

### Method 3: Docker Deployment

**Dockerfile:**
```dockerfile
FROM php:8.1-fpm

# Install extensions
RUN apt-get update && apt-get install -y \
    libzip-dev mysql-client git curl \
    && docker-php-ext-install pdo_mysql zip

# Install Composer
COPY --from=composer:2.0 /usr/bin/composer /usr/bin/composer

# Copy app
WORKDIR /var/www/html
COPY . .

# Install dependencies
RUN composer install --no-dev --optimize-autoloader

# Permissions
RUN chown -R www-data:www-data /var/www/html

EXPOSE 9000
CMD ["php-fpm"]
```

**docker-compose.yml:**
```yaml
version: '3.8'

services:
  app:
    build: .
    ports:
      - "9000:9000"
    volumes:
      - ./storage:/var/www/html/storage
    environment:
      - APP_ENV=production
      - APP_DEBUG=false

  nginx:
    image: nginx:latest
    ports:
      - "80:80"
    volumes:
      - ./nginx.conf:/etc/nginx/conf.d/default.conf
      - ./public:/var/www/html/public
    depends_on:
      - app

  mysql:
    image: mysql:5.7
    volumes:
      - ./data:/var/lib/mysql
    environment:
      - MYSQL_ROOT_PASSWORD=root
      - MYSQL_DATABASE=lmspkbm
```

---

## Deployment Checklist

### Pre-Deployment (24 hours before)

- [ ] All features merged to main
- [ ] All tests passing
- [ ] Code review completed
- [ ] Database backups created
- [ ] Documentation updated
- [ ] Deployment plan reviewed

### During Deployment (During maintenance window)

- [ ] Stop queue workers
- [ ] Enable maintenance mode: `php artisan down`
- [ ] Backup database: `mysqldump ... > backup.sql`
- [ ] Pull latest code from main
- [ ] Install composer: `composer install --no-dev`
- [ ] Run migrations: `php artisan migrate --force`
- [ ] Clear caches: `php artisan cache:clear`
- [ ] Rebuild caches: `php artisan config:cache`
- [ ] Build assets: `npm run production`
- [ ] Disable maintenance mode: `php artisan up`
- [ ] Restart services

### Post-Deployment (Verification)

- [ ] Check application status: `curl https://lms.pkbmthi.local`
- [ ] Verify database connection
- [ ] Check error logs: `tail -f storage/logs/laravel.log`
- [ ] Monitor performance metrics
- [ ] Smoke test critical flows
- [ ] Email notification to team
- [ ] Update status page

---

## Rollback Strategy

### If Deployment Failed

```bash
# Enable maintenance mode
php artisan down

# Restore from backup
git revert <commit-hash>
git push origin main

# Or restore previous version
cp -r ../lmspkbm-backup-YYYYMMDD-HHMMSS/* .

# Database rollback
mysql lmspkbm < backup.sql

# Restart
php artisan up
sudo systemctl restart php-fpm nginx

# Notify team
# Analyze failure
# Plan fix
```

### Rollback Database

```bash
# If migrations broke something
php artisan migrate:rollback

# Rollback to specific migration
php artisan migrate:rollback --step=3
```

---

## Server Configuration

### Nginx Config

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name lms.pkbmthi.local;

    # Redirect to HTTPS
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    listen [::]:443 ssl http2;
    server_name lms.pkbmthi.local;

    ssl_certificate /etc/ssl/certs/lms.pkbmthi.local.crt;
    ssl_certificate_key /etc/ssl/private/lms.pkbmthi.local.key;
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers HIGH:!aNULL:!MD5;
    ssl_prefer_server_ciphers on;

    # Gzip
    gzip on;
    gzip_types text/plain text/css text/javascript application/json;
    gzip_min_length 1000;

    root /var/www/lmspkbm/public;
    index index.php;

    client_max_body_size 100M;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass 127.0.0.1:9000;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_buffer_size 128k;
        fastcgi_buffers 256 16k;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }

    location ~ ^/storage/ {
        expires 30d;
        add_header Cache-Control "public, immutable";
    }

    location ~ ^/public/ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }

    # Error pages
    error_page 404 /index.php;
    error_page 500 502 503 504 /50x.html;
    location = /50x.html {
        root /usr/share/nginx/html;
    }
}
```

### PHP-FPM Config

```ini
; /etc/php/8.1/fpm/pool.d/lmspkbm.conf

[lmspkbm]
user = www-data
group = www-data

listen = 127.0.0.1:9000
listen.owner = www-data
listen.group = www-data

pm = dynamic
pm.max_children = 50
pm.start_servers = 10
pm.min_spare_servers = 5
pm.max_spare_servers = 20

slowlog = /var/log/php-fpm/slow.log
request_slowlog_timeout = 5s
request_terminate_timeout = 300s
```

---

## Monitoring & Logs

### Application Logs

```bash
# Real-time logs
tail -f /var/www/lmspkbm/storage/logs/laravel.log

# Filter errors
tail -f /var/www/lmspkbm/storage/logs/laravel.log | grep -i error
```

### System Monitoring

```bash
# CPU & Memory
top -u www-data

# Disk usage
du -sh /var/www/lmspkbm/*

# MySQL connections
mysql -e "SHOW PROCESSLIST;"

# Nginx errors
tail -f /var/log/nginx/error.log
```

### Setup Monitoring (Optional)

- **Sentry:** Error tracking
- **New Relic:** Performance monitoring
- **DataDog:** Infrastructure monitoring
- **Slack:** Alerts & notifications

---

## Performance Optimization

### Caching

```bash
# Enable config caching
php artisan config:cache

# Enable route caching
php artisan route:cache

# Enable view caching
php artisan view:cache

# Use Redis for sessions
# Edit .env: CACHE_DRIVER=redis
```

### Database

```bash
# Add indexes
php artisan migrate

# Monitor slow queries
SET GLOBAL slow_query_log = 'ON';
SET GLOBAL long_query_time = 1;
```

### Assets

```bash
# Minify CSS/JS
npm run production

# Use CDN for static assets
# Configure in config/app.php
```

---

## Disaster Recovery

### Backup Strategy

```bash
# Daily automated backups
0 2 * * * mysqldump -u root -p lmspkbm > /backups/lmspkbm-$(date +\%Y\%m\%d).sql

# Weekly full backup
0 3 * * 0 tar -czf /backups/lmspkbm-full-$(date +\%Y\%m\%d).tar.gz /var/www/lmspkbm

# Store in S3
aws s3 sync /backups/ s3://lmspkbm-backups/
```

### Recovery Procedure

```bash
# From backup
mysql lmspkbm < /backups/lmspkbm-20240513.sql
tar -xzf /backups/lmspkbm-full-20240513.tar.gz -C /var/www
```

---

**Last Updated:** May 13, 2026  
**Maintenance Window:** Every Sunday 2:00-3:00 AM UTC
