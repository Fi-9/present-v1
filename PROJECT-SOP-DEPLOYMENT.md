# PROJECT SOP DEPLOYMENT

## 1. MANDATORY ENVIRONMENT VARIABLES (.ENV PRODUCTION)
```env
APP_ENV=production
APP_DEBUG=false
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=sams_database
DB_USERNAME=sams_admin
DB_PASSWORD=secure_postgres_password

# SAMS Core Security Rules
STRICT_DEVICE_CHECK=true
WIFI_TOLERANCE_MINUTES=15
WHATSAPP_GATEWAY_URL=[https://api.whatsapp-gateway.local/v1/send](https://api.whatsapp-gateway.local/v1/send)
WHATSAPP_API_TOKEN=secure_token_secret

```

## 2. POST-DEPLOYMENT AUTOMATION SCRIPT (`deploy-post.sh`)

Script ini wajib dijalankan secara otomatis oleh CI/CD runner atau dieksekusi secara manual setiap kali push kode berhasil dilakukan ke server produksi:

```bash
#!/bin/bash
set -e

echo "🚀 Starting Production Post-Deployment Sequence..."

# 1. Atur hak akses folder storage dan bootstrap agar aman
chmod -R 755 storage bootstrap/cache

# 2. Install dependensi composer untuk production dengan optimasi tinggi
composer install --no-dev --optimize-autoloader --no-interaction

# 3. Bersihkan sisa cache lama
php artisan optimize:clear

# 4. Jalankan migrasi database PostgreSQL incremental secara aman
php artisan migrate --force

# 5. Jalankan seeders idempotent untuk mengunci master roles & parameters
php artisan db:seed --class=RolesAndPermissionsSeeder --force
php artisan db:seed --class=AcademicYearSeeder --force

# 6. Bangun ulang cache konfigurasi dan routing untuk performa maksimal
php artisan optimize

echo "✅ Deployment Successful! SAMS Application is Live."

```