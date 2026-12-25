#!/usr/bin/env bash
set -euo pipefail
trap 'echo "===> [ERROR] Entrypoint gagal pada baris $LINENO saat perintah: $BASH_COMMAND" >&2' ERR

cd /var/www/html

if [ -d .env ]; then
    echo "===> [ERROR FATAL] .env terdeteksi sebagai FOLDER/DIREKTORI!" >&2
    echo "     Buat file .env produksi di host sebelum menjalankan docker compose up." >&2
    exit 1
fi

if [ ! -f .env ]; then
    echo "===> [ERROR FATAL] File .env tidak ditemukan di /var/www/html/.env!" >&2
    echo "     Salin template .env produksi terlebih dahulu sebelum menjalankan container." >&2
    exit 1
fi

echo "==> [1/5] Menyiapkan direktori storage & cache..."
mkdir -p \
    storage/app/public \
    storage/app/backups \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

php artisan config:clear --ansi >/dev/null 2>&1 || true

echo "==> [2/5] Memeriksa APP_KEY..."
if ! grep -qE '^APP_KEY=base64:.+' .env; then
    echo "    APP_KEY kosong -> membuat APP_KEY baru..."
    if ! php artisan key:generate --force --ansi; then
        echo "===> [ERROR FATAL] Gagal menulis APP_KEY ke .env. Isi APP_KEY secara manual di host." >&2
        exit 1
    fi
else
    echo "    APP_KEY sudah tersedia."
fi

echo "==> [3/5] Menunggu koneksi database MariaDB siap..."
php -r '
$lines = file(".env", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
$env = [];
foreach ($lines as $line) {
    $line = trim($line);
    if ($line === "" || str_starts_with($line, "#") || !str_contains($line, "=")) continue;
    [$k, $v] = explode("=", $line, 2);
    $env[trim($k)] = trim(trim($v), "\"'\''");
}
$host = getenv("DB_HOST") ?: ($env["DB_HOST"] ?? "db");
$port = getenv("DB_PORT") ?: ($env["DB_PORT"] ?? "3306");
$db   = getenv("DB_DATABASE") ?: ($env["DB_DATABASE"] ?? "db_smpn2lemahabang");
$user = getenv("DB_USERNAME") ?: ($env["DB_USERNAME"] ?? "root");
$pass = getenv("DB_PASSWORD") !== false ? getenv("DB_PASSWORD") : ($env["DB_PASSWORD"] ?? "");

for ($i = 1; $i <= 30; $i++) {
    try {
        new PDO("mysql:host={$host};port={$port};dbname={$db}", $user, $pass, [
            PDO::ATTR_TIMEOUT => 3,
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
        echo "    Database MariaDB terhubung!\n";
        exit(0);
    } catch (Throwable $e) {
        echo "    Percobaan {$i}/30: menunggu MariaDB ({$host}:{$port})...\n";
        sleep(2);
    }
}
fwrite(STDERR, "Gagal terhubung ke database setelah 30 percobaan.\n");
exit(1);
'

echo "==> [4/5] Menghubungkan symlink storage & menjalankan migrasi..."
rm -rf public/storage
ln -sfn /var/www/html/storage/app/public /var/www/html/public/storage
php artisan migrate --force --ansi

echo "==> [5/5] Mengoptimalkan cache produksi & hak akses..."
php artisan config:cache --ansi
php artisan route:cache --ansi
php artisan view:cache --ansi
php artisan event:cache --ansi

chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache
chmod -R 750 /var/www/html/storage/app/backups

echo "==> Website Utama SMPN 2 Lemahabang siap melayani request!"
exec "$@"
