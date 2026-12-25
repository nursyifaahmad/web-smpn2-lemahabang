# Project Rules — Website Resmi SMP Negeri 2 Lemahabang

## 1. Aturan Semantic Versioning (SemVer) — WAJIB
Proyek ini menggunakan standar **Semantic Versioning (`vMAJOR.MINOR.PATCH`)** dengan sumber tunggal versi pada `config/app.php` (`'version'`).

Setiap kali melakukan perubahan kode fungsional, antarmuka (UI), konfigurasi aplikasi, atau perbaikan bug pada proyek ini, wajib menentukan jenis kenaikan versi dan memperbarui **dua berkas berikut secara bersamaan**:
1. **`config/app.php`** — perbarui nilai default pada `'version' => env('APP_VERSION', 'X.Y.Z')`.
2. **`CHANGELOG.md`** — tambahkan entri versi baru beserta tanggal (`YYYY-MM-DD`) dan ringkasan perubahannya di bagian paling atas (di atas entri versi sebelumnya).

### Pedoman Kenaikan Versi
- **MAJOR (`X.0.0`)**: Perombakan arsitektur besar, redesign total antarmuka, migrasi framework besar, atau *breaking changes*. Saat MAJOR naik, MINOR dan PATCH di-reset ke `0`.
- **MINOR (`1.X.0`)**: Penambahan fitur baru, modul baru, halaman/menu baru, atau peningkatan kapabilitas baru yang tetap kompatibel mundur (*backward-compatible*). Saat MINOR naik, PATCH di-reset ke `0`.
- **PATCH (`1.0.X`)**: Perbaikan bug (*bugfix*), penyesuaian UI/responsif ringan, perbaikan typo/copywriting, optimasi minor, atau patch keamanan tanpa menambah fitur baru.

### Pengecualian
- Perubahan murni pada dokumentasi internal non-rilis, catatan percakapan, atau berkas `.env` lokal tidak perlu menaikkan versi aplikasi kecuali diminta secara eksplisit.
- Jika beberapa perubahan dikerjakan dalam satu permintaan/fitur yang sama, cukup lakukan **1 kali** kenaikan versi (pilih level tertinggi di antara perubahan dalam batch tersebut: `MAJOR > MINOR > PATCH`).

## 2. Batasan Arsitektur & Keamanan Proyek
- **SSO Khusus Akun Guru**: Integrasi SSO dengan Web Administrasi Guru hanya berlaku untuk akun `role = guru`. Akun `role = admin` harus selalu login secara terpisah (lokal di `/admin/login`) dan terlindungi dari penautan SSO maupun Single Logout.
- **UI Login Portal Guru**: Halaman `/guru/login` harus tetap menggunakan tampilan UI Login bawaan Website Utama (Filament) dengan verifikasi *back-channel* HMAC-SHA256 — jangan mengalihkan paksa ke tampilan login Web Administrasi Guru.
- **Database Pengujian Lokal**: PHPUnit pada proyek ini berjalan terhadap database MySQL lokal (`db_smpn2lemahabang`); setiap pengujian yang menulis/mengubah data wajib membungkus mutasi di dalam `DB::beginTransaction()` dan `DB::rollBack()`.
- **Git Auto Commit & Push**: Sesuai instruksi permanen pengguna, setelah perubahan kode/fitur selesai dikerjakan dan seluruh pengujian otomatis lolos (pastikan tidak ada berkas sensitif seperti `.env`, backup `.sql`/`.zip`, atau cache lokal yang ikut ter-stage), langsung lakukan `git commit` dengan pesan konvensional yang jelas dan `git push origin main`.
