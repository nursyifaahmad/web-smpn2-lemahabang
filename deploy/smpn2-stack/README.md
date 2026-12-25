# Panduan Deployment VPS Ubuntu 24.04 — Docker Compose Unified

Panduan ini men-deploy **Website Utama (`smpn2lemahabang.sch.id`)** dan **JurnalGuru (`jurnalguru.smpn2lemahabang.sch.id`)** di **1 VPS KVM Ubuntu 24.04 (2 vCPU, 4 GB RAM, 80 GB Disk)**. Setiap langkah dilengkapi perintah **Verifikasi** dan hasil yang diharapkan (*pass criteria*).

---

## 0. Sebelum Mulai (Di Windows, GitHub & RumahWeb)

1. *(Opsional)* Nyalakan MySQL di XAMPP lalu jalankan test Website Utama:
   ```powershell
   cd "d:\Antigravity Project\Web SMPN 2 Lemahabang"
   php vendor/bin/phpunit tests/Feature/SsoClientTest.php tests/Feature/SchoolWebTest.php
   ```
2. **Revoke PAT GitHub lama** (*GitHub → Settings → Developer settings → Personal access tokens*), lalu bersihkan URL remote lokal:
   ```powershell
   git -C "d:\Antigravity Project\Web SMPN 2 Lemahabang" remote set-url origin https://github.com/nursyifaahmad/web-smpn2-lemahabang.git
   ```
3. **Commit & push** kedua repo ke branch `main` di GitHub (pastikan tidak ada `.env`, `.sql`, `.zip` ter-stage).
4. **DNS RumahWeb** — pada menu *Manajemen DNS* `smpn2lemahabang.sch.id`, tambahkan 3 `A Record` (TTL `3600` atau `14400`) mengarah ke `<IP_PUBLIK_VPS>`:
   - Kolom Domain **dikosongkan** *(atau `@` bila form menolak kosong)* → `<IP_PUBLIK_VPS>`
   - Kolom Domain **`www`** → `<IP_PUBLIK_VPS>`
   - Kolom Domain **`jurnalguru`** → `<IP_PUBLIK_VPS>`
   *(Hapus/edit record lama `@`/`www` jika sebelumnya mengarah ke IP hosting lama.)*
5. **Siapkan SSH Key di Windows** (jika belum ada):
   ```powershell
   Get-ChildItem "$HOME\.ssh\*.pub" -ErrorAction SilentlyContinue
   ssh-keygen -t ed25519 -C "deploy-smpn2"   # jalankan hanya jika belum punya (Enter 3x bila tanpa passphrase)
   Get-Content "$HOME\.ssh\id_ed25519.pub" | Set-Clipboard
   Get-Content "$HOME\.ssh\id_ed25519.pub"
   ```
   *(Cukup salin file `.pub` — jangan pernah membagikan file `id_ed25519` tanpa `.pub`.)*

**Verifikasi Langkah 0:**
```powershell
git -C "d:\Antigravity Project\Web SMPN 2 Lemahabang" remote get-url origin
git -C "d:\Antigravity Project\Web SMPN 2 Lemahabang" status --short
git -C "d:\Antigravity Project\Web Administrasi Guru" status --short
nslookup smpn2lemahabang.sch.id 1.1.1.1
nslookup www.smpn2lemahabang.sch.id 1.1.1.1
nslookup jurnalguru.smpn2lemahabang.sch.id 1.1.1.1
```
- **Harapan:** URL remote tidak mengandung token (`ghp_...`); `git status --short` kosong; commit terbaru muncul di GitHub (tanpa file `.env`/`.sql`/`.zip`); ketiga hasil `nslookup` mengembalikan `<IP_PUBLIK_VPS>`; public key diawali `ssh-ed25519 AAAA...`.

---

## 1. Hardening Dasar VPS Ubuntu 24.04 (Login sebagai `root` pertama kali)

```bash
apt update && apt full-upgrade -y
apt install -y unattended-upgrades curl git unzip ufw fail2ban chrony logrotate tar gzip ca-certificates

# Timezone WIB & NTP (wajib agar HMAC SSO TTL=60s tidak meleset)
timedatectl set-timezone Asia/Jakarta
systemctl enable --now chrony

# Cek jenis disk (ROTA=1 pada KVM virtio bisa tetap SSD/NVMe di sisi host)
lsblk -d -o name,rota,size,model

# Swap 2 GB (pengaman build Docker & lonjakan CBT)
# Catatan: VPS RumahWeb Ubuntu 24.04 biasanya sudah punya /swapfile 256M aktif.
swapon --show && grep swap /etc/fstab
# Jika sudah ada /swapfile < 2G, ganti ke 2G:
swapoff /swapfile && rm -f /swapfile
fallocate -l 2G /swapfile && chmod 600 /swapfile && mkswap /swapfile && swapon /swapfile
# Pastikan hanya ada 1 baris /swapfile di /etc/fstab (tambahkan hanya jika belum ada):
grep -q '^/swapfile ' /etc/fstab || echo '/swapfile swap swap defaults 0 0' >> /etc/fstab
sysctl -w vm.swappiness=10
echo 'vm.swappiness=10' > /etc/sysctl.d/99-swap.conf

# Buat user non-root `nursyifa` (tekan Enter untuk melewati Room Number, Work Phone, dll., lalu Y)
adduser nursyifa
usermod -aG sudo nursyifa

# Pasang SSH public key laptop ke user nursyifa
mkdir -p /home/nursyifa/.ssh && chmod 700 /home/nursyifa/.ssh
nano /home/nursyifa/.ssh/authorized_keys   # paste 1 baris isi id_ed25519.pub
chmod 600 /home/nursyifa/.ssh/authorized_keys
chown -R nursyifa:nursyifa /home/nursyifa/.ssh

# UFW & Fail2ban
ufw default deny incoming && ufw default allow outgoing
ufw allow OpenSSH
ufw allow 80/tcp
ufw allow 443/tcp
ufw enable
systemctl enable --now fail2ban
```

Uji login `ssh nursyifa@<IP_VPS>` di **terminal kedua** terlebih dahulu. Setelah berhasil, matikan login password & root:

```bash
# Gunakan prefix 00- agar dibaca lebih dulu dari 50-cloud-init.conf (OpenSSH memakai aturan first-match wins)
sudo tee /etc/ssh/sshd_config.d/00-hardening.conf >/dev/null <<'EOF'
PermitRootLogin no
PasswordAuthentication no
PubkeyAuthentication yes
EOF
sudo rm -f /etc/ssh/sshd_config.d/99-hardening.conf
sudo sshd -t && sudo systemctl reload ssh
sudo sshd -T | grep -E '^(permitrootlogin|passwordauthentication|pubkeyauthentication) '
```

**Verifikasi Langkah 1:**
```bash
timedatectl status
swapon --show && cat /proc/sys/vm/swappiness && free -h && grep swap /etc/fstab
id nursyifa
ls -la /home/nursyifa/.ssh && wc -l /home/nursyifa/.ssh/authorized_keys
sudo ufw status verbose
sudo systemctl is-active fail2ban
# Dari terminal baru di Windows:
ssh -o PubkeyAuthentication=no nursyifa@<IP_VPS>
ssh root@<IP_VPS>
```
- **Harapan:** `Time zone: Asia/Jakarta (WIB, +0700)` & `System clock synchronized: yes`; `/swapfile` `2G` aktif, swappiness `10`, hanya **1 baris** `/swapfile` di `/etc/fstab`; `id nursyifa` menampilkan grup `sudo`; `authorized_keys` = `-rw-------` berisi `1` baris; `ufw` berstatus `active` (`deny incoming`, hanya `OpenSSH`, `80/tcp`, `443/tcp` `ALLOW IN`); `fail2ban` = `active`; login tanpa SSH key & login `root` sama-sama ditolak (`Permission denied (publickey)`), sementara `ssh nursyifa@<IP_VPS>` berhasil dan `sudo whoami` = `root`.

---

## 2. Install Docker Engine, Compose v2, Nginx Host & Certbot

```bash
install -m 0755 -d /etc/apt/keyrings
curl -fsSL https://download.docker.com/linux/ubuntu/gpg -o /etc/apt/keyrings/docker.asc
chmod a+r /etc/apt/keyrings/docker.asc
echo "deb [arch=$(dpkg --print-architecture) signed-by=/etc/apt/keyrings/docker.asc] https://download.docker.com/linux/ubuntu $(. /etc/os-release && echo "$VERSION_CODENAME") stable" | tee /etc/apt/sources.list.d/docker.list >/dev/null

apt update
apt install -y docker-ce docker-ce-cli containerd.io docker-buildx-plugin docker-compose-plugin nginx certbot python3-certbot-nginx
usermod -aG docker nursyifa
```

*(Logout lalu login kembali sebagai `nursyifa` agar grup `docker` aktif.)*

**Verifikasi Langkah 2:**
```bash
groups nursyifa
docker --version && docker compose version
docker run --rm hello-world
sudo systemctl is-active nginx
certbot --version
```
- **Harapan:** `groups nursyifa` mengandung `docker`; `docker compose version` menampilkan `v2.x`; `hello-world` berjalan **tanpa `sudo`** dan mencetak `Hello from Docker!`; `nginx` = `active`; versi `certbot` tampil.

---

## 3. Siapkan `/srv/smpn2-stack` & Clone Kedua Repo Publik

```bash
sudo mkdir -p /srv/smpn2-stack/{apps,data/mariadb,data/web-utama/{storage,backups,logs},data/jurnalguru/{storage,backups,logs},mariadb/conf.d,mariadb/initdb,scripts}
sudo chown -R nursyifa:nursyifa /srv/smpn2-stack

git clone --branch main https://github.com/nursyifaahmad/web-smpn2-lemahabang.git /srv/smpn2-stack/apps/web-utama
git clone --branch main https://github.com/nursyifaahmad/web-administrasi-guru.git /srv/smpn2-stack/apps/administrasi-guru

cp /srv/smpn2-stack/apps/web-utama/deploy/smpn2-stack/docker-compose.yml /srv/smpn2-stack/docker-compose.yml
cp /srv/smpn2-stack/apps/web-utama/deploy/smpn2-stack/mariadb/conf.d/99-smpn2.cnf /srv/smpn2-stack/mariadb/conf.d/
cp /srv/smpn2-stack/apps/web-utama/deploy/smpn2-stack/mariadb/initdb/01-init.sh /srv/smpn2-stack/mariadb/initdb/
cp /srv/smpn2-stack/apps/web-utama/deploy/smpn2-stack/scripts/*.sh /srv/smpn2-stack/scripts/
chmod +x /srv/smpn2-stack/mariadb/initdb/01-init.sh /srv/smpn2-stack/scripts/*.sh
```

**Verifikasi Langkah 3:**
```bash
ls -la /srv/smpn2-stack/docker-compose.yml /srv/smpn2-stack/apps/web-utama/Dockerfile /srv/smpn2-stack/apps/administrasi-guru/Dockerfile
ls -la /srv/smpn2-stack/mariadb/initdb/ /srv/smpn2-stack/scripts/
git -C /srv/smpn2-stack/apps/web-utama log -n 1 --oneline
git -C /srv/smpn2-stack/apps/administrasi-guru log -n 1 --oneline
docker compose -f /srv/smpn2-stack/docker-compose.yml config --quiet && echo "COMPOSE VALID"
```
- **Harapan:** Semua file ada; semua skrip `.sh` memiliki izin eksekusi (`-rwxr-xr-x`); hash commit terakhir cocok dengan GitHub. *(Catatan: `docker compose config` dijalankan setelah Langkah 4 agar variabel `.env` terisi; bila dijalankan sekarang akan muncul peringatan variabel belum diisi — itu normal.)*

---

## 4. Buat `.env` MariaDB & `.env` Produksi Kedua Aplikasi

Generate secret acak:
```bash
openssl rand -hex 20   # ulangi 3x: MARIADB_ROOT_PASSWORD, DB_MAIN_PASS, DB_GURU_PASS
openssl rand -hex 32   # 1x: SSO_SHARED_SECRET (SAMA PERSIS di kedua app)
```

Salin & isi 3 berkas `.env` (**WAJIB sebelum `docker compose up`**):
```bash
cp /srv/smpn2-stack/apps/web-utama/deploy/smpn2-stack/.env.mariadb.example /srv/smpn2-stack/.env
cp /srv/smpn2-stack/apps/web-utama/deploy/smpn2-stack/web-utama.env.production.example /srv/smpn2-stack/apps/web-utama/.env
cp /srv/smpn2-stack/apps/web-utama/deploy/smpn2-stack/jurnalguru.env.production.example /srv/smpn2-stack/apps/administrasi-guru/.env

chmod 600 /srv/smpn2-stack/.env
# 4. Edit satu per satu (isi password DB yang cocok & SSO_SHARED_SECRET identik)
nano /srv/smpn2-stack/.env
nano /srv/smpn2-stack/apps/web-utama/.env
nano /srv/smpn2-stack/apps/administrasi-guru/.env

# 5. Isi APP_KEY acak langsung di host (aman jika .env dikunci chmod 640)
MAIN_KEY="base64:$(openssl rand -base64 32)"
GURU_KEY="base64:$(openssl rand -base64 32)"
sed -i "s|^APP_KEY=.*|APP_KEY=${MAIN_KEY}|" /srv/smpn2-stack/apps/web-utama/.env
sed -i "s|^APP_KEY=.*|APP_KEY=${GURU_KEY}|" /srv/smpn2-stack/apps/administrasi-guru/.env
unset MAIN_KEY GURU_KEY

# 6. Kunci izin .env app (tetap bisa dibaca www-data UID 33 di container)
sudo chown nursyifa:33 /srv/smpn2-stack/apps/web-utama/.env /srv/smpn2-stack/apps/administrasi-guru/.env
chmod 640 /srv/smpn2-stack/apps/web-utama/.env /srv/smpn2-stack/apps/administrasi-guru/.env
```

**Verifikasi Langkah 4:**
```bash
ls -la /srv/smpn2-stack/.env /srv/smpn2-stack/apps/web-utama/.env /srv/smpn2-stack/apps/administrasi-guru/.env
stat -c "%a" /srv/smpn2-stack/.env
grep -rn "GANTI_" /srv/smpn2-stack/.env /srv/smpn2-stack/apps/web-utama/.env /srv/smpn2-stack/apps/administrasi-guru/.env || echo "TIDAK ADA PLACEHOLDER"
diff -q <(grep '^SSO_SHARED_SECRET=' /srv/smpn2-stack/apps/web-utama/.env) <(grep '^SSO_SHARED_SECRET=' /srv/smpn2-stack/apps/administrasi-guru/.env) && echo "SSO SECRET IDENTIK"
grep '^AUTO_SEED_IF_EMPTY=' /srv/smpn2-stack/apps/administrasi-guru/.env
docker compose -f /srv/smpn2-stack/docker-compose.yml config --quiet && echo "COMPOSE VALID"
```
- **Harapan:** Ketiga `.env` berupa file biasa (`-rw...`, bukan folder `d...`); izin `.env` MariaDB = `600`; output `TIDAK ADA PLACEHOLDER`; output `SSO SECRET IDENTIK`; `AUTO_SEED_IF_EMPTY=false`; output `COMPOSE VALID`.

---

## 5. Nyalakan MariaDB & Migrasi Data Lokal dari Windows

Di VPS, jalankan `db` saja dulu agar `01-init.sh` membuat 2 DB & 2 user terisolasi:
```bash
cd /srv/smpn2-stack
docker compose up -d db
docker compose ps
mkdir -p /tmp/migration
```

**Verifikasi MariaDB Siap:**
```bash
set -a && source /srv/smpn2-stack/.env && set +a
docker compose exec -T -e MYSQL_PWD="$MARIADB_ROOT_PASSWORD" db mariadb -u root -e "SHOW DATABASES; SELECT User, Host FROM mysql.user WHERE User IN ('u_smpn2_web','u_jurnalguru');"
```
- **Harapan:** `smpn2-mariadb` berstatus `Up ... (healthy)`; kedua database (`db_smpn2lemahabang`, `db_administrasi_guru`) dan kedua user (`u_smpn2_web`, `u_jurnalguru`) tampil.

Di **Windows PowerShell** lokal (pastikan MySQL XAMPP menyala — gunakan `--result-file=` agar encoding murni UTF-8, **jangan** pakai `>` karena PowerShell 5.1 mengubah output ke UTF-16 LE!):
```powershell
New-Item -ItemType Directory -Force D:\migration_tmp
& "C:\xampp\mysql\bin\mysqldump.exe" -u root --single-transaction --routines --triggers --default-character-set=utf8mb4 --result-file="D:\migration_tmp\db_smpn2lemahabang.sql" db_smpn2lemahabang
& "C:\xampp\mysql\bin\mysqldump.exe" -u root --single-transaction --routines --triggers --default-character-set=utf8mb4 --result-file="D:\migration_tmp\db_administrasi_guru.sql" db_administrasi_guru

tar --exclude="livewire-tmp" -czf D:\migration_tmp\main_storage_public.tar.gz -C "d:\Antigravity Project\Web SMPN 2 Lemahabang\storage\app" public
tar -czf D:\migration_tmp\guru_storage_public.tar.gz -C "d:\Antigravity Project\Web Administrasi Guru\storage\app" public
```

**Verifikasi Arsip Lokal (Sebelum Upload):**
```powershell
Get-ChildItem D:\migration_tmp | Select-Object Name, Length
[System.IO.File]::ReadAllBytes("D:\migration_tmp\db_smpn2lemahabang.sql")[0..2] | ForEach-Object { '{0:X2}' -f $_ }
```
- **Harapan:** Keempat file ada dan ukuran > 0 byte (`main_storage_public.tar.gz` ±39–40 MB; `guru_storage_public.tar.gz` ±457 byte jika belum ada file upload di JurnalGuru — itu normal). Tiga byte pertama `.sql` adalah **`2D 2D 20`** (`-- ` UTF-8), **bukan** `FF FE` (UTF-16).

Upload ke VPS:
```powershell
scp D:\migration_tmp\* nursyifa@<IP_VPS>:/tmp/migration/
```

Kembali di **VPS** — normalisasi collation (jika perlu), import DB & ekstrak storage:
```bash
sed -i 's/utf8mb4_0900_ai_ci/utf8mb4_unicode_ci/g' /tmp/migration/*.sql

set -a && source /srv/smpn2-stack/.env && set +a
docker compose -f /srv/smpn2-stack/docker-compose.yml exec -T -e MYSQL_PWD="$MARIADB_ROOT_PASSWORD" db mariadb -u root db_smpn2lemahabang < /tmp/migration/db_smpn2lemahabang.sql
docker compose -f /srv/smpn2-stack/docker-compose.yml exec -T -e MYSQL_PWD="$MARIADB_ROOT_PASSWORD" db mariadb -u root db_administrasi_guru < /tmp/migration/db_administrasi_guru.sql

tar -xzf /tmp/migration/main_storage_public.tar.gz --strip-components=1 -C /srv/smpn2-stack/data/web-utama/storage
tar -xzf /tmp/migration/guru_storage_public.tar.gz --strip-components=1 -C /srv/smpn2-stack/data/jurnalguru/storage
sudo chown -R 33:33 /srv/smpn2-stack/data/web-utama/storage /srv/smpn2-stack/data/web-utama/backups /srv/smpn2-stack/data/web-utama/logs
sudo chown -R 33:33 /srv/smpn2-stack/data/jurnalguru/storage /srv/smpn2-stack/data/jurnalguru/backups /srv/smpn2-stack/data/jurnalguru/logs
```

**Verifikasi Langkah 5 (Import DB & Storage):**
```bash
docker compose -f /srv/smpn2-stack/docker-compose.yml exec -T -e MYSQL_PWD="$MARIADB_ROOT_PASSWORD" db mariadb -u root -e "
  SELECT 'main_users' AS tbl, COUNT(*) AS jml FROM db_smpn2lemahabang.users
  UNION ALL SELECT 'main_posts', COUNT(*) FROM db_smpn2lemahabang.posts
  UNION ALL SELECT 'guru_users', COUNT(*) FROM db_administrasi_guru.users;
"
du -sh /srv/smpn2-stack/data/web-utama/storage /srv/smpn2-stack/data/jurnalguru/storage
ls -ln /srv/smpn2-stack/data/web-utama/storage
```
- **Harapan:** Jumlah baris `main_users`, `main_posts`, dan `guru_users` sesuai data lokal (bukan `0`); ukuran `web-utama/storage` ±40 MB; kepemilikan UID:GID = `33 33`. Setelah terverifikasi, hapus folder sementara:
```bash
rm -rf /tmp/migration && ls /tmp/migration 2>&1 || true
```

---

## 6. Build & Jalankan Kedua Container Secara Sekuensial

```bash
cd /srv/smpn2-stack
docker compose build web-utama && docker compose up -d web-utama
docker compose build jurnalguru && docker compose up -d jurnalguru
```

**Verifikasi Langkah 6:**
```bash
docker compose ps
curl -fsSI http://127.0.0.1:4020/up
curl -fsSI http://127.0.0.1:4010/up
docker exec smpn2-web-utama php -v | head -n 1
docker exec smpn2-jurnalguru php -v | head -n 1
docker exec smpn2-web-utama stat -c "%a %U:%G" storage/app/backups
docker exec smpn2-jurnalguru stat -c "%a %U:%G" storage/app/backups
docker exec smpn2-web-utama php artisan migrate:status
docker exec smpn2-jurnalguru php artisan migrate:status
docker exec smpn2-web-utama php artisan about | grep -E "Environment|Debug Mode|Laravel Version"
docker exec smpn2-jurnalguru php artisan about | grep -E "Environment|Debug Mode|Laravel Version"
```
- **Harapan:** Ketiga container (`smpn2-mariadb`, `smpn2-web-utama`, `smpn2-jurnalguru`) berstatus `Up ... (healthy)`; kedua `/up` mengembalikan `HTTP/1.1 200 OK`; keduanya `PHP 8.3.x`; `storage/app/backups` = `750 www-data:www-data`; semua migrasi berstatus `Ran`; `Environment: production` & `Debug Mode: OFF`.

---

## 7. Konfigurasi Nginx Host & SSL Certbot

```bash
sudo cp /srv/smpn2-stack/apps/web-utama/deploy/smpn2-stack/nginx/rate-limit.conf /etc/nginx/conf.d/rate-limit.conf
sudo cp /srv/smpn2-stack/apps/web-utama/deploy/smpn2-stack/nginx/smpn2lemahabang.sch.id.conf /etc/nginx/sites-available/smpn2lemahabang.sch.id
sudo cp /srv/smpn2-stack/apps/web-utama/deploy/smpn2-stack/nginx/jurnalguru.smpn2lemahabang.sch.id.conf /etc/nginx/sites-available/jurnalguru.smpn2lemahabang.sch.id

sudo rm -f /etc/nginx/sites-enabled/default
sudo ln -sf /etc/nginx/sites-available/smpn2lemahabang.sch.id /etc/nginx/sites-enabled/
sudo ln -sf /etc/nginx/sites-available/jurnalguru.smpn2lemahabang.sch.id /etc/nginx/sites-enabled/

sudo nginx -t && sudo systemctl reload nginx

# Pastikan DNS Langkah 0 sudah mengarah ke VPS, lalu terbitkan SSL:
sudo certbot --nginx -d smpn2lemahabang.sch.id -d www.smpn2lemahabang.sch.id
sudo certbot --nginx -d jurnalguru.smpn2lemahabang.sch.id
```

**Verifikasi Langkah 7:**
```bash
sudo nginx -t
sudo certbot certificates
sudo certbot renew --dry-run
sudo ss -tulpn
curl -fsSI https://smpn2lemahabang.sch.id/up
curl -fsSI https://jurnalguru.smpn2lemahabang.sch.id/up
curl -sI http://smpn2lemahabang.sch.id | grep -iE 'HTTP/|location:'
curl -sI https://www.smpn2lemahabang.sch.id | grep -iE 'HTTP/|location:'
curl -s -o /dev/null -w "main .env=%{http_code}\n" https://smpn2lemahabang.sch.id/.env
curl -s -o /dev/null -w "guru .env=%{http_code}\n" https://jurnalguru.smpn2lemahabang.sch.id/.env
curl -s -o /dev/null -w "main composer=%{http_code}\n" https://smpn2lemahabang.sch.id/composer.json
docker exec smpn2-web-utama curl -fsSI https://jurnalguru.smpn2lemahabang.sch.id/up
docker exec smpn2-jurnalguru curl -fsSI https://smpn2lemahabang.sch.id/up
```
- **Harapan:** `nginx -t` `ok`/`successful`; kedua sertifikat `VALID`; `renew --dry-run` sukses; di `ss -tulpn` **tidak ada port `3306`**, port `4010` & `4020` **hanya `127.0.0.1`**, hanya `22`/`80`/`443` publik; kedua HTTPS `/up` `200`; `http://` & `www` redirect `301` ke `https://smpn2lemahabang.sch.id/`; `.env` dan `composer.json` mengembalikan `403` atau `404`; kedua tes `docker exec ... curl` (hairpin SSO) mengembalikan `200`.

*(Setelah HTTPS stabil, aktifkan baris `Strict-Transport-Security` di kedua vhost Nginx lalu `sudo nginx -t && sudo systemctl reload nginx`.)*

---

## 8. Pasang Backup Otomatis Cron

```bash
sudo cp /srv/smpn2-stack/apps/web-utama/deploy/smpn2-stack/cron/smpn2-backup /etc/cron.d/smpn2-backup
sudo chmod 644 /etc/cron.d/smpn2-backup
sudo /srv/smpn2-stack/scripts/backup.sh all
```

**Verifikasi Langkah 8:**
```bash
ls -lh /var/backups/smpn2/db /var/backups/smpn2/files
gzip -t /var/backups/smpn2/db/*.sql.gz && echo "DB BACKUP VALID"
tar -tzf /var/backups/smpn2/files/web-utama_storage_*.tar.gz | head -n 5
cat /etc/cron.d/smpn2-backup
```
- **Harapan:** Terdapat 2 file `.sql.gz` & 2 file `.tar.gz` (izin `-rw-------`, ukuran > 0); `DB BACKUP VALID`; isi archive menampilkan `storage/...`; keesokan harinya cek `/var/log/smpn2-backup.log` ada catatan backup otomatis pukul `02:00 WIB`. *(Rekomendasi: sinkronkan `/var/backups/smpn2/` ke Google Drive sekolah memakai `rclone`.)*

---

## 9. Verifikasi Akhir (DB URL, Resource & Uji Browser E2E)

```bash
# Audit sisa URL dev di DB
set -a && source /srv/smpn2-stack/.env && set +a
docker compose -f /srv/smpn2-stack/docker-compose.yml exec -T -e MYSQL_PWD="$MARIADB_ROOT_PASSWORD" db mariadb -u root -e "
  SELECT id, teacher_admin_url FROM db_smpn2lemahabang.school_profiles;
  SELECT id, title FROM db_smpn2lemahabang.posts WHERE content LIKE '%localhost%' OR content LIKE '%127.0.0.1%' OR content LIKE '%an.my.id%';
"

# Cek RAM & disk aktual
free -h && docker stats --no-stream && df -h
```
- **Harapan:** `teacher_admin_url` bernilai `https://jurnalguru.smpn2lemahabang.sch.id`; query `posts` tidak mengembalikan sisa URL `localhost`/`127.0.0.1`/`an.my.id`; RAM idle ±1,0–1,4 GB; sisa disk masih sangat lega (~70+ GB).

**Uji Manual di Browser (Checklist):**
- [ ] Beranda, Profil Kepala Sekolah, Berita, Galeri, & PDF Portal Akademik tampil lengkap tanpa gambar rusak.
- [ ] Login `/admin/login` di Website Utama masuk `/admin` (non-SSO); logout tidak memengaruhi sesi JurnalGuru.
- [ ] Modal **Portal Guru** mengarah ke `https://jurnalguru.smpn2lemahabang.sch.id`.
- [ ] Login `/guru/login` (UI Filament Website Utama) → verifikasi back-channel HMAC-SHA256 → masuk `/guru`.
- [ ] Klik menuju Web Administrasi Guru (`/sso/to-idp`) → langsung login tanpa input ulang password.
- [ ] Uji **Single Logout** → kedua sesi Guru keluar bersih.
- [ ] Ekspor **PDF (DomPDF)** & **Excel (PhpSpreadsheet)** di JurnalGuru berhasil.
- [ ] Alur **CBT (`/cbt`)**: login NISN, token, simpan jawaban, deteksi pelanggaran, selesai & nilai tampil.
- [ ] Buat 1 backup in-app di Admin Website Utama & 1 di Admin JurnalGuru (tanpa restore menimpa produksi).
- [ ] Hapus `D:\migration_tmp` di Windows (`Remove-Item -Recurse -Force D:\migration_tmp`) dan pastikan `Test-Path D:\migration_tmp` = `False`.

---

## 10. Update Kode Rutin (`git pull` Rebuild) & Patch Bulanan

```bash
# Update Website Utama
/srv/smpn2-stack/scripts/deploy-web-utama.sh

# Update JurnalGuru
/srv/smpn2-stack/scripts/deploy-jurnalguru.sh

# Patch keamanan base image (disarankan sebulan sekali)
/srv/smpn2-stack/scripts/deploy-web-utama.sh --pull
/srv/smpn2-stack/scripts/deploy-jurnalguru.sh --pull

# Update minor MariaDB (lakukan saat jam sepi setelah backup!)
sudo /srv/smpn2-stack/scripts/backup.sh db
cd /srv/smpn2-stack && docker compose pull db && docker compose up -d db
```

**Verifikasi Langkah 10:**
- **Harapan:** Skrip berakhir dengan `healthy` & `Deploy ... selesai.`; cek versi terbaru tampil di sub-footer website (`v1.0.x` / `v1.1.x`) dan `docker compose ps` tetap 3/3 `healthy`.
