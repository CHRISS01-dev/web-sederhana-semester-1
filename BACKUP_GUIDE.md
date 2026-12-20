# Panduan Backup & Restore Database

Dokumentasi backup dan restore PostgreSQL (`app_db`) untuk proyek **Web Orang Ganteng**.

## 1. Backup di Docker Compose

- **Service:** `wog-backup`
- **Script:** `scripts/backup.sh`
- **Folder backup:** `./backup/`
- **Jadwal otomatis:** Setiap hari jam 02:00 (Asia/Makassar)

Backup manual:
docker exec wog-backup /bin/sh /backup.sh

Restore database:
gunzip -c ./backup/db_dump_YYYYMMDD_HHMMSS.sql.gz | docker exec -i wog-db psql -U app_user -d app_db

## 2. Backup di Kubernetes

- **File:** `k8s/05-backup-cronjob.yaml`
- **Namespace:** `web-orang-ganteng`
- **CronJob:** `db-backup`

Backup manual:
kubectl create job --from=cronjob/db-backup manual-backup -n web-orang-ganteng

Cek status backup:
kubectl get cronjobs,jobs -n web-orang-ganteng