#!/bin/bash
# Script untuk backup database
# Jalankan menggunakan cron: 0 2 * * * /path/to/backup.sh

BACKUP_DIR="/var/backups/peduli-donasi"
DATE=$(date +%Y-%m-%d_%H-%M-%S)
DB_CONTAINER="peduli-donasi-db" # Sesuaikan jika beda
DB_USER="peduli_donasi"
DB_PASS="secret" # Atau ambil dari file env
DB_NAME="peduli_donasi"

mkdir -p "$BACKUP_DIR"

echo "Mulai backup database..."
docker exec $DB_CONTAINER /usr/bin/mysqldump -u$DB_USER -p$DB_PASS $DB_NAME > "$BACKUP_DIR/db_$DATE.sql"

# Compress
gzip "$BACKUP_DIR/db_$DATE.sql"

# Hapus backup yang lebih lama dari 7 hari
find $BACKUP_DIR -type f -name "*.sql.gz" -mtime +7 -delete

echo "Backup selesai: db_$DATE.sql.gz"
