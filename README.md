# Peduli Donasi

Peduli Donasi adalah aplikasi Laravel untuk donasi barang yang mempertemukan donatur dengan yayasan. Aplikasi ini memiliki tiga role utama: admin, donatur, dan yayasan.

## Stack

- PHP: sesuai `composer.json` (`^7.3|^8.0`)
- Laravel Framework: `^8.75`
- Database: MySQL/MariaDB
- Frontend: Blade, Bootstrap 5, jQuery, Owl Carousel, AOS
- Build tool: Laravel Mix
- Integrasi: Kurir Simulator melalui `KURIR_SIMULATOR_URL`
- Queue: Laravel database queue untuk sinkronisasi status pengiriman

## Fitur Utama

- Halaman publik: beranda modern, daftar yayasan, detail yayasan, artikel, FAQ, dan forum.
- Donatur: registrasi, login, profil, donasi barang, riwayat donasi, dan input resi.
- Yayasan: registrasi, pengajuan yayasan, akun staf per yayasan, profil yayasan, program, aktivitas, dan daftar donatur.
- Super Admin: approval yayasan, akun yayasan, artikel, FAQ, kategori donasi, dan pengaturan konten website.
- Integrasi Kurir Simulator untuk membuat dan memantau resi donasi dengan timeout, retry, logging, fallback, queue, dan scheduler.

## Instalasi Lokal

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Atur koneksi database dan Kurir Simulator di `.env`:

```env
APP_NAME="Peduli Donasi"
DB_DATABASE=peduli_donasi
DB_USERNAME=root
DB_PASSWORD=
KURIR_SIMULATOR_URL=http://127.0.0.1:8001
QUEUE_CONNECTION=database
```

Jalankan migration dan seeder hanya pada database lokal yang aman:

```bash
php artisan migrate --seed
php artisan storage:link
```

Jangan gunakan `migrate:fresh` pada database pengguna atau database yang berisi data penting.

Jika database sudah ada, cukup jalankan migration biasa untuk menambah tabel baru yang belum ada:

```bash
php artisan migrate
php artisan db:seed --class=SiteSettingSeeder
php artisan yayasan:sync-users
```

## Menjalankan Aplikasi

```bash
php artisan serve
npm run dev
```

Untuk build production:

```bash
npm run production
```

Jika memakai XAMPP di Windows dan `php` belum masuk PATH, gunakan:

```powershell
C:\xampp\php\php.exe artisan serve
C:\xampp\php\php.exe artisan test
```

## Akun Demo Seeder

Seeder menyediakan akun demo untuk pengembangan lokal:

- Super Admin: `admin@pedulidonasi.com` / `admin`
- Donatur: `donatur@pedulidonasi.com` / `donatur`
- Yayasan: `yayasan1@pedulidonasi.com` sampai `yayasan12@pedulidonasi.com` / `yayasan`

Setiap akun yayasan tersambung ke satu data yayasan melalui kolom `yayasan.user_id`. Setelah seeder atau setelah import data lama, jalankan:

```bash
php artisan yayasan:sync-users
```

Command tersebut menyamakan nama user dengan nama yayasan dan membuat akun staf yayasan untuk data yayasan yang belum punya user. Jika perlu reset password semua akun yayasan lokal menjadi `yayasan`, jalankan:

```bash
php artisan yayasan:sync-users --reset-password
```

Gunakan akun demo hanya untuk lingkungan lokal.

## Super Admin Dashboard

Login sebagai Super Admin, lalu gunakan menu:

- `Data Yayasan` untuk approval pengajuan yayasan.
- `Akun Yayasan` untuk melihat, menyinkronkan, mengganti email, dan reset password user tiap yayasan.
- `Data Artikel` untuk membuat, mengubah, melihat, dan menghapus artikel.
- `FAQ` untuk membuat, mengubah, dan menghapus pertanyaan publik.
- `Kategori` untuk mengelola kategori barang donasi. Kategori yang masih dipakai yayasan tidak bisa dihapus.
- `Website` untuk mengubah nama website, meta description, teks hero, statistik, cerita dampak, CTA, dan footer.

## Testing

```bash
php artisan test
```

Test feature menggunakan environment testing. Jika menambah test database, gunakan SQLite in-memory atau database testing terpisah agar tidak menyentuh data pengguna.

## Kurir Simulator

Aplikasi membaca URL Kurir Simulator dari:

```env
KURIR_SIMULATOR_URL=http://127.0.0.1:8001
```

Pastikan service simulator aktif sebelum menguji pembuatan resi atau sinkronisasi status donasi.

Sinkronisasi status resi dijalankan oleh command:

```bash
php artisan donations:sync-shipments
```

Scheduler sudah mendaftarkan command ini setiap 15 menit. Untuk menjalankannya di lokal:

```bash
php artisan schedule:work
php artisan queue:work
```

Pada environment production, jalankan scheduler melalui cron dan queue worker melalui supervisor/process manager.

## Catatan Dependency

Frontend sudah di-upgrade bertahap: `axios` naik ke versi 1.x dan `webpack` dipin ke `5.89.0` agar tetap kompatibel dengan Laravel Mix 6. Sisa audit npm berada di transitive dependency Laravel Mix/Webpack dengan tingkat low/moderate; memaksa Webpack terbaru saat ini merusak build Laravel Mix.

## Docker

Repository memiliki `Dockerfile` dan `docker-compose.yml`. Periksa kembali konfigurasi port, database, dan volume sebelum digunakan untuk deployment.

## Catatan Upgrade

Project tetap mempertahankan Laravel 8 dan Blade. Composer tidak tersedia di PATH lokal saat audit ini, tetapi Laravel yang terpasang sudah `8.83.27`. Upgrade major Laravel 9/10/11 sebaiknya dilakukan sebagai tahap khusus setelah Composer tersedia dan seluruh regression test siap.
