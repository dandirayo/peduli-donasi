# Peduli Donasi

Peduli Donasi adalah aplikasi Laravel untuk donasi barang yang mempertemukan donatur dengan yayasan. Aplikasi ini memiliki tiga role utama: admin, donatur, dan yayasan.

## Stack

- PHP: sesuai `composer.json` (`^7.3|^8.0`)
- Laravel Framework: `^8.75`
- Database: MySQL/MariaDB
- Frontend: Blade, Bootstrap 5, jQuery, Owl Carousel, AOS
- Build tool: Laravel Mix
- Integrasi: Kurir Simulator melalui `KURIR_SIMULATOR_URL`

## Fitur Utama

- Halaman publik: beranda, daftar yayasan, detail yayasan, artikel, FAQ, dan forum.
- Donatur: registrasi, login, profil, donasi barang, riwayat donasi, dan input resi.
- Yayasan: registrasi, pengajuan yayasan, profil yayasan, program, aktivitas, dan daftar donatur.
- Admin: dashboard approval yayasan dan artikel.
- Integrasi Kurir Simulator untuk membuat dan memantau resi donasi.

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
```

Jalankan migration dan seeder hanya pada database lokal yang aman:

```bash
php artisan migrate --seed
php artisan storage:link
```

Jangan gunakan `migrate:fresh` pada database pengguna atau database yang berisi data penting.

## Menjalankan Aplikasi

```bash
php artisan serve
npm run dev
```

Untuk build production:

```bash
npm run production
```

## Akun Demo Seeder

Seeder menyediakan akun demo untuk pengembangan lokal:

- Admin: `admin@pedulidonasi.com` / `admin`
- Donatur: `donatur@pedulidonasi.com` / `donatur`
- Yayasan: `yayasan1@pedulidonasi.com` sampai `yayasan12@pedulidonasi.com` / `yayasan`

Gunakan akun demo hanya untuk lingkungan lokal.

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

## Docker

Repository memiliki `Dockerfile` dan `docker-compose.yml`. Periksa kembali konfigurasi port, database, dan volume sebelum digunakan untuk deployment.

## Catatan Upgrade

Tahap stabilisasi saat ini mempertahankan Laravel dan Blade. Upgrade besar seperti policy ownership, Form Request, queue Kurir Simulator, timeline donasi, dan redesign penuh sebaiknya dilakukan bertahap agar fitur lama tidak rusak.
