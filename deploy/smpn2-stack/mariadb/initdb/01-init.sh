#!/usr/bin/env bash
set -euo pipefail

# Dijalankan otomatis SEKALI oleh image mariadb:10.11 saat /var/lib/mysql masih kosong.
# Membuat 2 database & 2 user terisolasi agar Website Utama dan JurnalGuru tidak saling mengakses DB.

MYSQL_PWD="${MARIADB_ROOT_PASSWORD}" mariadb -u root <<-EOSQL
    CREATE DATABASE IF NOT EXISTS \`${DB_MAIN_NAME}\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
    CREATE USER IF NOT EXISTS '${DB_MAIN_USER}'@'%' IDENTIFIED BY '${DB_MAIN_PASS}';
    GRANT ALL PRIVILEGES ON \`${DB_MAIN_NAME}\`.* TO '${DB_MAIN_USER}'@'%';

    CREATE DATABASE IF NOT EXISTS \`${DB_GURU_NAME}\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
    CREATE USER IF NOT EXISTS '${DB_GURU_USER}'@'%' IDENTIFIED BY '${DB_GURU_PASS}';
    GRANT ALL PRIVILEGES ON \`${DB_GURU_NAME}\`.* TO '${DB_GURU_USER}'@'%';

    FLUSH PRIVILEGES;
EOSQL

echo "==> [initdb] Database ${DB_MAIN_NAME} & ${DB_GURU_NAME} beserta user terisolasi berhasil dibuat."
