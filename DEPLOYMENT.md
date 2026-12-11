# Deployment Guide — Maintenance Project (InJourney Airports)

## Persiapan Server Production

### 1. Clone & Install Dependencies
```bash
git clone <repo-url> /var/www/html/MaintenanceProject
cd /var/www/html/MaintenanceProject

composer install --optimize-autoloader --no-dev
npm install && npm run build
```

### 2. Setup `.env` Production
```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` dan pastikan:
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=maintenance_db
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password

OPENROUTER_API_KEY=your_openrouter_api_key
```

### 3. Migrasi & Seeder Database
```bash
php artisan migrate --force
php artisan db:seed --class=MaintenanceScheduleSeeder
```

### 4. Optimasi Laravel
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan storage:link
```

---

## Cron Job Setup (Wajib di Server Production)

Tambahkan **satu baris** ini ke crontab server — cukup sekali, tidak perlu diubah lagi:

```bash
crontab -e
```

```
* * * * * cd /var/www/html/MaintenanceProject && php artisan schedule:run >> /dev/null 2>&1
```

> Ganti `/var/www/html/MaintenanceProject` dengan path project di server.

### Jika menggunakan cPanel
Masuk ke **cPanel → Cron Jobs**, isi:

| Field    | Value |
|----------|-------|
| Minute   | `*`   |
| Hour     | `*`   |
| Day      | `*`   |
| Month    | `*`   |
| Weekday  | `*`   |
| Command  | `cd /path/to/project && php artisan schedule:run >> /dev/null 2>&1` |

---

## Jadwal Otomatis yang Berjalan di Production

| Waktu     | Command                 | Fungsi                              | Log                              |
|-----------|-------------------------|-------------------------------------|----------------------------------|
| 03:00 WIB | `ai:generate-schedule`  | Generate jadwal predictive AI       | `storage/logs/ai-schedule.log`   |

---

## Development Local (Laragon)

Scheduler **tidak aktif** di local (`APP_ENV=local`). Jalankan manual:

```bash
# Jalankan generate AI secara manual
php artisan ai:generate-schedule

# Cek hasil log
type storage\logs\ai-schedule.log

# Verifikasi jadwal terdaftar
php artisan schedule:list
```

---

## Troubleshooting

### AI tidak generate otomatis di production
1. Pastikan cron sudah terpasang: `crontab -l`
2. Pastikan `APP_ENV=production` di `.env`
3. Cek log: `tail -f storage/logs/ai-schedule.log`

### Error OPENROUTER_API_KEY
Pastikan key sudah diset di `.env` dan jalankan:
```bash
php artisan config:clear
php artisan config:cache
```

### Database tidak tersambung
```bash
php artisan migrate:status
```

---

## Struktur Jadwal AI (routes/console.php)

Scheduler hanya aktif di environment `production`:

```php
if (app()->environment('production')) {
    Schedule::command('ai:generate-schedule')
        ->dailyAt('03:00')
        ->timezone('Asia/Jakarta')
        ->appendOutputTo(storage_path('logs/ai-schedule.log'));
}
```
