# README Deploy Peduli Donasi

## NAMA PROJECT

Peduli Donasi

## JENIS

Full-stack web monolith Laravel 8, Blade, MySQL/MariaDB.

## STATUS DEPLOY AWAL

Belum siap production penuh, tetapi sudah disiapkan untuk deploy awal via Coolify dengan mode demo/read-only pada halaman depan.

Target deploy awal:

- Menampilkan halaman depan dan UI publik lebih dulu.
- Tidak membutuhkan database production untuk halaman depan jika `APP_DEMO_MODE=true`.
- Fitur penuh seperti login, admin, donasi, yayasan, artikel dinamis, forum dinamis, queue, scheduler, dan Kurir Simulator tetap membutuhkan database dan konfigurasi production berikutnya.

## BISA TAMPIL TANPA DATABASE

Tidak sepenuhnya.

Yang bisa tampil tanpa database:

- `/`
- `/health`

Yang tetap membutuhkan database untuk mode production penuh:

- Login dan register user.
- Dashboard admin.
- Dashboard yayasan.
- Daftar yayasan dinamis.
- Detail yayasan dan form donasi.
- Artikel, FAQ, forum, dan komentar dinamis.
- Queue dan scheduler Kurir Simulator.

## MODE YANG DIPAKAI UNTUK DEPLOY AWAL

Gunakan:

```env
APP_ENV=production
APP_DEBUG=false
APP_DEMO_MODE=true
```

Setelah database production siap, ubah:

```env
APP_DEMO_MODE=false
```

Lalu jalankan migration dan seed yang diperlukan.

## BASE DIRECTORY

```txt
/
```

## BUILD PACK

Disarankan:

```txt
Docker Compose
```

Alasan:

- Project adalah Laravel monolith, bukan static frontend murni.
- Sudah ada nginx + php-fpm.
- Coolify bisa membaca service, env, volume, dan healthcheck dari `docker-compose.yml`.

## BUILD COMMAND

Jika menggunakan Docker Compose di Coolify:

```txt
Tidak perlu build command manual.
```

Build dijalankan oleh Dockerfile multi-stage:

- `composer install --no-dev --optimize-autoloader`
- `npm ci`
- `npm run production`
- PHP runtime via `php-fpm`
- Web server via `nginx`

Jika menjalankan manual di VPS tanpa Docker:

```bash
composer install --no-dev --optimize-autoloader
npm install
npm run production
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## START COMMAND

Jika menggunakan Docker Compose:

```txt
Tidak perlu start command manual.
```

Service:

- `app`: PHP-FPM internal port `9000`
- `nginx`: HTTP internal port `80`

Jika development lokal:

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

Jika PHP belum ada di PATH Windows:

```bash
C:\xampp\php\php.exe artisan serve --host=127.0.0.1 --port=8000
```

## PORT

Deploy awal via Coolify tanpa domain:

```txt
APP_PORT=8000
```

Akses:

```txt
http://IP_VPS:8000
```

Internal container:

- nginx: `80`
- php-fpm: `9000`

Jika sudah punya domain, arahkan domain ke service `nginx` port `80` di Coolify.

## ENVIRONMENT VARIABLES

Wajib untuk deploy awal demo:

```env
APP_NAME
APP_ENV
APP_KEY
APP_DEBUG
APP_URL
APP_PORT
APP_DEMO_MODE
LOG_CHANNEL
LOG_DEPRECATIONS_CHANNEL
LOG_LEVEL
SESSION_DRIVER
SESSION_LIFETIME
CACHE_DRIVER
FILESYSTEM_DRIVER
QUEUE_CONNECTION
MAIL_MAILER
MAIL_FROM_NAME
```

Disiapkan untuk database production nanti:

```env
DB_CONNECTION
DB_HOST
DB_PORT
DB_DATABASE
DB_USERNAME
DB_PASSWORD
```

Disiapkan untuk service tambahan nanti:

```env
BROADCAST_DRIVER
MAIL_HOST
MAIL_PORT
MAIL_USERNAME
MAIL_PASSWORD
MAIL_ENCRYPTION
MAIL_FROM_ADDRESS
REDIS_HOST
REDIS_PASSWORD
REDIS_PORT
AWS_ACCESS_KEY_ID
AWS_SECRET_ACCESS_KEY
AWS_DEFAULT_REGION
AWS_BUCKET
AWS_USE_PATH_STYLE_ENDPOINT
PUSHER_APP_ID
PUSHER_APP_KEY
PUSHER_APP_SECRET
PUSHER_APP_CLUSTER
MIX_PUSHER_APP_KEY
MIX_PUSHER_APP_CLUSTER
KURIR_SIMULATOR_URL
```

Jangan commit file `.env` production ke GitHub.

## PERSISTENT STORAGE

Sudah disiapkan di `docker-compose.yml`:

```txt
peduli_donasi_storage:/var/www/storage
```

Fungsi:

- Menyimpan file upload.
- Menyimpan log.
- Menyimpan cache/session file jika driver masih `file`.
- Menyediakan asset dari `storage/app/public` ke nginx melalui symlink `public/storage`.

Untuk production penuh nanti, backup storage ini secara rutin.

## HEALTH CHECK

Path:

```txt
/health
```

Endpoint ini tidak membaca database, jadi cocok untuk deploy awal demo.

Alternatif halaman visual:

```txt
/
```

## DATABASE SEKARANG

Untuk deploy awal UI:

```txt
Tidak wajib.
```

Syarat:

```env
APP_DEMO_MODE=true
```

## DATABASE NANTI

Untuk production penuh:

```txt
MySQL/MariaDB
```

Pilihan:

1. Database MySQL/MariaDB service di Coolify.
2. Managed database eksternal.

Setelah database production siap:

```bash
php artisan migrate --force
php artisan db:seed --class=DatabaseSeeder
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Catatan:

- Jangan pakai `migrate:fresh` di production.
- Review akun demo/seeder sebelum dibuka publik.
- Ganti semua password akun demo.

## FITUR YANG BELUM PRODUCTION

- Login/register butuh database production.
- Admin dashboard butuh database production.
- Dashboard yayasan butuh database production.
- Donasi barang dan upload butuh database dan storage production.
- Queue worker belum dijalankan sebagai service production.
- Scheduler belum dijalankan sebagai service production.
- Kurir Simulator perlu URL production.
- Backup database dan storage belum disiapkan.
- SMTP/email production belum dikonfirmasi.
- Akun demo dan seed default perlu diamankan sebelum publik penuh.

## FILE DEPLOY PENTING

- `Dockerfile`
- `docker-compose.yml`
- `.dockerignore`
- `.env.example`
- `README_DEPLOY.md`
- `docker-compose/nginx/peduli-donasi.conf`
- `docker-compose/custom-php.ini`
- `routes/web.php`
- `composer.json`
- `composer.lock`
- `package.json`
- `package-lock.json`
- `database/migrations`
- `database/seeders`

## SETTING COOLIFY

Deployment method:

```txt
Docker Compose
```

Base directory:

```txt
/
```

Compose file:

```txt
docker-compose.yml
```

Service publik:

```txt
nginx
```

Port internal:

```txt
80
```

Port akses IP awal:

```txt
8000
```

Health check path:

```txt
/health
```

Environment deploy awal:

```env
APP_NAME
APP_ENV
APP_KEY
APP_DEBUG
APP_URL
APP_PORT
APP_DEMO_MODE
LOG_CHANNEL
LOG_LEVEL
CACHE_DRIVER
FILESYSTEM_DRIVER
QUEUE_CONNECTION
SESSION_DRIVER
SESSION_LIFETIME
MAIL_MAILER
MAIL_FROM_NAME
```

Nilai yang disarankan untuk deploy awal:

```env
APP_ENV=production
APP_DEBUG=false
APP_DEMO_MODE=true
APP_PORT=8000
CACHE_DRIVER=file
FILESYSTEM_DRIVER=local
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
MAIL_MAILER=log
```

`APP_KEY` harus dibuat sendiri untuk production.

## LANGKAH DEPLOY DI COOLIFY

1. Push repository ke GitHub.
2. Buka Coolify.
3. Buat project baru.
4. Pilih sumber dari GitHub repository.
5. Pilih deployment menggunakan Docker Compose.
6. Set base directory ke root project.
7. Pastikan Compose file memakai `docker-compose.yml`.
8. Isi environment variables deploy awal.
9. Pastikan `APP_KEY` sudah dibuat.
10. Set akses awal lewat port `8000` atau domain sementara dari Coolify jika tersedia.
11. Deploy.
12. Buka `/health` untuk cek container.
13. Buka `/` untuk cek UI homepage.
14. Setelah database production siap, set `APP_DEMO_MODE=false`.
15. Isi DB env production.
16. Jalankan migration dengan `php artisan migrate --force`.
17. Jalankan seed yang sudah direview.
18. Aktifkan queue worker, scheduler, SMTP, backup, dan Kurir Simulator production.

## COMMAND VERIFIKASI LOKAL

PHP test:

```bash
C:\xampp\php\php.exe artisan test
```

Build asset:

```bash
npm run production
```

Docker config:

```bash
docker compose config
```

Docker build:

```bash
docker compose build
```

Docker run awal:

```bash
docker compose up -d
```

Health check lokal:

```bash
curl http://127.0.0.1:8000/health
```
