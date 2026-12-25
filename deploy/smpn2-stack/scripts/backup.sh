#!/usr/bin/env bash
set -euo pipefail

STACK_DIR="/srv/smpn2-stack"
BACKUP_ROOT="/var/backups/smpn2"
MODE="${1:-db}"
TIMESTAMP="$(date +%Y-%m-%d_%H-%M-%S)"

mkdir -p "${BACKUP_ROOT}/db" "${BACKUP_ROOT}/files"
chmod 700 "${BACKUP_ROOT}" "${BACKUP_ROOT}/db" "${BACKUP_ROOT}/files"

# Muat kredensial database dari /srv/smpn2-stack/.env
set -a
# shellcheck disable=SC1091
source "${STACK_DIR}/.env"
set +a

dump_db() {
    local db_name="$1"
    local target="${BACKUP_ROOT}/db/${db_name}_${TIMESTAMP}.sql.gz"
    local tmp="${target}.tmp"

    docker compose -f "${STACK_DIR}/docker-compose.yml" exec -T \
        -e MYSQL_PWD="${MARIADB_ROOT_PASSWORD}" db \
        mariadb-dump -u root \
        --single-transaction \
        --quick \
        --routines \
        --triggers \
        --default-character-set=utf8mb4 \
        "${db_name}" | gzip -9 > "${tmp}"

    gzip -t "${tmp}"
    mv "${tmp}" "${target}"
    chmod 600 "${target}"
    echo "==> Backup DB sukses: ${target}"
}

if [[ "${MODE}" == "db" || "${MODE}" == "all" ]]; then
    dump_db "${DB_MAIN_NAME:-db_smpn2lemahabang}"
    dump_db "${DB_GURU_NAME:-db_administrasi_guru}"
    find "${BACKUP_ROOT}/db" -type f -name "*.sql.gz" -mtime +14 -delete
fi

if [[ "${MODE}" == "files" || "${MODE}" == "all" ]]; then
    tar -czf "${BACKUP_ROOT}/files/web-utama_storage_${TIMESTAMP}.tar.gz" -C "${STACK_DIR}/data/web-utama" storage
    tar -czf "${BACKUP_ROOT}/files/jurnalguru_storage_${TIMESTAMP}.tar.gz" -C "${STACK_DIR}/data/jurnalguru" storage
    chmod 600 "${BACKUP_ROOT}/files/"*_"${TIMESTAMP}".tar.gz
    find "${BACKUP_ROOT}/files" -type f -name "*.tar.gz" -mtime +28 -delete
    echo "==> Backup file storage sukses (${TIMESTAMP})."
fi
