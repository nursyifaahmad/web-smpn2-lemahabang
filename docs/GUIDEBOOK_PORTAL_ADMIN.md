# BUKU PANDUAN ADMINISTRATOR — PORTAL ADMIN WEBSITE UTAMA
## Website Resmi SMP Negeri 2 Lemahabang (Xpendala)

> **Versi Dokumen:** `v1.2.0`  
> **Sasaran Pembaca:** Administrator Utama Website & Operator Sekolah  
> **Alamat Website Utama:** `[URL Website]`  
> **Alamat Login Portal Admin:** `[URL Website]/admin/login`  
> **Kontak Pengelola Sistem:** `[Kontak Admin]`  
> **Hak Cipta:** © 2026 Website Resmi SMP Negeri 2 Lemahabang (Xpendala). *All rights reserved.*

---

## Daftar Isi

- [Alur Urutan Setup Awal Website Sekolah](#alur-urutan-setup-awal-website-sekolah)
- [Bagian Pembuka: Peran Admin Utama & Peta Struktur Panel](#bagian-pembuka-peran-admin-utama--peta-struktur-panel)
- [Bab 1: Kepegawaian & Profil Sekolah](#bab-1-kepegawaian--profil-sekolah)
- [Bab 2: Publikasi & Informasi (`Berita & Pengumuman`, `Galeri Foto & Video`)](#bab-2-publikasi--informasi-berita--pengumuman-galeri-foto--video)
- [Bab 3: Sarana, Kesiswaan, & SPMB](#bab-3-sarana-kesiswaan--spmb)
- [Bab 4: PINTAR — Materi & Modul Ajar (Dikelola Khusus oleh Guru di `/guru`)](#bab-4-pintar--materi--modul-ajar-dikelola-khusus-oleh-guru-di-guru)
- [Bab 5: CBT Harian Mandiri (Dikelola Khusus oleh Guru di `/guru`)](#bab-5-cbt-harian-mandiri-dikelola-khusus-oleh-guru-di-guru)
- [Bab 6: Manajemen Akun Pengguna & Kebijakan SSO (`Pengaturan Sistem`)](#bab-6-manajemen-akun-pengguna--kebijakan-sso-pengaturan-sistem)
- [Bab 7: Backup & Restore Sistem (`Pengaturan Sistem`)](#bab-7-backup--restore-sistem-pengaturan-sistem)
- [Lampiran A: Checklist Setup & Pemeliharaan Admin (1 Halaman)](#lampiran-a-checklist-setup--pemeliharaan-admin-1-halaman)
- [Lampiran B: Tanya Jawab & Solusi Masalah Admin (FAQ)](#lampiran-b-tanya-jawab--solusi-masalah-admin-faq)

---

## Alur Urutan Setup Awal Website Sekolah

1. **Identitas & Hero Beranda** → Menu `Profil & Pengaturan Sekolah` (NPSN, Foto Hero, 2 Kartu Highlight, URL Web Administrasi Guru, Kontak & Medsos).
2. **Kepemimpinan & PTK** → Menu `Kepala Sekolah (Masa ke Masa)` (aktifkan Pejabat Saat Ini) & `Dewan Guru & Staf TU`.
3. **Konten Publik Utama** → Menu `Berita & Pengumuman`, `Fasilitas & Sarana`, `Ekstrakurikuler`, `Prestasi Siswa & Sekolah`, `Galeri Foto & Video`, dan `Informasi SPMB / PPDB`.
4. **Materi PINTAR & CBT** → Dikelola mandiri oleh masing-masing Guru melalui **Portal Guru (`/guru`)** — Admin cukup memantau ringkasannya di Dasbor.
5. **Tata Kelola Akun** → Menu `Manajemen Akun Pengguna` (maksimal **3 akun Admin Utama Website**; akun Guru dikelola terpusat di Portal Administrasi Guru / JurnalGuru).
6. **Cadangan Rutin** → Menu `Backup & Restore` (buat dan unduh cadangan `.sql` / `.zip` secara berkala).

---

## Bagian Pembuka: Peran Admin Utama & Peta Struktur Panel

### 1. Cara Masuk ke Portal Admin
1. Buka alamat **`[URL Website]/admin/login`** melalui browser (tautan login Admin sengaja tidak dipasang di halaman publik demi keamanan).
2. Masukkan **Email** dan **Kata Sandi** akun **Admin Utama Website** Anda, lalu klik **`Masuk`**.
3. **Penting:** Akun Admin Website Utama bersifat **lokal & terpisah penuh dari SSO Guru** (tidak menggunakan akun JurnalGuru).

### 2. Peta Kelompok Menu Sidebar Portal Admin (`/admin`)

| Kelompok Menu | Daftar Menu di Sidebar | Fungsi Utama |
| :--- | :--- | :--- |
| **Utama** | `Dasbor` | Ringkasan statistik sekolah & status akun Anda |
| **Kepegawaian & Profil** | `Kepala Sekolah (Masa ke Masa)`, `Dewan Guru & Staf TU`, `Profil & Pengaturan Sekolah` | Identitas resmi sekolah, sambutan, foto hero, kontak, dan direktori PTK |
| **Publikasi & Informasi** | `Berita & Pengumuman`, `Galeri Foto & Video` | Artikel berita kegiatan, pengumuman, dan dokumentasi visual |
| **Sarana & Kesiswaan** | `Fasilitas & Sarana`, `Ekstrakurikuler`, `Prestasi Siswa & Sekolah` | Sarana prasarana, ekskul, dan catatan prestasi |
| **Kesiswaan & SPMB** | `Informasi SPMB / PPDB` | Alur, syarat, dan jadwal pendaftaran peserta didik baru |
| **Pengaturan Sistem** | `Manajemen Akun Pengguna`, `Backup & Restore` | Kelola akun Admin (maks. 3), pantau status SSO, dan cadangkan sistem |
| **Bantuan & Panduan** | `Panduan Admin` | Buku panduan interaktif Portal Admin & Portal Guru + cetak PDF |

---

## Bab 1: Kepegawaian & Profil Sekolah

### 1. Mengatur `Profil & Pengaturan Sekolah`
Menu ini mengendalikan informasi utama yang tampil di seluruh halaman publik (Navbar, Beranda, Visi-Misi, Kontak, dan Footer):
- **Identitas Utama Sekolah:** Nama sekolah, NPSN, akreditasi, visi, misi, dan deskripsi singkat.
- **Foto Utama & Kartu Beranda (Hero Banner):**
  - Unggah foto utama beranda (tampil bersih tanpa tertimpa kartu).
  - Ubah **Judul & Subjudul Kartu Highlight 1 (Kiri)** (bawaan: *Prestasi Juara* / *Akademik & Seni*) serta **Judul & Subjudul Kartu Highlight 2 (Kanan)** (bawaan: *Eco School* / *Budaya Peduli Sampah*).
- **Tombol Administrasi Guru (Menu Atas):** Isi **URL / Tautan Administrasi Guru** (contoh: `https://jurnalguru.smpn2lemahabang.sch.id`) untuk mengarahkan pilihan **Login Portal Web Administrasi** pada pop-up **Portal Guru** di beranda.
- **Sekretariat & Media Sosial:** Alamat lengkap, nomor telepon, email resmi, peta lokasi, serta tautan Facebook, Instagram, dan YouTube sekolah.

### 2. Mengelola `Kepala Sekolah (Masa ke Masa)`
- **Pejabat Aktif Otomatis Tersinkronisasi ke Beranda:** Kepala Sekolah yang ditandai berstatus **Sedang Menjabat Saat Ini** otomatis tampil pada kartu **Sambutan Kepala Sekolah** di halaman Beranda serta Spotlight utama pada halaman `/profil/kepala-sekolah`.
- **Biodata Resmi & Riwayat Pendidikan:** Isi NIP/NUPTK (otomatis diformat rapi dengan spasi di tampilan publik), tempat/tanggal lahir, agama, pangkat/jabatan, alamat, serta **Riwayat Pendidikan** (tulis satu jenjang per baris, mis. `SD ...`, `SMP ...`, `SMA ...`, `S1 ...` agar tampil berupa daftar ke bawah yang rapi).
- **Quotes & Pesan Inspiratif:** Isi kolom pesan/visi kepemimpinan agar tampil pada kotak kutipan khusus di halaman Kepala Sekolah.

### 3. Mengelola `Dewan Guru & Staf TU`
- Gunakan menu ini untuk menampilkan direktori publik pada halaman `/profil/guru` dan `/profil/staf-tu` (nama, jabatan/mata pelajaran, kategori Guru atau Staf TU, serta foto profil).
- *Catatan:* Menu ini khusus untuk **profil tampilan publik**, bukan akun login. Akun login Guru dikelola terpusat melalui **JurnalGuru (Web Administrasi Guru)**.

---

## Bab 2: Publikasi & Informasi (`Berita & Pengumuman`, `Galeri Foto & Video`)

### 1. Menulis `Berita & Pengumuman`
1. Klik **`Buat Berita / Pengumuman`**.
2. Isi judul, kategori, unggah foto sampul, lalu tulis isi berita lengkap (termasuk menyisipkan gambar jika diperlukan).
3. Aktifkan status publikasi agar tampil di Beranda dan halaman `/berita`.
4. **Lencana Otomatis `BARU`:** Berita yang baru diterbitkan secara otomatis mendapatkan lencana **`BARU`** pada halaman publik agar segera menarik perhatian pengunjung.

### 2. Mengelola `Galeri Foto & Video`
- Unggah dokumentasi kegiatan sekolah beserta judul/keterangan dan kategori agar tampil rapi pada halaman `/galeri`.

---

## Bab 3: Sarana, Kesiswaan, & SPMB

- **`Fasilitas & Sarana`:** Tambah/perbarui daftar ruang belajar, laboratorium, perpustakaan, lapangan, dan sarana sekolah lengkap dengan foto dan deskripsi (tampil di `/fasilitas`).
- **`Ekstrakurikuler`:** Kelola daftar kegiatan pengembangan diri siswa beserta pembina, jadwal latihan, dan foto kegiatan (tampil di `/ekstrakurikuler`).
- **`Prestasi Siswa & Sekolah`:** Catat kejuaraan akademik maupun non-akademik (tingkat kabupaten/provinsi/nasional, peraih, tahun, dan foto dokumentasi — tampil di `/prestasi`).
- **`Informasi SPMB / PPDB`:** Perbarui informasi syarat, jadwal gelombang, kuota, dan alur pendaftaran peserta didik baru setiap tahun ajaran (tampil di `/spmb`).

---

## Bab 4: PINTAR — Materi & Modul Ajar (Dikelola Khusus oleh Guru di `/guru`)

Mulai **`v1.12.0`**, kelompok menu **`Akademik & Pembelajaran`** (`Materi & Modul Ajar (PDF)`) dihapus dari **Portal Admin (`/admin`)** agar pengelolaan konten pembelajaran **PINTAR** (*Pusat Informasi Tugas dan Materi Ajar* — `/akademik`) menjadi wewenang mandiri masing-masing Bapak/Ibu Guru di **Portal Guru (`/guru`)**:
- Guru membuat, mengedit, dan menerbitkan materi TinyMCE maupun berkas **PDF Modul Ajar** (maks. 30 MB) langsung dari akun masing-masing di `/guru`.
- Admin Website Utama tetap dapat memantau ringkasan jumlah materi terbit serta total unduhan siswa pada kartu statistik di halaman **Dasbor** Portal Admin.

---

## Bab 5: CBT Harian Mandiri (Dikelola Khusus oleh Guru di `/guru`)

Mulai **`v1.6.0`**, fitur CBT difungsikan sebagai **Penilaian Harian / Ujian Mandiri masing-masing guru** dengan jadwal tidak serentak. Oleh karena itu:
- Seluruh menu **`CBT & Evaluasi Siswa`** telah **dihapus dari Portal Admin (`/admin`)** agar dasbor Admin fokus pada profil, konten publik, SPMB, akun admin, dan pemeliharaan sistem.
- Setiap guru mengelola **Bank & Butir Soal**, **Jadwal & Sesi Ujian** (termasuk target rombel spesifik), serta **Monitoring & Nilai Siswa** secara mandiri melalui **Portal Guru (`/guru`)**.
- **Data Siswa Kelas & Mata Pelajaran** tidak perlu diinput ulang — keduanya **disinkronkan otomatis** dari **Web Administrasi Guru (JurnalGuru)** saat guru login SSO atau lewat tombol 1-klik **`Sinkron dari Administrasi Guru`**.
- Tugas Admin hanya memastikan **Master Rombel, Data Murid (termasuk NIS/NISN), Mata Pelajaran, dan Kelas Ajar Guru** di **Web Administrasi Guru** selalu mutakhir.

---

## Bab 6: Manajemen Akun Pengguna & Kebijakan SSO (`Pengaturan Sistem`)

Menu **`Manajemen Akun Pengguna`** (`/admin/users`) menerapkan aturan keamanan ketat untuk menyelaraskan Website Utama dengan **Portal Administrasi Guru (JurnalGuru)**:

### 1. Batas Maksimal 3 Akun Admin Utama Website
- Admin Website Utama **hanya dapat membuat akun dengan peran `Admin Utama Website`** (tidak ada pilihan untuk membuat akun berperan `Guru`).
- Jumlah total akun Admin dibatasi keras maksimal **3 akun** (`Kuota Admin Utama Website: X / 3 akun` tampil di bagian atas halaman `/admin/users`).
- Begitu jumlah akun Admin mencapai **3 / 3**, tombol **`Buat Akun Admin`** otomatis disembunyikan dan akses langsung ke `/admin/users/create` diblokir sistem (**403 Forbidden**).
- Peran akun (`Admin Utama` ↔ `Guru`) **dikunci dan tidak dapat ditukar** pada halaman Ubah.

### 2. Proteksi Mutlak Akun `Tertaut SSO` (Akun Guru)
- Seluruh akun Guru dibuat, dikelola, direset kata sandinya, dinonaktifkan (`Off`), atau dihapus secara terpusat di menu **`Master Guru`** pada **Portal Administrasi Guru (JurnalGuru)**.
- Saat guru pertama kali login melalui `/guru/login` atau SSO dari JurnalGuru, akun Guru otomatis disinkronkan ke Website Utama dengan lencana **`Tertaut SSO`**.
- Di halaman `/admin/users` Website Utama, untuk setiap akun **`Tertaut SSO`**:
  - **Bersifat Hanya Lihat (*Read-Only*) & tidak dapat diubah:** Tombol **`Ubah`** disembunyikan dan diganti tombol **`Lihat`** (akses langsung ke `/edit` diblokir `403 Forbidden`).
  - **Tidak dapat dihapus:** Checkbox Hapus Massal dinonaktifkan, tombol Hapus disembunyikan, dan diblokir penuh di sisi server.
  - **Tombol `Reset Password` disembunyikan** (karena kata sandi diverifikasi langsung ke JurnalGuru).

### 3. Perlindungan Admin Aktif & Admin Tunggal
- Anda tidak dapat menghapus **akun Anda sendiri yang sedang login** maupun menghapus **satu-satunya akun Admin yang tersisa**, sehingga panel Admin tidak akan pernah terkunci.

---

## Bab 7: Pengaturan AI Generator Soal CBT & Backup Sistem (`Pengaturan Sistem`)

### 1. Pengaturan AI Generator Soal CBT (`/admin/ai-settings`)
Mulai **`v1.14.0`**, Admin mengelola konfigurasi **AI Generator Soal** secara terpusat agar seluruh Guru dapat menyusun draf soal CBT otomatis tanpa harus mengurus API Key masing-masing:
1. Buka menu **`Pengaturan AI (CBT)`** pada kelompok *Pengaturan Sistem*.
2. Pilih **Penyedia AI** (direkomendasikan **Google Gemini API** dengan model `gemini-2.5-flash` — menyediakan kuota gratis di Google AI Studio serta mampu membaca isi file **PDF Modul PINTAR** maupun unggahan PDF secara langsung; atau beralih ke **OpenAI / Groq / OpenRouter**).
3. Tempel **API Key Rahasia** (otomatis disimpan **terenkripsi** di database dan tidak pernah terlihat oleh Guru), aktifkan sakelar **`Aktifkan Fitur Generate Soal AI`**, serta tentukan **Kuota Harian per Guru** (default `15` kali/hari) dan **Maksimal Soal per Request** (default `40` soal).
4. Klik **`🔌 Uji Koneksi AI`** untuk memverifikasi keabsahan API Key, lalu klik **`💾 Simpan Pengaturan AI`**.
5. Pantau statistik pemakaian harian serta tabel **Riwayat Penggunaan Generate Soal AI** pada bagian bawah halaman.

### 2. Pengaduan Guru & Pengaturan Bot Telegram (`/admin/pengaduan-guru`)
- Menu **`Pengaduan & Bot Telegram`** di kelompok *Pengaturan Sistem* menampilkan seluruh laporan bug & saran fitur dari Guru (dilengkapi badge jumlah tiket `Baru`).
- Admin dapat meninjau screenshot lampiran, mengubah status (`Baru` → `Diproses` → `Selesai` / `Ditolak`), dan menulis **Tanggapan Admin** yang langsung tampil di akun Guru pelapor.
- Pada tab **Pengaturan Bot Telegram**, Admin memasukkan **Bot Token** dari `@BotFather` (disimpan terenkripsi di database) dan **Chat ID** pribadi/grup, lalu menekan **`Uji Kirim Pesan Telegram`**. Notifikasi laporan bug/saran (teks + foto screenshot) serta perubahan status maintenance akan otomatis masuk ke Telegram Anda.

### 3. Mode Maintenance Website (`/admin/maintenance-mode`)
- Gunakan menu **`Mode Maintenance`** di kelompok *Pengaturan Sistem* saat melakukan pembaruan atau perawatan sistem.
- Pilih cakupan penguncian (**Seluruh Website** atau **Khusus Portal Guru, CBT & PINTAR**), sesuaikan judul/pesan & estimasi waktu selesai (WIB), lalu aktifkan. Akses murid & guru otomatis terkunci (HTTP 503), sedangkan **Portal Admin (`/admin`) selalu tetap dapat diakses** dan menampilkan banner merah pengingat selama maintenance menyala.

### 4. Backup & Restore Sistem
Buka menu **`Backup & Restore`** untuk menjaga keamanan data website:
1. **Buat Cadangan Berkala:**
   - **Backup Database (`.sql`):** Mencadangkan seluruh isi tabel database (profil, berita, materi, CBT, pengguna).
   - **Backup Lengkap (`.zip`):** Mencadangkan database sekaligus seluruh berkas media/foto/PDF unggahan.
2. **Unduh & Simpan di Luar Server:** Klik tombol **Unduh** pada berkas cadangan terbaru lalu simpan salinannya di komputer lokal atau penyimpanan awan (Google Drive sekolah).
3. **Pulihkan Sistem (*Restore*):**
   - Dapat memulihkan langsung dari daftar berkas di server atau mengunggah berkas `.sql` / `.zip` dari komputer (maksimal **200 MB**).
   - **Peringatan:** Proses *Restore* menimpa data saat ini — selalu pastikan Anda sudah mengunduh cadangan terbaru sebelum melakukan *Restore*.

---

## Lampiran A: Checklist Setup & Pemeliharaan Admin (1 Halaman)

- [ ] **1. Profil & Hero Beranda:** Periksa NPSN, Akreditasi, Foto Utama Hero, 2 Kartu Highlight Beranda, Kontak, Medsos, dan **URL Web Administrasi Guru** di `Profil & Pengaturan Sekolah`.
- [ ] **2. Kepala Sekolah & PTK:** Pastikan Kepala Sekolah aktif sudah berstatus **Sedang Menjabat Saat Ini** lengkap dengan foto, biodata, riwayat pendidikan berbaris, dan quotes; lengkapi direktori `Dewan Guru & Staf TU`.
- [ ] **3. Konten Publik & SPMB:** Perbarui `Berita & Pengumuman`, `Galeri Foto & Video`, `Fasilitas & Sarana`, `Ekstrakurikuler`, `Prestasi`, dan `Informasi SPMB / PPDB`.
- [ ] **4. Kesiapan CBT (Saat Masa Ujian):** Pastikan `Mata Pelajaran CBT`, `Data Siswa CBT` (NISN & PIN), `Bank & Butir Soal`, dan `Jadwal & Sesi Ujian` (Token & PIN Pengawas) sudah aktif.
- [ ] **5. Audit Akun Admin (Maks. 3):** Cek `Manajemen Akun Pengguna` — pastikan hanya pejabat/operator berwenang yang memegang akun Admin Utama Website (maks. 3 akun) dan seluruh akun Guru berstatus `Tertaut SSO`.
- [ ] **6. Backup Rutin:** Buat **Backup Database** / **Backup Lengkap (`.zip`)** di menu `Backup & Restore` setiap akhir pekan atau sebelum perubahan besar, lalu unduh salinannya.

---

## Lampiran B: Tanya Jawab & Solusi Masalah Admin (FAQ)

| Pertanyaan / Kendala | Solusi Cepat |
| :--- | :--- |
| **Mengapa saya tidak bisa membuat akun Guru baru di Website Utama?** | Pembuatan akun Guru memang **dipusatkan di Portal Administrasi Guru (JurnalGuru → menu `Master Guru`)**. Setelah dibuat di sana, guru cukup langsung masuk di `[URL Website]/guru/login` memakai Email/NIP & kata sandi JurnalGuru — akun Website Utama akan terbentuk otomatis (*Tertaut SSO*). |
| **Mengapa akun Guru berstatus `Tertaut SSO` tidak bisa dihapus atau direset sandinya di sini?** | Demi menjaga kesinkronan data materi/CBT dan mencegah konflik akun SSO, akun `Tertaut SSO` dikunci dari penghapusan dan reset sandi di Website Utama. Untuk memblokir akses seorang guru atau mereset kata sandinya, lakukan dari menu **`Master Guru`** di **JurnalGuru** (tombol `Off` otomatis memblokir kedua portal). |
| **Tombol `Buat Akun Admin` hilang dan `/admin/users/create` menampilkan 403.** | Kuota maksimal **3 akun Admin Utama Website** telah tercapai (`3 / 3`). Jika perlu mengganti pengelola, hapus terlebih dahulu salah satu akun Admin cadangan lain (bukan akun yang sedang Anda gunakan). |
| **Foto atau teks kartu di Hero Beranda belum berubah.** | Pastikan Anda sudah klik **Simpan** pada menu `Profil & Pengaturan Sekolah`, lalu lakukan *hard refresh* browser (`Ctrl + F5`). |
| **Siswa CBT terkunci (`TERKUNCI`) karena keluar aplikasi saat ujian.** | Buka menu **`Monitoring & Nilai Siswa`**, temukan nama siswa berstatus merah `TERKUNCI`, lalu klik tombol **`Buka Kunci`** (atau berikan PIN Buka Kunci Pengawas sesuai pengaturan sesi ujian). |
| **Guru tidak bisa login di `/guru/login` padahal akunnya ada di JurnalGuru.** | Pastikan status akun guru di JurnalGuru sedang **`On` (Aktif)** dan perannya adalah **`Guru`** (bukan Admin JurnalGuru, karena SSO khusus akun Guru). Pastikan pula Email atau NIP diketik tanpa kesalahan. |
