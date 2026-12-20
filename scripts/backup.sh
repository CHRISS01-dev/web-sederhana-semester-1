#!/bin/sh
set -u

ARCHIVE_PATH="/archive"
TIMESTAMP=$(date +"%Y%m%d_%H%M%S")
DUMP_FILE="db_dump_${TIMESTAMP}.sql"
SECRET_FILE="/run/secrets/db_password"

echo "[$(date)] Proses backup database dimulai..."

# Ambil password database dari Docker secret
if [ ! -f "$SECRET_FILE" ]; then
    echo "File secret tidak ditemukan: $SECRET_FILE"
    exit 1
fi

export PGPASSWORD="$(tr -d '\r\n' < "$SECRET_FILE")"

# Eksekusi pg_dump dan kompres hasilnya
if pg_dump -h db -U app_user app_db > "${ARCHIVE_PATH}/${DUMP_FILE}"; then
    gzip -f "${ARCHIVE_PATH}/${DUMP_FILE}"
    echo "[OK] File backup tersimpan: ${DUMP_FILE}.gz"

    # Hapus file backup yang lebih lama dari 7 hari
    find "$ARCHIVE_PATH" -type f -name "db_dump_*.sql.gz" -mtime +7 -delete
    echo "[OK] Pembersihan backup lama selesai."
else
    echo "[ERROR] Backup database gagal."
    rm -f "${ARCHIVE_PATH}/${DUMP_FILE}"
    exit 1
fi

echo "[$(date)] Proses backup selesai."

# Jadwalkan cron harian jam 02:00
echo '0 2 * * * /bin/sh /backup.sh >> /archive/backup.log 2>&1' > /var/spool/cron/crontabs/root
exec crond -f -l 2