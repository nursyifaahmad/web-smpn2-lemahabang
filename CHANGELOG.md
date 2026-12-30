# Changelog — Website Resmi SMP Negeri 2 Lemahabang (Xpendala)

Seluruh perubahan penting pada **Website Resmi SMP Negeri 2 Lemahabang (Xpendala)** dicatat pada berkas ini.

Proyek ini mengikuti aturan **[Semantic Versioning (SemVer)](https://semver.org/)** dengan format **`vMAJOR.MINOR.PATCH`** yang sumber tunggalnya tersimpan pada [`config/app.php`](config/app.php) (`'version'`):

- **MAJOR (`X.0.0`)**: Perubahan arsitektur besar, redesign total antarmuka, atau perubahan yang tidak kompatibel mundur (*breaking changes*).
- **MINOR (`1.X.0`)**: Penambahan fitur, modul, atau halaman baru yang tetap kompatibel dengan versi sebelumnya (*backward-compatible*). Saat angka MINOR naik, angka PATCH kembali ke `0`.
- **PATCH (`1.0.X`)**: Perbaikan bug (*bugfix*), penyesuaian tampilan/responsif ringan, perbaikan teks/typo, optimasi minor, atau patch keamanan tanpa menambah fitur baru.

> **Hak Cipta:** `&copy; 2026 SMP Negeri 2 Lemahabang (Xpendala). All rights reserved.`

---

## [v1.15.0] — 2026-12-30

Penambahan fitur baru (*minor*, *backward-compatible*): **Menu Log Update, Menu Pengaduan & Saran Guru (+ Notifikasi Bot Telegram), serta Fitur Mode Maintenance Web di Portal Admin**.

### Fitur Baru
- **Menu `Log Update` Otomatis (`ChangelogService`, `UpdateLogs`, `/guru/log-update` & `/admin/log-update`)**:
  - Membaca dan mem-parse `CHANGELOG.md` secara otomatis menjadi linimasa rilis modern di bawah grup *Bantuan & Panduan* lengkap dengan badge versi aktif, lencana jenis kenaikan SemVer (`Rilis Besar`, `Fitur Baru`, `Perbaikan / Patch`), badge `TERBARU`, filter kategori, dan pencarian cepat.
- **Menu `Pengaduan & Saran` Guru + Notifikasi Bot Telegram Real-Time (`TeacherFeedback`, `ManageTeacherFeedback`, `TelegramNotificationService`, `FeedbackReport`, `TelegramSetting`)**:
  - **Portal Guru (`/guru/pengaduan`)**: Formulir pelaporan bug dan usulan fitur lengkap dengan pilihan kategori, urgensi, menu/area terkait, unggahan screenshot bukti (maks. 4 MB), kode tiket otomatis (`WU-YYYYMMDD-XXX`), serta riwayat status dan balasan resmi Admin.
  - **Portal Admin (`/admin/pengaduan-guru`)**: Halaman terpadu di grup *Pengaturan Sistem* (eksklusif Admin + badge jumlah laporan `Baru`) untuk meninjau laporan, melihat screenshot, mengubah status (`Baru`/`Diproses`/`Selesai`/`Ditolak`), menulis balasan Admin, mengirim ulang ke Telegram, serta mengelola **Bot Token terenkripsi**, **Chat ID**, **Topic/Thread ID**, dan tombol **`Uji Kirim Pesan Telegram`**.
  - **Notifikasi Bot Telegram**: Mengirim pesan HTML terformat berlabel **`[PORTAL WEB UTAMA]`** sekaligus foto screenshot (`sendPhoto`) bila ada lampiran; mendukung 1 Bot yang sama dengan Web Administrasi Guru.
- **Fitur `Mode Maintenance Web` Anti-Lockout Admin (`MaintenanceMode`, `MaintenanceSetting`, `CheckMaintenanceMode`, `maintenance.blade.php`)**:
  - Menu baru **`Mode Maintenance`** (`/admin/maintenance-mode`, eksklusif Admin + badge merah `AKTIF` dan banner pengingat di puncak Portal Admin) dengan pilihan cakupan (`Kunci Seluruh Website` atau `Khusus Portal Guru, CBT & PINTAR`), judul/pesan kustom, perkiraan waktu selesai (WIB), pratinjau langsung, dan opsi notifikasi status ke Bot Telegram.
  - Saat aktif, akses murid (`/cbt`, `/akademik`), guru (`/guru`), dan pengunjung (sesuai cakupan) menampilkan layar pemeliharaan resmi **HTTP 503** (atau JSON 503 untuk AJAX), sementara `/admin/*` dan akun `Admin Utama` selalu lolos agar tidak pernah terkunci.
- **Database, Konfigurasi & Panduan**: Migrasi `2026_12_30_113000_create_feedback_telegram_and_maintenance_tables.php`, `config/telegram.php`, `.env.example`, serta pembaruan Buku Panduan Admin & Guru (`docs/GUIDEBOOK_PORTAL_*`).

---

## [v1.14.0] — 2026-12-30

Penambahan fitur baru (*minor*, *backward-compatible*): **Generator Soal CBT Otomatis Berbasis AI di Portal Guru & Pengaturan AI Terpusat di Portal Admin**.

### Fitur Baru
- **Mesin AI Generator Soal Multi-Provider (`app/Services/CbtAiQuestionGeneratorService.php`, `config/ai.php`, `app/Models/AiSetting.php`, `app/Models/CbtAiGenerationLog.php`)**:
  - Mendukung **Google Gemini API** (default `gemini-2.5-flash` dengan Structured JSON Output dan pembacaan file **PDF secara native**) serta arsitektur *driver-based* yang siap beralih kapan saja ke **OpenAI (ChatGPT)** maupun layanan **OpenAI-Compatible** (**Groq**, **OpenRouter**, **DeepSeek**, dll.) tanpa dependensi Composer tambahan.
  - Dilengkapi **auto-batching** otomatis (maks. 15 soal per panggilan dengan konteks anti-duplikasi), **sanitasi HTML anti-XSS** (`RichTextSanitizer`), validasi ketat tepat 1 kunci jawaban benar pada Pilihan Ganda (4 atau 5 opsi), serta pencatatan log & **kuota harian per guru**.
- **Pengaturan AI Terpusat & Terenkripsi di Portal Admin (`app/Filament/Pages/AiSettings.php`, `resources/views/filament/pages/ai-settings.blade.php`)**:
  - Menu baru **`Pengaturan AI (CBT)`** di bawah kelompok *Pengaturan Sistem* (terisolasi khusus `role = admin`).
  - API Key disimpan **terenkripsi** di database (dengan fallback `.env` & tampilan termasking), dilengkapi tombol **`Uji Koneksi AI`**, pengatur **Kuota Harian per Guru**, panduan singkat Google AI Studio, serta statistik & tabel riwayat pemakaian AI.
- **Integrasi Penuh di Wizard Bank & Butir Soal Portal Guru (`InteractsWithQuestionBankWizard.php`, `cbt-question-bank-wizard.blade.php`)**:
  - **Langkah 2**: Tombol **`✨ Generate Soal Otomatis (AI)`** dengan pilihan 3 sumber bahan (**Topik/Kisi-kisi Teks**, **Modul Ajar PDF PINTAR**, atau **Unggah PDF/TXT** maks. 10 MB), level kognitif (*Campuran / Mudah / Sedang / HOTS*), dan pilihan 4 atau 5 opsi PG.
  - **Langkah 3**: Tombol **`✨ Isi Slot Kosong (AI)`** pada Peta Nomor (melengkapi nomor kosong tanpa menimpa soal buatan guru) dan **`✨ Buat Ulang No. X (AI)`** pada soal aktif dengan auto-remount editor TinyMCE.
- **Database & Panduan**: Migrasi `2026_12_30_093000_create_ai_settings_and_generation_logs_tables.php`, pembaruan `.env.example`, serta pembaruan Buku Panduan Portal Admin & Portal Guru (`docs/GUIDEBOOK_PORTAL_*`).

---

## [v1.13.1] — 2026-12-29

Penyesuaian tata letak & keseimbangan visual (*patch*): **Penyeimbangan Hero Beranda — Foto Utama Sejajar Teks hingga Tombol CTA & 4 Kartu Highlight dalam 1 Baris Penuh**.

### Perubahan UI
- **Tata Letak Hero Beranda (`resources/views/pages/home.blade.php`, `resources/views/layouts/app.blade.php`)**:
  - Mengeluarkan strip 4 kartu statistik (*Akreditasi*, *Guru*, *Staf TU*, *Adiwiyata*) dari kolom kiri menjadi baris selebar kontainer utama (`col-12 col-sm-6 col-lg-3`) sehingga tampil rapi dalam **1 baris penuh** di desktop (`>= 992px`), 2×2 di tablet, dan 1 kolom lega di HP.
  - Menerapkan penyelarasan vertikal `align-items-lg-stretch` dan `.hero-photo-card` pada baris atas Hero agar tepi atas foto gedung sekolah sejajar dengan badge *Portal Resmi SMP Negeri 2 Lemahabang* dan tepi bawahnya sejajar dengan tombol *Info Pendaftaran Murid Baru*.
  - Menyesuaikan padding Hero dan tipografi kartu statistik pada layar desktop menengah (`992px–1199px`) agar teks/nomor SK panjang tidak terpotong.

---

## [v1.13.0] — 2026-12-29

Peningkatan tampilan & konfigurasi (*minor*, *backward-compatible*): **Pemisahan Kartu Statistik Jumlah Guru dan Staf TU pada Beranda & Portal Admin**.

### Perubahan
- **Kartu Statistik Beranda (`resources/views/pages/home.blade.php`)**: Memisahkan kartu statistik `Guru & Staf` yang sebelumnya digabung menjadi dua kartu terpisah — **Dewan Guru** (`{guru} Guru` / `Tenaga Pendidik`) dan **Staf TU** (`{staf} Staf TU` / `Tenaga Kependidikan`) — dalam tata letak 4 kartu simetris (grid 2×2 pada tablet/desktop dan 1 kolom lega pada layar HP kecil) berdampingan dengan kartu **Akreditasi** dan **Adiwiyata**.
- **Model & Migrasi (`app/Models/SchoolProfile.php`, `database/migrations/2026_12_29_131000_add_stat_staff_card_to_school_profiles_table.php`)**: Menambahkan kolom `stat_4_title` dan `stat_4_subtitle` pada tabel `school_profiles` untuk pengaturan kartu Staf TU (dengan fallback otomatis jumlah Staf TU dan subjudul `Tenaga Kependidikan`), memperbarui subjudul bawaan kartu Guru menjadi `Tenaga Pendidik`, serta menambahkan dukungan placeholder `{guru}` (dan `{total}` untuk kompatibilitas mundur) serta `{staf}`/`{staff}`.
- **Portal Admin (`app/Filament/Resources/SchoolProfiles/Schemas/SchoolProfileForm.php`)**: Memperbarui bagian **Kartu Statistik Beranda (4 Kartu Highlight)** di menu *Profil & Pengaturan Sekolah* sehingga Admin dapat mengatur judul dan subjudul keempat kartu (Akreditasi, Dewan Guru, Staf TU, dan Highlight Keempat) secara terpisah dan fleksibel.

---

## [v1.12.2] — 2026-12-27

Pembaruan data & tampilan (*patch*): **Pembaruan Email Resmi Sekolah menjadi `info@smpn2lemahabang.sch.id`**.

### Perubahan
- **Email Resmi Sekolah (`database/migrations/2026_12_27_142500_update_official_email_in_school_profiles.php`, `DatabaseSeeder`, `pages/kontak.blade.php`, `partials/footer.blade.php`)**: Memperbarui email resmi sekolah dari `smpn02la@gmail.com` menjadi **`info@smpn2lemahabang.sch.id`** pada database `school_profiles` (otomatis diterapkan melalui migrasi saat deploy), seeder bawaan, halaman Kontak (`/kontak`), dan Footer website.

---

## [v1.12.1] — 2026-12-27

Penyesuaian UI responsif ringan (*patch*): **Merapikan Judul Header Halaman `Penerimaan Murid Baru (SPMB/PPDB)` Agar Tampil Satu Baris Utuh**.

### Perubahan UI
- **Header Breadcrumb & Halaman SPMB (`resources/views/partials/breadcrumb.blade.php`, `resources/views/pages/spmb.blade.php`)**: Memperlebar wadah header halaman (`max-width: 1140px`), menerapkan ukuran tipografi adaptif `clamp(1.45rem, 3vw, 2.45rem)`, dan membungkus `(SPMB/PPDB)` dengan `text-nowrap` sehingga judul tampil utuh dalam satu baris di layar desktop serta `(SPMB/PPDB)` tidak pernah terpotong menjadi dua baris di layar HP.

---

## [v1.12.0] — 2026-12-27

Pembaruan struktur panel (*minor*, *backward-compatible*): **Penghapusan Menu `Akademik & Pembelajaran` dari Portal Admin (Dikelola Khusus oleh Guru di Portal Guru)**.

### Perubahan & Isolasi Akses
- **Hapus Menu `Akademik & Pembelajaran` dari Portal Admin (`AdminPanelProvider`, `AcademicMaterialResource`)**:
  - Menghapus `AcademicMaterialResource` (`Materi & Modul Ajar (PDF)`) dari daftar resource `AdminPanelProvider`, sehingga kelompok menu dropdown **`Akademik & Pembelajaran`** hilang dari sidebar `/admin` dan rute `/admin/academic-materials*` tidak lagi tersedia (`404 Not Found`).
  - Menambahkan penguncian `AcademicMaterialResource::canAccess()` khusus `role = guru` pada panel `guru`, sehingga pengelolaan materi ajar **PINTAR** (`/akademik`) sepenuhnya menjadi wewenang mandiri masing-masing Guru di **Portal Guru (`/guru`)** (selaras dengan pemisahan CBT pada `v1.6.0`).
- **Sinkronisasi Buku Panduan Admin (`docs/GUIDEBOOK_PORTAL_ADMIN.*`)**: Memperbarui peta menu sidebar dan Bab 4 agar menjelaskan bahwa pengelolaan **PINTAR (`Materi & Modul Ajar (PDF)`)** dilakukan oleh Guru melalui `/guru`.

---

## [v1.11.1] — 2026-12-26

Penyesuaian UI ringan (*patch*): **Menyeragamkan Gaya Menu Dropdown `Portal` di Navbar Seperti `Profil` dan `Kesiswaan`**.

### Perubahan UI
- **Dropdown `Portal` Polos (`resources/views/partials/navbar.blade.php`, `resources/views/layouts/app.blade.php`)**: Mengubah menu **`Portal`** dari tombol berwarna hijau menjadi tautan dropdown navbar polos (`nav-item dropdown` / `nav-link dropdown-toggle`) yang seragam dengan **`Profil`** dan **`Kesiswaan`**, serta mendukung buka-tutup mulus lewat klik maupun hover (`.dropdown-menu.show`) sambil tetap menyisakan 2 tombol CTA ringkas **`PINTAR`** dan **`CBT`** di sisi kanan.

---

## [v1.11.0] — 2026-12-26

Pembaruan fitur minor (*backward-compatible*): **Pembaruan Navbar Publik dengan Dropdown `Portal` (`Guru` & `Admin (Web Utama)`), Rebranding `PINTAR`, serta Tombol Langsung `CBT`**.

### Fitur Baru & Perubahan UI
- **Dropdown Menu `Portal` (`resources/views/partials/navbar.blade.php`)**: Menggabungkan akses login ke dalam satu tombol dropdown **`Portal`** yang saat diklik menampilkan pilihan **`Guru`** (membuka modal pilihan *Login Portal Web Utama* & *Login Portal Web Administrasi* SSO) serta **`Admin (Web Utama)`** (mengarah ke `/admin/login`).
- **Rebranding `Portal Akademik` menjadi `PINTAR` (`navbar.blade.php`, `pages/akademik/index.blade.php`, `pages/akademik/show.blade.php`, `footer.blade.php`)**: Mengubah label tombol dan judul halaman `/akademik` menjadi **PINTAR** (*Pusat Informasi Tugas dan Materi Ajar*) dengan tetap mempertahankan kompatibilitas penuh rute `/akademik`.
- **Tombol Langsung `CBT` (`navbar.blade.php`, `layouts/app.blade.php`, `footer.blade.php`)**: Menambahkan tombol **`CBT`** (aksen biru `.btn-cbt`) di navbar dan tautan footer yang mengarah langsung ke portal ujian siswa `/cbt`.

---

## [v1.10.5] — 2026-12-26

Perbaikan bug (*patch*): **Sinkronisasi Otomatis Badge Akreditasi pada Footer Website dengan Data Profil Sekolah di Portal Admin**.

### Perbaikan Bug
- **Badge Akreditasi Dinamis di Footer (`resources/views/partials/footer.blade.php`)**: Mengganti teks statis `Akreditasi A` pada bagian footer website publik agar membaca kolom `accreditation` dari `SchoolProfile` secara dinamis (`Akreditasi {{ $profile->accreditation }}`), sehingga perubahan nilai Akreditasi di Portal Admin (mis. `B` atau `A`) langsung tampil seragam di seluruh halaman pengunjung website.

---

## [v1.10.4] — 2026-12-26

Penyempurnaan tabel & pengurutan (*patch*): **Urutan Alfabet Otomatis & Kolom Nomor pada Data Dewan Guru & Staf TU**.

### Perubahan
- **Tabel & Form Dewan Guru & Staf TU (`TeacherStaffTable`, `TeacherStaffForm`, `TeacherStaff`)**:
  - Menghapus kolom **`Urutan`** (`sort_order`) pada tabel serta input `Urutan Tampilan` pada form, dan mengganti pengurutan default di Portal Admin maupun halaman publik (`/`, `/profil/guru`, `/profil/staf-tu`) menjadi **otomatis berdasarkan alfabet (`name` A–Z)**.
  - Menambahkan kolom **`No`** (nomor urut otomatis berkesinambungan antar halaman via `rowIndex()`) tepat di antara kolom checkbox dan kolom **Foto**.
  - Memperbaiki tampilan avatar kolom **Foto** menggunakan `photo_url` agar foto bawaan (`assets/img/avatar-2.png`) maupun unggahan storage tidak tampil sebagai ikon gambar rusak.

---

## [v1.10.3] — 2026-12-25

Perbaikan bug (*patch*): **Favicon Logo SMP Negeri 2 Lemahabang pada Tab Browser & Logo Brand Portal Admin/Guru Kini Tampil Konsisten di HTTPS (Reverse Proxy)**.

### Perbaikan Bug
- **URL Favicon & Logo Brand *Root-Relative* (`AdminPanelProvider`, `GuruPanelProvider`, `AppServiceProvider`, `layouts/app.blade.php`, `cbt/layout.blade.php`)**:
  - Mengubah `->favicon(...)`, `->brandLogo(...)`, dan skrip TinyMCE pada `AdminPanelProvider` & `GuruPanelProvider` dari `asset(...)` (yang sebelumnya dievaluasi terlalu dini saat fase `register()` sebelum `TrustProxies`/`URL::forceScheme('https')` sehingga menghasilkan URL `http://` yang diblokir *mixed-content* di browser HTTPS dan menyebabkan ikon bola dunia muncul di tab browser) menjadi path *root-relative* (`/favicon-32x32.png?v=3`, `/assets/img/logo-xpendala.png`).
  - Menambahkan tag favicon lintas browser lengkap (`icon 32x32`, `icon 192x192`, `apple-touch-icon 180x180`, dan `shortcut icon /favicon.ico?v=3`) pada seluruh halaman Portal Admin, Portal Guru, Website Publik, dan Portal CBT.

---

## [v1.10.2] — 2026-12-25

Penyesuaian UI ringan (*patch*): **Menghaluskan Gaya Sidebar Portal Admin & Guru (Tanpa Outline Kaku & Teks Lebih Ringan)**.

### Perubahan UI
- **Sidebar Halus & Modern (`resources/views/filament/components/sidebar-styles.blade.php`)**: Menghapus border/outline dan garis aksen kiri tebal pada header dropdown maupun menu aktif, mengganti label grup dari kapital tebal menjadi semi-tebal natural (`font-weight: 600`) dengan latar warna tipis lembut, serta menipiskan garis pemandu sub-menu menjadi `1px` halus agar tampilan jauh lebih luwes di Tema Terang maupun Tema Gelap.

---

## [v1.10.1] — 2026-12-25

Penyesuaian UI ringan (*patch*): **Pembeda Warna Halus antara Dropdown Grup Menu & Sub-Menu pada Sidebar Portal Admin dan Portal Guru**.

### Perubahan UI
- **Gaya Sidebar Portal Admin & Guru (`resources/views/filament/components/sidebar-styles.blade.php`, `app/Providers/AppServiceProvider.php`)**:
  - Memberikan aksen warna lembut berbasis warna tema panel (Cyan/Teal di Portal Admin, Emerald di Portal Guru) pada tombol header **Dropdown Grup Menu** (`border-left: 3px`, latar lembut, label tebal kapital ringkas, dan ikon panah berwarna tema).
  - Menambahkan garis pemandu vertikal tipis (*connector line*) dan indentasi rapi pada daftar sub-menu di bawah setiap dropdown serta memperjelas sorotan kartu pada menu aktif — responsif penuh pada **Tema Terang** maupun **Tema Gelap**.

---

## [v1.10.0] — 2026-12-25

Perbaikan bug gambar soal CBT tidak tampil di layar siswa serta penambahan fitur minor (*backward-compatible*): **Perbesar Gambar (*Tap-to-Enlarge*) & Zoom In / Zoom Out di Ruang Ujian Siswa**.

### Perbaikan Bug (*Bugfix*)
- **Perbaikan Gambar Unggahan TinyMCE Hilang di Ruang Ujian Siswa (`cbt-question-bank-wizard.blade.php`, `tiny-editor.blade.php`, `AcademicController`, `RichTextSanitizer`, `CbtController`)**:
  - Mematikan konversi path relatif bawaan TinyMCE (`relative_urls: false`, `remove_script_host: true`, `convert_urls: false`, `image_uploadtab: true`) serta menyinkronkan event `ExecCommand`, `ObjectResized`, dan `NodeChange` agar gambar hasil unggah/paste tidak lagi diubah menjadi `../../storage/...` (yang sebelumnya terhapus `src`-nya oleh sanitizer keamanan atau gagal dimuat karena beda kedalaman URL antara `/guru` dan `/cbt/exam/{id}/room`).
  - Mengubah respons `uploadEditorImage` dan lampiran gambar soal/opsi di `CbtController::room()` menjadi URL *root-relative* `/storage/...` sehingga stabil di HTTP, HTTPS, localhost, maupun domain produksi.
  - Menambahkan normalisasi otomatis di `RichTextSanitizer::normalizeStorageUrl()` agar gambar lama dengan path relatif (`../../storage/...`, `storage/...`, atau `http://localhost:8000/storage/...`) otomatis dipulihkan menjadi `/storage/...`.

### Fitur Baru
- **Perbesar Gambar & Zoom In / Zoom Out untuk Murid (`resources/views/cbt/room.blade.php`)**:
  - Gambar pada teks pertanyaan maupun pilihan jawaban A–E tampil rapi berukuran kompak dengan lencana **`🔍 Perbesar`**; mengetuk/klik sekali pada gambar (tanpa sengaja mengubah pilihan jawaban) langsung membuka **Lightbox Perbesar Gambar** yang aman terhadap *anti-cheat fullscreen*.
  - Dilengkapi kontrol **Zoom Out (`−`)**, indikator persentase (**`50%`–`400%`**), **Zoom In (`+`)**, **Reset (`↺`)**, **Cubit 2 Jari (*Pinch-to-Zoom*)**, **Geser (*Drag/Pan*)** saat diperbesar, **Double-Tap / Double-Click** (`100%` ↔ `200%`), serta **Scroll Wheel** di laptop/PC.

---

## [v1.9.0] — 2026-12-25

Penambahan fitur minor (*backward-compatible*): **Export Rekapitulasi Nilai CBT ke Excel (`.xlsx`) & PDF Berkop Resmi Sekolah, Filter Kelas, serta Pembersihan Tombol `Buat Pengerjaan Ujian`**.

### Fitur Baru & Peningkatan Keamanan
- **Export Nilai Excel (`.xlsx`) & PDF Berkop Resmi (`CbtScoreExportService`, `CbtScoreExportController`, `resources/views/exports/cbt-scores-pdf.blade.php`, `routes/web.php`)**:
  - Menambahkan tombol **`Export Excel`** (format `.xlsx` asli via `openspout/openspout` dengan header berwarna, lebar kolom proporsional, format numerik nilai `0.0`, proteksi *Excel Formula Injection*, dan tabel ringkasan statistik) dan **`Export PDF`** (format A4 berkop resmi SMP Negeri 2 Lemahabang via `barryvdh/laravel-dompdf` lengkap dengan logo Pemda & sekolah, tabel berulang per halaman, statistik kelas, dan kolom tanda tangan Guru Mata Pelajaran).
  - Dilengkapi modal pilihan filter yang ramah guru: **Paket Ujian**, **Kelas / Rombel**, **Status Pengerjaan**, **Urutan Data**, serta opsi **Sertakan Siswa Kelas yang Belum Mengerjakan** (muncul sebagai `Belum Mulai` untuk memudahkan pengecekan ujian susulan).
  - Endpoint ekspor `/guru/cbt-export/excel` dan `/guru/cbt-export/pdf` dilindungi autentikasi khusus `role = guru` dan isolasi kepemilikan bank soal (anti-IDOR `403 Forbidden`).
- **Pembersihan Monitoring & Filter Kelas (`CbtStudentAttemptResource`, `ListCbtStudentAttempts`, `CbtStudentAttemptsTable`)**:
  - Menghapus tombol & rute **`Buat Pengerjaan Ujian`** (`canCreate() => false`) serta rute edit manual (`canEdit() => false`) karena data pengerjaan siswa dibuat otomatis oleh sistem saat siswa masuk ke `/cbt` dengan token ujian (aksi aman **`Buka Kunci`** dan **`Reset Sesi`** tetap tersedia).
  - Menambahkan filter **Kelas / Rombel** langsung pada tabel **Monitoring & Nilai CBT**.
- **Sinkronisasi Buku Panduan (`docs/GUIDEBOOK_PORTAL_GURU.*`)**: Memperbarui Bab 5 dan Lampiran A dengan panduan filter kelas serta langkah ekspor nilai CBT ke Excel dan PDF.

---

## [v1.8.0] — 2026-12-25

Penambahan fitur minor (*backward-compatible*): **Text Editor Bergaya Microsoft Word (TinyMCE) pada Form Pertanyaan Soal & Pilihan Jawaban (A–E) CBT**.

### Fitur Baru & Peningkatan Keamanan
- **Editor MS Word di Wizard Bank Soal (`resources/views/filament/pages/cbt-question-bank-wizard.blade.php`, `InteractsWithQuestionBankWizard`)**: Mengganti input teks polos pada **Teks Pertanyaan Soal** (toolbar lengkap MS Word) dan seluruh **Pilihan Jawaban A–E** (toolbar ringkas MS Word) dengan **TinyMCE 7 lokal berbahasa Indonesia**, mendukung pangkat (`x²`), indeks (`H₂O`), simbol Matematika/IPA (`charmap`), tabel, daftar, warna teks, tulisan Arab (RTL/LTR), sisip/tempel gambar langsung (`Ctrl + V`), serta sinkronisasi instan (`CbtTiny.flush`) sebelum perpindahan nomor.
- **Sanitasi HTML Aman & Deteksi Konten Kaya (`app/Support/RichTextSanitizer.php`, `CbtQuestion`, `AcademicController`)**: Menambahkan sanitasi HTML berbasis DOM untuk mempertahankan format MS Word sembari membersihkan tag/atribut XSS (`<script>`, `on*=`, `javascript:`), mendeteksi editor kosong `<p><br></p>` vs soal/opsi berisi gambar saja, serta menonaktifkan unggah SVG pada `uploadEditorImage`.
- **Tampilan Lembar Ujian Siswa & Panduan Guru (`resources/views/cbt/room.blade.php`, `CbtController`, `docs/GUIDEBOOK_PORTAL_GURU.*`)**: Menambahkan styling `.cbt-rich-content` agar tabel, daftar bernomor/bullet, pangkat/indeks, dan gambar inline tampil rapi di layar HP maupun desktop siswa, serta menyinkronkan Bab 3 Buku Panduan Guru.

---

## [v1.7.0] — 2026-12-25

Penambahan fitur minor (*backward-compatible*): **Wizard 3 Langkah (*Step-by-Step*) Pembuatan & Pengelolaan Bank & Butir Soal CBT dengan Peta Tombol Angka Soal**.

### Fitur Baru & Penyempurnaan
- **Skema Bobot Desimal & Mode Soal (`database/migrations/2026_12_25_190000_update_cbt_question_banks_for_wizard.php`, `CbtQuestionBank`, `CbtQuestion`)**: Menambahkan kolom `question_mode` (`pilihan_ganda`, `uraian`, `kombinasi`) pada `cbt_question_banks`, mengubah `cbt_questions.score_weight` menjadi `decimal(6,2)` agar mendukung bobot pecahan (seperti `2.5` untuk 40 soal = 100), serta menambahkan helper status kelengkapan soal (`complete`, `partial`, `empty`).
- **Wizard 3 Langkah Ramah Guru (`InteractsWithQuestionBankWizard`, `CreateCbtQuestionBank`, `EditCbtQuestionBank`, `cbt-question-bank-wizard.blade.php`)**:
  - **Langkah 1 (Identitas Bank Soal):** Form lebar penuh khusus Judul, Mata Pelajaran, Tingkat Kelas, dan Keterangan/Kisi-Kisi (guru baru yang belum punya bank soal otomatis diarahkan ke Langkah 1).
  - **Langkah 2 (Jumlah, Jenis & Bobot Nilai):** Pilihan visual Pilihan Ganda, Esai, atau Kombinasi (PG + Esai), tombol cepat jumlah soal, dan kalkulator bobot otomatis = 100.
  - **Langkah 3 (Buat Soal per Nomor + Peta Tombol Angka):** Editor fokus 1 soal per tampilan dilengkapi **Peta Tombol Angka (`1..N`)** berkode warna status, perubahan bobot per soal real-time, tombol pilih tunggal **Jadikan Kunci**, dan **Auto-Save** otomatis setiap berpindah nomor.
- **Keamanan Ujian & Tabel Kelengkapan (`CbtController`, `CbtQuestionBanksTable`, `docs/GUIDEBOOK_PORTAL_GURU.*`)**: Mengabaikan slot soal draft kosong pada ruang ujian & kalkulasi nilai, mendukung bobot desimal di auto-scoring, menampilkan status kelengkapan & total bobot pada tabel Bank Soal, serta menyinkronkan Bab 3 Buku Panduan Guru.

---

## [v1.6.0] — 2026-12-25

Penambahan fitur minor & restrukturisasi modul CBT (*backward-compatible*): **CBT Harian Mandiri Khusus Guru & Sinkronisasi Otomatis Data Siswa/Mapel dari Web Administrasi Guru (JurnalGuru)**.

### Fitur Baru & Perubahan
- **Penghapusan Total Menu CBT dari Portal Admin (`AdminPanelProvider`, 5 CBT Resources)**: Menghapus seluruh 5 menu `CBT & Evaluasi Siswa` dari sidebar dan routing `/admin` sehingga pengelolaan CBT dilakukan sepenuhnya secara mandiri oleh masing-masing guru di Portal Guru (`/guru`).
- **Sinkronisasi Roster Murid, Rombel & Mapel dari JurnalGuru (`CbtRosterSyncService`, migrasi `2026_12_25_180000_add_idp_sync_columns_to_cbt_tables`, `CbtTeacherClassroom`)**: Menarik otomatis kelas ajar, mata pelajaran, dan daftar siswa aktif per guru melalui *back-channel API* bertanda tangan HMAC-SHA256 (`POST /sso/teacher-roster`) saat guru login SSO maupun melalui tombol 1-klik **Sinkron dari Administrasi Guru** pada menu **`Data Siswa Kelas Saya`** (mode *Read-Only*, tanpa input ulang data murid maupun menu `Mata Pelajaran CBT` terpisah).
- **Isolasi Kelas Guru & Filter Jadwal Harian per Rombel (`CbtStudentResource`, `CbtExamForm`, `CbtStudentAttemptsTable`, `CbtController`)**: Setiap guru hanya melihat siswa dari rombel yang diajarnya dan dapat memilih target rombel spesifik di setiap sesi ujian sehingga jadwal ulangan harian tidak serentak antar kelas terisolasi dengan aman.
- **Login Siswa CBT Ringkas — Opsi B (`resources/views/cbt/login.blade.php`, `CbtController`, `routes/web.php`)**: Siswa masuk `/cbt` cukup menggunakan **NIS atau NISN** (toleran format gabungan `"NIS / NISN"` dari JurnalGuru & dibatasi `throttle:30,1`), sementara akses masuk soal tetap dikunci oleh **Token Ujian** dan filter rombel dari guru pengampu.
- **Sinkronisasi Buku Panduan (`docs/GUIDEBOOK_PORTAL_ADMIN.*`, `docs/GUIDEBOOK_PORTAL_GURU.*`)**: Memperbarui dokumentasi Admin dan Guru agar selaras dengan alur CBT harian mandiri & sinkronisasi otomatis dari JurnalGuru.

---

## [v1.5.4] — 2026-12-25

Pembaruan *patch* penyederhanaan dropdown **Menu Profil** pada Portal Guru & penghapusan duplikasi pengalih tema di dropdown:

### Perubahan
- **Dropdown Profil Portal Guru Ringkas (`app/Providers/Filament/GuruPanelProvider.php`)**: Menonaktifkan halaman `Profil` lokal, menyembunyikan header `profile`, dan mematikan `themeSwitcher(false)` di dropdown sehingga saat avatar profil diklik di `/guru` hanya menampilkan **`Administrasi Guru (SSO)`** (label ringkas tanpa terpotong `...`) dan **`Keluar`**.
- **Hapus Duplikasi Theme Switcher di Dropdown Admin (`app/Providers/Filament/AdminPanelProvider.php`)**: Menambahkan `themeSwitcher(false)` agar pengalih tema cukup tampil 1 kali melalui tombol cepat **Terang / Gelap** di bilah atas (*topbar*).

---

## [v1.5.3] — 2026-12-25

Pembaruan *patch* perbaikan tampilan tombol pengalih tema **Terang / Gelap** di bilah atas (*topbar*) Portal Admin & Portal Guru:

### Perbaikan
- **Ukuran & Tata Letak Tombol Tema Topbar (`resources/views/filament/components/theme-toggle.blade.php`)**: Mengganti binding Alpine `:style` (yang sebelumnya menimpa seluruh atribut `style` statis sehingga tombol melar/bertumpuk) menjadi kelas CSS terdedikasi (`.smpn2-theme-toggle`, `.smpn2-theme-btn`) dengan `:class`, ukuran ringkas sejajar avatar (`32px`), warna aksen adaptif Cyan (Admin) / Emerald (Guru), serta mode ikon ringkas otomatis di layar kecil.

---

## [v1.5.2] — 2026-12-25

Pembaruan *patch* penyesuaian letak tautan SSO **Web Administrasi Guru** di Portal Guru agar seragam dengan JurnalGuru:

### Perubahan
- **Pindah Tautan SSO ke Menu Profil (`app/Providers/Filament/GuruPanelProvider.php`)**: Memindahkan tautan `Web Administrasi Guru (SSO)` dari kelompok sidebar kiri (`Integrasi`) ke dalam dropdown **Menu Profil** pojok kanan atas (`userMenuItems`), tepat di atas tombol `Keluar`, seragam dengan pola dropdown profil di Website Administrasi Guru (JurnalGuru).
- **Sinkronisasi Panduan Guru (`docs/GUIDEBOOK_PORTAL_GURU.md`, `docs/GUIDEBOOK_PORTAL_GURU.html`)**: Memperbarui petunjuk navigasi pindah portal 1 klik agar merujuk ke **Menu Profil → Web Administrasi Guru (SSO)**.

---

## [v1.5.1] — 2026-12-25

Pembaruan *patch* perbaikan rasio favicon tab browser agar tidak gepeng (*stretched*) serta pengisian `favicon.ico`:

### Perbaikan
- **Favicon Persegi 1:1 Proporsional (`public/favicon.ico`, `public/favicon-32x32.png`, `public/favicon-192x192.png`, `public/apple-touch-icon.png`)**: Menghasilkan aset favicon berkanvas transparan 1:1 dari `logo-xpendala.png` (`2111×2473` px, 1,42 MB) tanpa merusak proporsi perisai sekaligus memperbaiki `favicon.ico` yang sebelumnya kosong (`0 bytes`).
- **Tautan Favicon Terpadu (`resources/views/layouts/app.blade.php`, `resources/views/cbt/layout.blade.php`, `AdminPanelProvider`, `GuruPanelProvider`)**: Memperbarui seluruh tag favicon pada halaman publik, Portal CBT, Portal Admin, dan Portal Guru memakai aset 1:1 dengan parameter `?v=2` agar cache browser langsung diperbarui.

---

## [v1.5.0] — 2026-12-25

Penambahan fitur minor (*backward-compatible*): **Unggah Foto Background Header Halaman (Banner) di Portal Admin dengan Editor Crop**.

### Fitur Baru
- **Kolom Background Banner Header (`database/migrations/2026_12_25_171500_add_page_banner_image_to_school_profiles_table.php`, `app/Models/SchoolProfile.php`)**: Menambahkan kolom `page_banner_image` dan accessor `page_banner_image_url` dengan fallback otomatis ke gambar bawaan (`assets/img/carousel-1.jpg`) apabila kosong.
- **Editor Crop di Portal Admin (`app/Filament/Resources/SchoolProfiles/Schemas/SchoolProfileForm.php`)**: Menambahkan field unggah **Foto Background Header Halaman (Banner)** pada menu **Profil & Pengaturan Sekolah** lengkap dengan editor potong gambar (`imageEditor`) dan preset rasio lebar (`16:5`, `16:9`, `3:1`, serta bebas).
- **Banner Sub-Halaman Dinamis (`resources/views/layouts/app.blade.php`)**: Menghubungkan background `.bg-breadcrumb` pada seluruh sub-halaman publik (*Berita, Profil, Fasilitas, Ekstrakurikuler, Prestasi, Galeri, Akademik, SPMB, Kontak*) ke `page_banner_image_url`.

---

## [v1.4.0] — 2026-12-25

Penambahan fitur minor (*backward-compatible*): **Pengaturan Dinamis 3 Kartu Statistik Beranda di Portal Admin**.

### Fitur Baru
- **Kolom Kartu Statistik Beranda (`database/migrations/2026_12_25_170000_add_home_stat_cards_to_school_profiles_table.php`, `app/Models/SchoolProfile.php`)**: Menambahkan kolom `stat_1_title`, `stat_1_subtitle`, `stat_2_title`, `stat_2_subtitle`, `stat_3_title`, dan `stat_3_subtitle` beserta helper resolusi cerdas (otomatis mengikuti nilai `accreditation` jika judul Kartu 1 dikosongkan, dan mendukung hitung otomatis atau placeholder `{total}` pada Kartu 2).
- **Form Pengaturan di Portal Admin (`app/Filament/Resources/SchoolProfiles/Schemas/SchoolProfileForm.php`)**: Menambahkan seksi **Kartu Statistik Beranda (3 Kartu Highlight)** pada menu **Profil & Pengaturan Sekolah** agar judul dan subjudul ketiga kartu dapat diubah bebas kapan saja oleh Admin.
- **Beranda Dinamis (`resources/views/pages/home.blade.php`)**: Menghubungkan ketiga kartu statistik (Akreditasi, Guru & Staf, Adiwiyata/Highlight Ketiga) serta teks akreditasi pada subjudul hero ke pengaturan `SchoolProfile`.

---

## [v1.3.0] — 2026-12-25

Penambahan fitur minor tampilan panel (*backward-compatible*): **Tema Terang (*Light Mode*) sebagai Bawaan & Tombol Pengubah Tema Cepat di Topbar Portal Admin dan Portal Guru**.

### Fitur Baru
- **Default Tema Terang (`AdminPanelProvider`, `GuruPanelProvider`)**: Menetapkan `defaultThemeMode(ThemeMode::Light)` bersama `darkMode(true)` pada Portal Admin (`/admin`) dan Portal Guru (`/guru`) sehingga tampilan bawaan selalu terang dan bersih, dilengkapi migrasi `localStorage` satu kali (`smpn2_default_light_v1`) bagi browser yang sebelumnya tersimpan tema gelap/sistem.
- **Tombol Cepat Terang / Gelap di Topbar (`resources/views/filament/components/theme-toggle.blade.php`, `AppServiceProvider`)**: Menambahkan tombol pil 1-klik **Terang / Gelap** langsung di bilah atas sebelah profil pengguna yang tersinkronisasi penuh dengan switcher bawaan Filament 5.

---

## [v1.2.5] — 2026-12-25

Pembaruan *patch* perapian tata letak form **Kepala Sekolah (Masa ke Masa)** di Portal Admin:

### Perbaikan
- **Tata Letak Form `HeadmasterForm` (`app/Filament/Resources/Headmasters/Schemas/HeadmasterForm.php`)**: Menjadikan keempat seksi form berlebar penuh (`columnSpanFull()`) agar tidak ada lagi ruang kosong besar di sisi kanan maupun placeholder terpotong, menggabungkan *Urutan Kepemimpinan* dan *Sedang Menjabat Saat Ini* ke seksi **Masa Bhakti & Status Kepemimpinan**, menambahkan `imageEditor()` pada unggah foto, serta menyejajarkan 2 kolom seimbang pada seksi **Capaian & Rekam Jejak (Legacy)**.

---

## [v1.2.4] — 2026-12-25

Pembaruan *patch* penyesuaian teks lokasi pada Hero Beranda:

### Perubahan
- **Lokasi Hero Beranda (`resources/views/pages/home.blade.php`)**: Mengubah keterangan lokasi di bawah nama sekolah pada foto utama beranda dari `Sindanglaut, Lemahabang, Cirebon` menjadi **`Cipeujeuh Kulon, Lemahabang, Cirebon`**.

---

## [v1.2.3] — 2026-12-25

Pembaruan *patch* perbaikan kontras hover tombol `.btn-light`:

### Perbaikan
- **Kontras Hover Tombol `.btn-light` (`resources/views/layouts/app.blade.php`)**: Memperbaiki aturan `.btn.btn-light:hover` agar tidak lagi mewarisi latar `var(--bs-primary)` yang menyatu dengan teks `.text-primary` dan kartu `bg-primary` (termasuk tombol **Lihat Modul Lainnya** pada Pojok Belajar Siswa dan tombol putih di beranda), kini menggunakan latar `#e0f2fe` dan teks `#0c4a6e` yang kontras jelas saat disentuh kursor.

---

## [v1.2.2] — 2026-12-25

Pembaruan *patch* penyesuaian ukuran UI pada halaman Detail Materi Portal Akademik:

### Perubahan
- **Ukuran Tombol PDF Lebih Proporsional (`resources/views/pages/akademik/show.blade.php`)**: Memperkecil tombol **Lihat PDF** dan **Unduh PDF** dari `btn-lg` menjadi `btn-sm` (`px-3 py-2`) dengan `flex-shrink-0` agar tampil lebih ramping, sejajar rapi dalam 1 baris di desktop, dan tetap responsif di layar HP.

---

## [v1.2.1] — 2026-12-25

Pembaruan *patch* penguatan proteksi akun SSO (*Read-Only* penuh pada Panel Admin Website Utama):

### Perubahan
- **Akun `Tertaut SSO` Bersifat Hanya Lihat (*Read-Only*) (`UserPolicy`, `UserResource`, `UsersTable`, `ViewUser`, `UserForm`)**: Admin Utama Website kini tidak dapat mengubah akun pengguna yang berstatus **`Tertaut SSO`** — `UserPolicy::update()` & `UserResource::canEdit()` menolak mutlak (`403 Forbidden` pada `/admin/users/{id}/edit`), tombol **`Ubah`** pada tabel diganti menjadi tombol **`Lihat`** menuju halaman `ViewUser` baca-saja tanpa tombol simpan/ubah/hapus.
- **Sinkronisasi Guide Book (`docs/GUIDEBOOK_PORTAL_ADMIN.*`)**: Menyelaraskan catatan proteksi *Read-Only* akun `Tertaut SSO` pada buku panduan Portal Admin Website Utama dan JurnalGuru.

---

## [v1.2.0] — 2026-12-25

Penambahan fitur minor baru (*backward-compatible*): **Buku Panduan Resmi (Guide Book) & Menu Panduan Terintegrasi di Portal Admin dan Portal Guru Website Utama**.

### Fitur Baru
- **Berkas Guide Book Resmi (`docs/`)**: Menambahkan dokumentasi lengkap dalam format Markdown (`.md`) dan HTML Siap Cetak PDF (`.html`) di `docs/`:
  - `docs/GUIDEBOOK_PORTAL_ADMIN.md` & `docs/GUIDEBOOK_PORTAL_ADMIN.html` (Profil & Hero Beranda, Kepala Sekolah, PTK, Berita, Galeri, Sarana/Kesiswaan/SPMB, Materi PDF, CBT, Kebijakan Maks. 3 Admin & Proteksi Akun SSO, Backup & Restore, Checklist 1 Halaman, FAQ).
  - `docs/GUIDEBOOK_PORTAL_GURU.md` & `docs/GUIDEBOOK_PORTAL_GURU.html` (Login SSO 2-Arah Email/NIP, Materi & Modul Ajar PDF, Bank & Butir Soal CBT, Jadwal & Token Ujian, Live Monitoring & Buka Kunci, Cheat Sheet 1 Halaman, FAQ).
  - `docs/README.md` panduan penggunaan & cetak PDF.
- **Menu Panduan Terintegrasi Filament 5 (`GuidebookAdmin`, `GuidebookGuru`, `GuidebookService`, `GuidebookController`)**:
  - **Portal Admin (`/admin/panduan-admin`)**: Menu **`Panduan Admin`** pada kelompok sidebar *Bantuan & Panduan* lengkap dengan *tab switcher* ke **Panduan Portal Admin** & **Panduan Portal Guru**, pencarian topik cepat (*live filter*), daftar isi klik langsung, dan tombol **`Versi Cetak / Simpan PDF`** (`/panduan/admin/cetak` & `/panduan/guru/cetak`).
  - **Portal Guru (`/guru/panduan-guru`)**: Menu **`Panduan Guru`** pada kelompok sidebar *Bantuan & Panduan* dengan pencarian topik cepat dan tombol **`Versi Cetak / Simpan PDF`** (`/panduan/guru/cetak`); rute cetak/halaman Panduan Admin diproteksi `403 Forbidden` bagi non-Admin.
  - **Sinkronisasi Otomatis**: Alamat website, nama & kontak sekolah dari `SchoolProfile`, serta versi aplikasi `v{{ config('app.version') }}` otomatis terisi pada tampilan panduan dan versi cetak PDF.

---

## [v1.1.0] — 2026-12-25

Penambahan fitur minor tata kelola akun (*backward-compatible*): **Proteksi Akun Tertaut SSO & Pembatasan Kuota Admin Utama Website (Maksimal 3 Akun)**.

### Fitur Baru & Peningkatan Keamanan
- **Proteksi Penghapusan Akun Tertaut SSO (`UserPolicy` & `UserResource`)**: Admin Website Utama tidak lagi dapat menghapus akun pengguna yang berstatus **`Tertaut SSO`** (`sso_user_id !== null`) — tombol **Hapus** di halaman Ubah, checkbox **Hapus Massal** di tabel daftar, serta aksi **Reset Password** disembunyikan dan diblokir di sisi server. Pada halaman Ubah akun SSO, field `Email`, `Password`, dan `Peran` dikunci dengan keterangan bahwa akun dikelola terpusat di Portal Administrasi Guru.
- **Pembuatan Akun Khusus Admin Utama Website**: Halaman pembuatan akun (`/admin/users/create`) dikunci khusus untuk peran **`Admin Utama Website`** (tidak dapat membuat akun berperan `guru`, karena seluruh akun Guru dibuat dan dikelola terpusat di Portal Administrasi Guru). Pada halaman Ubah, perubahan peran (`guru` ↔ `admin`) juga dikunci penuh di UI maupun backend.
- **Batas Maksimal 3 Akun Admin Website (`User::MAX_ADMIN_ACCOUNTS = 3`)**: Jumlah akun berperan `admin` dibatasi maksimal 3 akun secara ketat (termasuk penyembunyian tombol **Buat Akun Admin**, pemblokiran HTTP `403` pada `/admin/users/create` saat kuota penuh, pengecekan transaksional `lockForUpdate()`, serta indikator kuota real-time pada subheading `/admin/users`).
- **Perlindungan Tambahan Admin**: Admin tidak dapat menghapus akunnya sendiri yang sedang aktif login maupun menghapus satu-satunya akun Admin yang tersisa.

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
