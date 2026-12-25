# Changelog — Website Resmi SMP Negeri 2 Lemahabang (Xpendala)

Seluruh perubahan penting pada **Website Resmi SMP Negeri 2 Lemahabang (Xpendala)** dicatat pada berkas ini.

Proyek ini mengikuti aturan **[Semantic Versioning (SemVer)](https://semver.org/)** dengan format **`vMAJOR.MINOR.PATCH`** yang sumber tunggalnya tersimpan pada [`config/app.php`](config/app.php) (`'version'`):

- **MAJOR (`X.0.0`)**: Perubahan arsitektur besar, redesign total antarmuka, atau perubahan yang tidak kompatibel mundur (*breaking changes*).
- **MINOR (`1.X.0`)**: Penambahan fitur, modul, atau halaman baru yang tetap kompatibel dengan versi sebelumnya (*backward-compatible*). Saat angka MINOR naik, angka PATCH kembali ke `0`.
- **PATCH (`1.0.X`)**: Perbaikan bug (*bugfix*), penyesuaian tampilan/responsif ringan, perbaikan teks/typo, optimasi minor, atau patch keamanan tanpa menambah fitur baru.

> **Hak Cipta:** `&copy; 2026 SMP Negeri 2 Lemahabang (Xpendala). All rights reserved.`

---

## [v1.0.1] — 2026-12-25

Pembaruan *patch* kesiapan deployment produksi (**Docker Compose Unified** di VPS Ubuntu 24.04 + Nginx reverse proxy HTTPS):

### Perubahan
- **Reverse Proxy & HTTPS (`bootstrap/app.php`, `app/Providers/AppServiceProvider.php`)**: Mengaktifkan `$middleware->trustProxies(at: '*')` serta `URL::forceScheme('https')` kondisional saat header `X-Forwarded-Proto: https` diterima dari Nginx reverse proxy agar URL aset, Filament/Livewire signed URL, dan callback SSO selalu memakai `https://`.
- **Docker Produksi (`Dockerfile`, `.dockerignore`, `docker/*`)**: Menambahkan konfigurasi container **`php:8.3-fpm-bookworm`** + Nginx + Supervisor lengkap dengan ekstensi wajib Filament (`intl`, `zip`, `gd`, `pdo_mysql`, `opcache`), publikasi aset `filament:assets`, *healthcheck* `/up`, tuning OPcache & PHP-FPM (`pm = dynamic`, `max_children = 18`), pemblokiran eksekusi PHP di `/storage/`, serta hak akses ketat `chmod 750` pada `storage/app/backups`.
- **Bundel Orkestrasi VPS (`deploy/smpn2-stack/`)**: Menambahkan template `docker-compose.yml` terpadu (1 MariaDB 10.11 bersama + 2 container app tanpa ekspos port DB), konfigurasi MariaDB, Nginx Host + rate limit login, contoh `.env` produksi, skrip `git pull` rebuild sekuensial, skrip backup cron harian/mingguan, dan panduan deployment.

---

## [v1.0.0] — 2026-12-23

Rilis perdana stabil (**Baseline Release**) Website Resmi SMP Negeri 2 Lemahabang (Xpendala) meliputi halaman publik responsif, Portal Akademik, Portal Guru terintegrasi SSO 2-arah, Portal Admin Filament 5, serta Portal CBT Ujian Siswa.

### Halaman Publik & Profil Sekolah
- **Beranda Modern & Hero Collage**: Tampilan hero responsif *zero-overlap* dengan bingkai foto utama yang dapat diubah dari Portal Admin, 2 kartu highlight simetris (**Prestasi Juara** & **Eco School**), kartu **Sambutan Kepala Sekolah** yang tersinkronisasi dengan Kepala Sekolah aktif, ringkasan 4 budaya **GIAT** (*Gotong Royong, Inovatif, Aktif, Taqwa*), berita terbaru dengan lencana `BARU`, dan sub-footer copyright resmi beserta lencana versi `v1.0.0`.
- **Profil Kepala Sekolah (Masa ke Masa)**: Spotlight Kepala Sekolah aktif dengan bingkai foto proporsional, tabel biodata resmi sejajar (`NIP/NUPTK`, `Tempat/Tgl Lahir`, `Agama`, `Pangkat/Jabatan`, `Alamat`, `Riwayat Pendidikan` berformat daftar ke bawah, `Masa Jabatan`), kartu **Pesan & Visi Kepemimpinan** (*quotes*), serta linimasa sejarah kepemimpinan sekolah.
- **Informasi Sekolah Lengkap**: Halaman **Visi & Misi**, **Dewan Guru**, **Staf Tata Usaha**, **Fasilitas Sekolah** (status menu aktif akurat), **Ekstrakurikuler**, **Prestasi**, **Galeri**, **Berita & Pengumuman**, **SPMB**, dan **Kontak & Lokasi**, seluruhnya responsif pada desktop, tablet, dan HP dengan perataan teks rapi (*justify*).

### Portal Akademik & Portal Guru (SSO Khusus Guru)
- **Portal Akademik Publik (`/akademik`)**: Katalog materi ajar dan modul pembelajaran lengkap dengan fitur **Lihat PDF** dan **Unduh PDF**.
- **Tombol Navbar `Portal Guru` & Modal Pilihan**: Dialog pilihan untuk masuk ke **Login Portal Web Utama** (`/guru/login`) atau **Login Portal Web Administrasi** (*Web Administrasi Guru*).
- **UI Login Web Utama (`/guru/login`) + Direct Back-Channel SSO**: Form login bawaan Website Utama mendukung **Email atau NIP** + **Kata Sandi** yang diverifikasi langsung ke Web Administrasi Guru melalui API server-to-server bertanda tangan **HMAC-SHA256** (`POST /sso/verify-credentials`), dilengkapi *JIT provisioning* akun guru lokal, *signed one-time handoff* 2-arah (`/sso/to-idp`) menuju Web Administrasi Guru tanpa login ulang, dan Single Logout selektif.
- **Pemisahan Penuh Akun Admin (Non-SSO)**: Akun Administrator Website Utama (`/admin/login`) sepenuhnya terpisah dari alur SSO Guru dan dilindungi pada semua lapis validasi serta Single Logout.

### Portal Admin (`/admin`) & Portal CBT Siswa (`/cbt`)
- **Portal Admin Filament 5**: Pengelolaan Profil Sekolah (termasuk Foto Hero, teks Kartu Highlight, dan URL Web Administrasi Guru), Kepala Sekolah Masa ke Masa, Dewan Guru & Staf TU, Berita & Pengumuman, Materi Ajar (dengan TinyMCE Editor & unggah gambar), Fasilitas, Ekstrakurikuler, Prestasi, Galeri, Manajemen Pengguna (dengan lencana status SSO), serta fitur **Backup & Restore Database / Full `.zip`**.
- **Portal CBT Ujian Siswa (`/cbt`)**: Login NISN siswa, verifikasi token ujian, ruang ujian responsif dengan deteksi pelanggaran *anti-cheat* & *lockdown*, penyimpanan jawaban, penilaian otomatis (*auto-scoring*), serta pengelolaan Bank Soal, Jadwal Ujian, dan Hasil Ujian di Portal Guru & Admin.
