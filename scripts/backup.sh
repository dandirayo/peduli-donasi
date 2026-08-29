#!/bin/bash
# Script untuk backup database
# Jalankan menggunakan cron: 0 2 * * * /path/to/backup.sh
set -e

BACKUP_DIR="/var/backups/peduli-donasi"
DATE=$(date +%Y-%m-%d_%H-%M-%S)
DB_CONTAINER="peduli-donasi-db" # Sesuaikan jika beda
DB_USER="peduli_donasi"
DB_NAME="peduli_donasi"

# Ambil password dari environment atau .env
if [ -z "$DB_PASS" ]; then
    if [ -f "/var/www/peduli-donasi/.env" ]; then
        DB_PASS=$(grep DB_PASSWORD /var/www/peduli-donasi/.env | cut -d '=' -f2 | tr -d '"' | tr -d "'")
    else
        echo "Error: DB_PASS tidak diset dan file .env tidak ditemukan."
        exit 1
    fi
fi

mkdir -p "$BACKUP_DIR"

echo "Mulai backup database..."
# Gunakan MYSQL_PWD environment variable agar tidak muncul di process list
docker exec -e MYSQL_PWD="$DB_PASS" $DB_CONTAINER mysqldump -u$DB_USER $DB_NAME > "$BACKUP_DIR/db_$DATE.sql"

# Verifikasi ukuran file
if [ ! -s "$BACKUP_DIR/db_$DATE.sql" ]; then
    echo "Error: Backup gagal, file SQL kosong."
    rm -f "$BACKUP_DIR/db_$DATE.sql"
    exit 1
fi

# Compress
gzip "$BACKUP_DIR/db_$DATE.sql"

# Hapus backup yang lebih lama dari 7 hari
find $BACKUP_DIR -type f -name "*.sql.gz" -mtime +7 -delete

echo "Backup selesai: db_$DATE.sql.gz"
