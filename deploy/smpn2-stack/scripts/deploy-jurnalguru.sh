#!/usr/bin/env bash
set -euo pipefail

STACK_DIR="/srv/smpn2-stack"
APP_DIR="${STACK_DIR}/apps/administrasi-guru"
SERVICE="jurnalguru"
CONTAINER="smpn2-jurnalguru"
PULL_FLAG=""

if [[ "${1:-}" == "--pull" ]]; then
    PULL_FLAG="--pull"
    echo "==> Mode --pull aktif: memeriksa pembaruan base image keamanan Node/PHP/Debian..."
fi

if [[ -d "${APP_DIR}/.env" || ! -f "${APP_DIR}/.env" ]]; then
    echo "==> [ERROR] File ${APP_DIR}/.env tidak valid atau belum dibuat." >&2
    exit 1
fi

echo "==> [1/4] Menarik pembaruan terbaru dari GitHub (web-administrasi-guru)..."
git -C "${APP_DIR}" fetch origin main
git -C "${APP_DIR}" pull --ff-only origin main

echo "==> [2/4] Membangun image ${SERVICE} (container lama tetap berjalan selama build)..."
# shellcheck disable=SC2086
docker compose -f "${STACK_DIR}/docker-compose.yml" build ${PULL_FLAG} "${SERVICE}"

echo "==> [3/4] Menukar container ${CONTAINER}..."
docker compose -f "${STACK_DIR}/docker-compose.yml" up -d --no-deps "${SERVICE}"

echo "==> [4/4] Menunggu healthcheck ${CONTAINER} & membersihkan image dangling..."
for i in $(seq 1 24); do
    STATUS=$(docker inspect --format='{{.State.Health.Status}}' "${CONTAINER}" 2>/dev/null || echo "starting")
    if [[ "${STATUS}" == "healthy" ]]; then
        echo "    ${CONTAINER} sehat (healthy)!"
        break
    fi
    echo "    Menunggu... (${i}/24) status=${STATUS}"
    sleep 5
done

if [[ "$(docker inspect --format='{{.State.Health.Status}}' "${CONTAINER}" 2>/dev/null || echo "unknown")" != "healthy" ]]; then
    echo "==> [PERINGATAN] ${CONTAINER} belum healthy. 40 baris log terakhir:" >&2
    docker logs --tail 40 "${CONTAINER}" >&2
    exit 1
fi

docker image prune -f >/dev/null
echo "==> Deploy JurnalGuru selesai."
