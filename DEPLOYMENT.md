# Peduli Donasi - VPS Deployment Guide (Ubuntu 24.04 LTS)

Panduan ini berisi langkah-langkah untuk melakukan deployment aplikasi Peduli Donasi ke environment VPS Production.

## Prasyarat Server
1. Ubuntu 24.04 LTS
2. Docker dan Docker Compose plugin sudah terinstal
3. Domain atau IP publik (A Record mengarah ke server)
4. Port terbuka: 80, 443, dan 22

## 1. Setup Environment
Clone repository di server:
```bash
git clone https://github.com/dandirayo/peduli-donasi.git /opt/peduli-donasi
cd /opt/peduli-donasi
```

Konfigurasi `.env`:
```bash
cp .env.example .env
nano .env
```
Ubah pengaturan krusial:
- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_URL=https://your-domain.com`
- `DB_CONNECTION=mysql`
- `QUEUE_CONNECTION=database`
- Konfigurasi `MAIL_*` untuk notifikasi email (opsional).

## 2. Generate Application Key
Jika belum memiliki app key, Anda bisa menjalankan image PHP sementara untuk men-generate:
```bash
docker run --rm -v $(pwd):/app -w /app composer:2 composer install --ignore-platform-reqs
docker run --rm -v $(pwd):/var/www -w /var/www php:8.1-cli php artisan key:generate
```

## 3. Menjalankan Docker Compose
Jalankan service web, database, queue worker, dan scheduler menggunakan Docker Compose:
```bash
# Bawa up container dalam mode detached
docker compose up -d
```

Service yang berjalan:
- **app**: Aplikasi utama (PHP-FPM)
- **nginx**: Web server dan reverse proxy (Port 80)
- **worker**: Queue worker untuk sinkronisasi kurir
- **scheduler**: Penjadwalan Cron (sync donasi tiap 15 menit)
*(Catatan: Anda mungkin memerlukan service database MySQL mandiri di compose file atau mengarahkan DB_HOST ke external database)*

## 4. Konfigurasi Database dan Storage
Jalankan migrasi database dan seed struktur awal (tanpa seed demo/dummy data):
```bash
docker compose exec app php artisan migrate --force
docker compose exec app php artisan db:seed --class=DatabaseSeeder --force
```

Buat akun Admin pertama:
```bash
docker compose exec app php artisan make:admin
```
Ikuti petunjuk interaktif untuk mengisi nama, email, dan password admin.

Jalankan storage link untuk memastikan file publik dapat diakses:
```bash
docker compose exec app php artisan storage:link
```

## 5. SSL / HTTPS (Let's Encrypt & Certbot)
Sangat direkomendasikan menggunakan HTTPS di production.
1. Instal Certbot di host OS:
```bash
sudo apt update && sudo apt install certbot python3-certbot-nginx
```
2. Konfigurasi Nginx OS host untuk reverse proxy ke port 8000 docker:
```nginx
server {
    server_name your-domain.com;
    
    location / {
        proxy_pass http://127.0.0.1:8000;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;
    }
}
```
3. Request SSL:
```bash
sudo certbot --nginx -d your-domain.com
```

## 6. Backup Database
Gunakan script `scripts/backup.sh` untuk melakukan backup otomatis.
Tambahkan ke cron job host OS:
```bash
crontab -e
```
Tambahkan baris berikut (backup setiap jam 2 pagi):
```bash
0 2 * * * /opt/peduli-donasi/scripts/backup.sh
```

## 7. Rollback Plan
Jika terjadi kesalahan fatal setelah deployment:
1. Kembalikan versi Git ke tag atau commit stabil sebelumnya:
```bash
git checkout <commit_hash>
```
2. Re-build dan jalankan docker:
```bash
docker compose build app worker scheduler nginx
docker compose up -d
```
3. Rollback database (hati-hati, berisiko menghilangkan data transaksi baru):
```bash
docker compose exec app php artisan migrate:rollback --step=1
```
Atau kembalikan database dari file dump hasil backup.
