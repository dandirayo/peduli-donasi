# Deploy Peduli Donasi ke DandiVPS

Project ini adalah aplikasi Laravel 8 dengan Laravel Mix. Auto-deploy berjalan dari GitHub Actions saat ada push ke branch `main`.

## Target

- VPS host: `202.10.47.56`
- Deploy user: `dandivps-deploy`
- Project slug: `peduli-donasi`
- App root: `/var/www/apps/peduli-donasi`
- Staging upload: `/home/dandivps-deploy/deploy-staging/peduli-donasi`
- Backup: `/home/dandivps-deploy/backups/peduli-donasi/previous.tar.gz`
- URL verifikasi: `http://202.10.47.56:8100/`

## Setup Awal VPS

Cara paling singkat: upload atau paste isi `deploy/root-setup-peduli-donasi.sh`, lalu jalankan sebagai `root`.

Jalankan sekali sebagai `root` di VPS:

```bash
PROJECT_SLUG=peduli-donasi
PORT=8100
PHP_FPM_SOCK=$(find /var/run/php -maxdepth 1 -name 'php*-fpm.sock' | sort -V | tail -n 1)

install -d -m 755 -o dandivps-deploy -g www-data /var/www/apps/$PROJECT_SLUG
install -d -m 755 -o dandivps-deploy -g dandivps-deploy /home/dandivps-deploy/deploy-staging/$PROJECT_SLUG
install -d -m 755 -o dandivps-deploy -g dandivps-deploy /home/dandivps-deploy/backups/$PROJECT_SLUG

sudo -u dandivps-deploy install -d -m 775 \
  /var/www/apps/$PROJECT_SLUG/storage/app/public \
  /var/www/apps/$PROJECT_SLUG/storage/framework/cache/data \
  /var/www/apps/$PROJECT_SLUG/storage/framework/sessions \
  /var/www/apps/$PROJECT_SLUG/storage/framework/views \
  /var/www/apps/$PROJECT_SLUG/storage/logs \
  /var/www/apps/$PROJECT_SLUG/bootstrap/cache

chgrp -R www-data /var/www/apps/$PROJECT_SLUG/storage /var/www/apps/$PROJECT_SLUG/bootstrap/cache
chmod -R ug+rwX /var/www/apps/$PROJECT_SLUG/storage /var/www/apps/$PROJECT_SLUG/bootstrap/cache
```

Buat file environment production. Isi dulu nilai database production yang benar sebelum deploy pertama:

```bash
cat > /var/www/apps/peduli-donasi/.env <<'EOF'
APP_NAME="Peduli Donasi"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=http://202.10.47.56:8100

LOG_CHANNEL=stack
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=warning

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=peduli_donasi
DB_USERNAME=ISI_USERNAME_DB
DB_PASSWORD=ISI_PASSWORD_DB

KURIR_SIMULATOR_URL=http://127.0.0.1:8001

BROADCAST_DRIVER=log
CACHE_DRIVER=file
FILESYSTEM_DRIVER=local
QUEUE_CONNECTION=database
SESSION_DRIVER=file
SESSION_LIFETIME=120

MEMCACHED_HOST=127.0.0.1

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

MAIL_MAILER=smtp
MAIL_HOST=127.0.0.1
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS=null
MAIL_FROM_NAME="${APP_NAME}"
EOF

chown dandivps-deploy:www-data /var/www/apps/peduli-donasi/.env
chmod 640 /var/www/apps/peduli-donasi/.env
nano /var/www/apps/peduli-donasi/.env
```

Minimal isi production yang perlu dicek:

```env
APP_NAME="Peduli Donasi"
APP_ENV=production
APP_DEBUG=false
APP_URL=http://202.10.47.56:8100

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=peduli_donasi
DB_USERNAME=...
DB_PASSWORD=...

QUEUE_CONNECTION=database
KURIR_SIMULATOR_URL=http://127.0.0.1:8001
```

Setelah kode pertama kali ter-upload, generate key jika `APP_KEY` masih kosong:

```bash
sudo -u dandivps-deploy php /var/www/apps/peduli-donasi/artisan key:generate --force
```

## Nginx

Jalankan sebagai `root`:

```bash
PROJECT_SLUG=peduli-donasi
PORT=8100
PHP_FPM_SOCK=$(find /var/run/php -maxdepth 1 -name 'php*-fpm.sock' | sort -V | tail -n 1)

test -S "$PHP_FPM_SOCK"

cat > /etc/nginx/sites-enabled/$PROJECT_SLUG <<EOF
server {
    listen $PORT;
    listen [::]:$PORT;

    server_name 202.10.47.56;

    root /var/www/apps/$PROJECT_SLUG/public;
    index index.php index.html index.htm;

    charset utf-8;
    client_max_body_size 16M;

    access_log /var/log/nginx/$PROJECT_SLUG-access.log;
    error_log /var/log/nginx/$PROJECT_SLUG-error.log;

    location / {
        try_files \$uri \$uri/ /index.php?\$query_string;
    }

    location = /favicon.ico {
        access_log off;
        log_not_found off;
    }

    location = /robots.txt {
        access_log off;
        log_not_found off;
    }

    error_page 404 /index.php;

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:$PHP_FPM_SOCK;
        fastcgi_param SCRIPT_FILENAME \$realpath_root\$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
EOF

nginx -t
systemctl reload nginx
```

## GitHub Secrets

Pasang secrets berikut di repository GitHub:

```text
VPS_HOST=202.10.47.56
VPS_PORT=22
VPS_USER=dandivps-deploy
VPS_SSH_KEY=<private key deploy DandiVPS>
```

## Catatan Operasional

- Workflow menjalankan `php artisan migrate --force` saat publish. Pastikan database production sudah benar sebelum deploy pertama.
- File `.env` production tidak dikirim dari GitHub dan harus tetap dibuat di VPS.
- Folder `storage` production dipertahankan saat deploy agar upload, session, cache, dan log tidak terhapus.
- Backup rilis sebelumnya disimpan di `/home/dandivps-deploy/backups/peduli-donasi/previous.tar.gz`.
- Scheduler Laravel untuk `donations:sync-shipments` perlu cron server:

```bash
* * * * * cd /var/www/apps/peduli-donasi && php artisan schedule:run >> /dev/null 2>&1
```

- Queue database perlu worker di server, misalnya via Supervisor:

```bash
php /var/www/apps/peduli-donasi/artisan queue:work --sleep=3 --tries=3 --timeout=90
```
