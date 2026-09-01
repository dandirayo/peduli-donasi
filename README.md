# Peduli Donasi

Peduli Donasi adalah aplikasi web donasi barang berbasis Laravel yang mempertemukan donatur dengan yayasan. Fokus aplikasi ini adalah donasi barang, bukan pembayaran uang. Project ini sudah dirapikan sebagai portfolio full-stack dengan halaman publik, dashboard super admin, dashboard yayasan, alur donasi, forum, artikel, FAQ, notifikasi, dan integrasi Kurir Simulator.

## Status Project

Status saat ini:

- Repository utama: `https://github.com/dandirayo/peduli-donasi.git`
- Branch utama: `main`
- Framework backend: Laravel 8
- Frontend: Blade, Bootstrap 5, SCSS/CSS, JavaScript, Laravel Mix
- Database: MySQL/MariaDB
- Queue: Laravel database queue
- Integrasi eksternal: Kurir Simulator melalui `KURIR_SIMULATOR_URL`
- Verifikasi lokal terakhir: `php artisan test` berhasil dengan `44 passed`
- Build production terakhir: `npm run production` berhasil

Project sudah siap di-clone ke VPS. Setelah clone, server tetap perlu disiapkan: `.env`, Composer dependencies, NPM dependencies, database, migration, storage link, permission, Nginx/domain/SSL, queue worker, dan scheduler.

## Fitur Utama

- Halaman publik modern: beranda, daftar yayasan, detail yayasan, artikel, FAQ, dan forum.
- Donatur: registrasi, login, profil, donasi barang, upload bukti/foto, riwayat donasi, dan status pengiriman.
- Yayasan: akun per yayasan, profil yayasan, informasi tentang yayasan, program, aktivitas, kontak, dan konfirmasi donasi masuk.
- Super Admin: dashboard ringkasan, approval yayasan, akun yayasan, artikel, FAQ, kategori donasi, pengaturan website, dan daftar donasi.
- Forum: topik diskusi dengan tema, identitas pengirim, dan peran pengirim.
- Notifikasi database untuk informasi penting kepada pengguna.
- Kurir Simulator: pembuatan resi, fallback saat API gagal, sinkronisasi status via queue dan scheduler.
- Upload media melalui storage Laravel dan helper URL agar path file aman di Windows maupun Linux.

## Teknologi

- PHP `^7.3|^8.0`
- Laravel Framework `^8.75`
- Laravel UI
- MySQL/MariaDB
- Bootstrap `^5.1.3`
- Laravel Mix `^6.0.6`
- Webpack `^5.89.0`
- Axios `^1.18.1`
- PHPUnit `^9.5`

## Struktur Penting

```text
app/Http/Controllers      Controller aplikasi
app/Http/Middleware       Middleware role dan proteksi akses
app/Jobs                  Job queue Kurir Simulator
app/Services              Service layer aplikasi
app/Support               Helper pendukung, termasuk MediaUrl
app/Console/Commands      Command artisan custom
database/migrations       Struktur database
database/seeders          Data awal dan akun demo
resources/views           Blade template
resources/sass            SCSS utama
resources/js              JavaScript utama
public                    Public asset hasil build
storage/app/public        Upload/media publik
tests/Feature             Regression dan feature test
```

## Kebutuhan Lokal

Untuk menjalankan di lokal Windows/VS Code:

- PHP, direkomendasikan dari XAMPP: `C:\xampp\php\php.exe`
- MySQL/MariaDB, bisa dari XAMPP Control Panel
- Composer
- Node.js dan npm
- Git
- VS Code

Jika `php` belum masuk PATH Windows, gunakan path lengkap:

```powershell
C:\xampp\php\php.exe artisan serve --host=127.0.0.1 --port=8000
```

## Instalasi Lokal Di VS Code

Clone atau buka folder project:

```powershell
cd C:\Users\ASUS\Documents\GitHub\peduli-donasi
```

Install dependency:

```powershell
composer install
npm install
```

Buat file environment:

```powershell
copy .env.example .env
C:\xampp\php\php.exe artisan key:generate
```

Atur `.env` lokal:

```env
APP_NAME="Peduli Donasi"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000
APP_PORT=8000
APP_DEMO_MODE=false

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=peduli_donasi
DB_USERNAME=root
DB_PASSWORD=

KURIR_SIMULATOR_URL=
QUEUE_CONNECTION=database
```

Jalankan migration dan seeder di database lokal:

```powershell
C:\xampp\php\php.exe artisan migrate --seed
C:\xampp\php\php.exe artisan storage:link
C:\xampp\php\php.exe artisan optimize:clear
```

Jangan gunakan `migrate:fresh` pada database yang berisi data penting.

## Cara Run Lokal

Nyalakan MySQL dari XAMPP Control Panel, lalu jalankan:

```powershell
cd C:\Users\ASUS\Documents\GitHub\peduli-donasi
C:\xampp\php\php.exe artisan serve --host=127.0.0.1 --port=8000
```

Buka:

```text
http://127.0.0.1:8000
```

Jika sedang mengubah asset frontend:

```powershell
npm run watch
```

Untuk build production lokal:

```powershell
npm run production
```

## Akun Demo

Akun demo dibuat oleh seeder untuk kebutuhan lokal dan review portfolio:

- Super Admin: `admin@pedulidonasi.com` / `admin`
- Donatur: `donatur@pedulidonasi.com` / `donatur`
- Yayasan: `yayasan1@pedulidonasi.com` sampai `yayasan12@pedulidonasi.com` / `yayasan`

Untuk menyinkronkan data yayasan lama dengan user yayasan:

```bash
php artisan yayasan:sync-users
```

Untuk reset password akun yayasan lokal menjadi `yayasan`:

```bash
php artisan yayasan:sync-users --reset-password
```

Jangan gunakan password demo untuk production.

## Testing Dan Build

Jalankan test:

```bash
php artisan test
```

Di Windows jika PHP dari XAMPP:

```powershell
C:\xampp\php\php.exe artisan test
```

Build asset production:

```bash
npm run production
```

Test yang tersedia mencakup route publik, proteksi role, alur donasi, forum, dashboard super admin, manajemen konten admin, notifikasi, Kurir Simulator fallback, dan beberapa regresi keamanan.

## Kurir Simulator, Queue, Dan Scheduler

Atur URL simulator di `.env`:

```env
KURIR_SIMULATOR_URL=http://127.0.0.1:8001
QUEUE_CONNECTION=database
```

Command sinkronisasi status pengiriman:

```bash
php artisan donations:sync-shipments
```

Scheduler menjalankan command tersebut setiap 15 menit:

```bash
php artisan schedule:work
```

Queue worker untuk memproses job:

```bash
php artisan queue:work
```

Di production, jalankan queue worker memakai Supervisor atau process manager, dan jalankan scheduler lewat cron.

Cron scheduler Laravel:

```cron
* * * * * cd /var/www/peduli-donasi && php artisan schedule:run >> /dev/null 2>&1
```

## Clone Ke VPS

Clone repository ke VPS:

```bash
sudo mkdir -p /var/www
cd /var/www
git clone https://github.com/dandirayo/peduli-donasi.git peduli-donasi
cd peduli-donasi
git checkout main
git status
```

Jika folder dobel terlanjur dibuat, hapus dan clone ulang:

```bash
cd /var/www
rm -rf peduli-donasi
git clone https://github.com/dandirayo/peduli-donasi.git peduli-donasi
cd peduli-donasi
```

## Setup VPS Manual Ubuntu 24.04

Install kebutuhan server:

```bash
sudo apt update
sudo apt install -y nginx mariadb-server unzip curl git \
php php-cli php-fpm php-mysql php-mbstring php-xml php-bcmath php-curl php-zip php-gd \
nodejs npm
```

Install Composer jika belum ada:

```bash
composer -V
```

Jika belum tersedia:

```bash
cd /tmp
curl -sS https://getcomposer.org/installer -o composer-setup.php
sudo php composer-setup.php --install-dir=/usr/local/bin --filename=composer
composer -V
```

Setup dependency project:

```bash
cd /var/www/peduli-donasi
composer install --no-dev --optimize-autoloader
npm install
npm run production
```

Buat database:

```bash
sudo mysql
```

Jalankan di prompt MariaDB:

```sql
CREATE DATABASE IF NOT EXISTS peduli_donasi CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS 'peduli_user'@'localhost' IDENTIFIED BY 'GANTI_PASSWORD_KUAT';
GRANT ALL PRIVILEGES ON peduli_donasi.* TO 'peduli_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

Buat dan edit `.env`:

```bash
cp .env.example .env
nano .env
```

Contoh `.env` production:

```env
APP_NAME="Peduli Donasi"
APP_ENV=production
APP_DEBUG=false
APP_URL=http://IP_ATAU_DOMAIN_VPS
APP_DEMO_MODE=false

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=peduli_donasi
DB_USERNAME=peduli_user
DB_PASSWORD=GANTI_PASSWORD_KUAT

QUEUE_CONNECTION=database
KURIR_SIMULATOR_URL=
```

Setup Laravel production:

```bash
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Permission:

```bash
sudo chown -R www-data:www-data /var/www/peduli-donasi
sudo chmod -R 775 /var/www/peduli-donasi/storage /var/www/peduli-donasi/bootstrap/cache
```

## Nginx Manual

Buat konfigurasi:

```bash
sudo nano /etc/nginx/sites-available/peduli-donasi
```

Isi:

```nginx
server {
    listen 80;
    server_name IP_ATAU_DOMAIN_VPS;
    root /var/www/peduli-donasi/public;

    index index.php index.html;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
    }

    location ~ /\.ht {
        deny all;
    }
}
```

Aktifkan site:

```bash
sudo ln -s /etc/nginx/sites-available/peduli-donasi /etc/nginx/sites-enabled/peduli-donasi
sudo nginx -t
sudo systemctl reload nginx
```

Jika sudah memakai domain, pasang SSL:

```bash
sudo apt install -y certbot python3-certbot-nginx
sudo certbot --nginx -d domain-kamu.com
```

## Docker Dan Coolify

Repository juga memiliki file deployment Docker:

- `Dockerfile`
- `docker-compose.yml`
- `docker-compose/nginx/peduli-donasi.conf`
- `docker-compose/custom-php.ini`

Untuk Coolify, gunakan Docker Compose dengan:

- Base directory: `/`
- Compose file: `docker-compose.yml`
- Public service: `nginx`
- Internal port: `80`
- Health check path: `/health`

Untuk deploy awal tampilan tanpa database production penuh, gunakan:

```env
APP_DEMO_MODE=true
APP_ENV=production
APP_DEBUG=false
QUEUE_CONNECTION=sync
```

Setelah database production siap, ubah:

```env
APP_DEMO_MODE=false
QUEUE_CONNECTION=database
```

Lalu jalankan migration.

## Health Check

Endpoint health:

```text
/health
```

Contoh:

```bash
curl http://127.0.0.1/health
```

Endpoint ini tidak membutuhkan data database, sehingga cocok untuk pengecekan container atau server.

## Troubleshooting

Jika `vendor/autoload.php` tidak ditemukan:

```bash
composer install --no-dev --optimize-autoloader
```

Jika `mix: not found`:

```bash
npm install
npm run production
```

Jika gambar/logo tidak muncul:

```bash
php artisan storage:link
php artisan optimize:clear
```

Pastikan folder storage bisa ditulis:

```bash
sudo chown -R www-data:www-data /var/www/peduli-donasi
sudo chmod -R 775 /var/www/peduli-donasi/storage /var/www/peduli-donasi/bootstrap/cache
```

Jika command SQL seperti `GRANT` atau `ALTER USER` muncul `command not found`, berarti command dijalankan di terminal Linux, bukan di MariaDB. Masuk dulu:

```bash
sudo mysql
```

Jika Composer memberi peringatan saat dijalankan sebagai root, untuk setup awal VPS masih bisa dilanjutkan dengan menjawab `yes`. Setelah selesai, pastikan permission project dikembalikan ke `www-data`.

## Catatan Keamanan Production

- Jangan commit file `.env`.
- Ubah semua password akun demo sebelum website dibuka publik.
- Set `APP_ENV=production` dan `APP_DEBUG=false`.
- Gunakan HTTPS.
- Gunakan password database yang kuat.
- Jalankan backup database dan storage secara rutin.
- Review isi seeder sebelum menjalankan `php artisan migrate --seed` di production publik.
- Jangan menjalankan `migrate:fresh` di production.

## Roadmap Berikutnya

- Finalisasi Nginx/domain/SSL di VPS.
- Aktifkan queue worker dan scheduler production.
- Siapkan backup database dan storage.
- Konfigurasi SMTP email production.
- Audit ulang dependency untuk rencana upgrade Laravel major.
- Tambahkan monitoring error dan logging production.
