#!/usr/bin/env bash
set -euo pipefail

PROJECT_SLUG=peduli-donasi
PORT=8083
APP_ROOT="/var/www/apps/$PROJECT_SLUG"
PHP_FPM_SOCK="$(find /var/run/php -maxdepth 1 -name 'php*-fpm.sock' | sort -V | tail -n 1)"

if [[ -z "$PHP_FPM_SOCK" || ! -S "$PHP_FPM_SOCK" ]]; then
  echo "PHP-FPM socket tidak ditemukan di /var/run/php." >&2
  exit 1
fi

install -d -m 755 -o dandivps-deploy -g www-data "$APP_ROOT"
install -d -m 755 -o dandivps-deploy -g dandivps-deploy "/home/dandivps-deploy/deploy-staging/$PROJECT_SLUG"
install -d -m 755 -o dandivps-deploy -g dandivps-deploy "/home/dandivps-deploy/backups/$PROJECT_SLUG"

install -d -m 775 -o dandivps-deploy -g www-data \
  "$APP_ROOT/storage/app/public" \
  "$APP_ROOT/storage/framework/cache/data" \
  "$APP_ROOT/storage/framework/sessions" \
  "$APP_ROOT/storage/framework/views" \
  "$APP_ROOT/storage/logs" \
  "$APP_ROOT/bootstrap/cache"

if [[ ! -f "$APP_ROOT/.env" ]]; then
  cat > "$APP_ROOT/.env" <<'EOF'
APP_NAME="Peduli Donasi"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=http://202.10.47.56:8083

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
fi

chown dandivps-deploy:www-data "$APP_ROOT/.env"
chmod 640 "$APP_ROOT/.env"
chown -R dandivps-deploy:www-data "$APP_ROOT/storage" "$APP_ROOT/bootstrap/cache"
chmod -R ug+rwX "$APP_ROOT/storage" "$APP_ROOT/bootstrap/cache"

cat > "/etc/nginx/sites-enabled/$PROJECT_SLUG" <<EOF
server {
    listen $PORT;
    listen [::]:$PORT;

    server_name 202.10.47.56;

    root $APP_ROOT/public;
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

echo "Root setup selesai. Edit $APP_ROOT/.env jika database production belum benar."
