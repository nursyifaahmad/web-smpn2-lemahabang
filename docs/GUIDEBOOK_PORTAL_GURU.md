# BUKU PANDUAN PENGGUNA — PORTAL GURU WEBSITE UTAMA
## Website Resmi SMP Negeri 2 Lemahabang (Xpendala)

> **Versi Dokumen:** `v1.2.0`  
> **Sasaran Pembaca:** Seluruh Bapak/Ibu Guru SMP Negeri 2 Lemahabang  
> **Alamat Website Utama:** `[URL Website]`  
> **Alamat Login Portal Guru:** `[URL Website]/guru/login`  
> **Kontak Pengelola Sistem:** `[Kontak Admin]`  
> **Hak Cipta:** © 2026 Website Resmi SMP Negeri 2 Lemahabang (Xpendala). *All rights reserved.*

---

## Daftar Isi

- [Alur Singkat Penggunaan Portal Guru Website Utama](#alur-singkat-penggunaan-portal-guru-website-utama)
- [Bagian Pembuka: Perbedaan Portal Guru Website Utama vs JurnalGuru](#bagian-pembuka-perbedaan-portal-guru-website-utama-vs-jurnalguru)
- [Bab 1: Cara Masuk, SSO 2-Arah, & Keluar Portal Guru](#bab-1-cara-masuk-sso-2-arah--keluar-portal-guru)
- [Bab 2: Mengelola `Materi & Modul Ajar (PDF)` (Portal Akademik Publik)](#bab-2-mengelola-materi--modul-ajar-pdf-portal-akademik-publik)
- [Bab 3: Menyusun `Bank & Butir Soal` CBT](#bab-3-menyusun-bank--butir-soal-cbt)
- [Bab 4: Mengatur `Jadwal & Sesi Ujian` & Token CBT](#bab-4-mengatur-jadwal--sesi-ujian--token-cbt)
- [Bab 5: `Monitoring & Nilai Siswa` (Live Pengawasan & Anti-Cheat)](#bab-5-monitoring--nilai-siswa-live-pengawasan--anti-cheat)
- [Lampiran A: Lembar Contekan Cepat Portal Guru (1 Halaman)](#lampiran-a-lembar-contekan-cepat-portal-guru-1-halaman)
- [Lampiran B: Tanya Jawab & Solusi Masalah Guru (FAQ)](#lampiran-b-tanya-jawab--solusi-masalah-guru-faq)

---

## Alur Singkat Penggunaan Portal Guru Website Utama

1. **Masuk (1 Akun SSO Guru)** → Klik **`Portal Guru`** di beranda → **`Login Portal Web Utama`** → ketik **Email atau NIP** & kata sandi JurnalGuru.
2. **Bagikan Materi Belajar** → Menu **`Materi & Modul Ajar (PDF)`** → tulis materi dengan TinyMCE / unggah PDF (maks. 30 MB) → tampil otomatis di `/akademik`.
3. **Sinkronkan Data Siswa & Mapel Otomatis** → Menu **`Data Siswa Kelas Saya`** otomatis menarik daftar murid & mata pelajaran dari kelas yang Anda ajar di **Web Administrasi Guru** saat login SSO (klik **`Sinkron dari Administrasi Guru`** kapan saja ada murid baru/pindah).
4. **Susun Bank Soal** → Menu **`Bank & Butir Soal`** → buat paket soal Pilihan Ganda / Esai milik Anda sendiri.
5. **Jadwalkan Ujian Harian / CBT** → Menu **`Jadwal & Sesi Ujian`** → pilih **Rombel / Kelas target** dari kelas ajar Anda (bisa berbeda jadwal tiap kelas), atur waktu, durasi, acak soal, **Token Ujian**, & **PIN Pengawas**. Siswa masuk `/cbt` cukup memakai **NIS/NISN** lalu mengetik **Token Ujian**.
6. **Awasi Live & Cek Nilai** → Menu **`Monitoring & Nilai Siswa`** → pantau real-time tiap 5 detik, gunakan **`Buka Kunci`** bila siswa ter-lock, & lihat nilai otomatis.
7. **Pindah ke JurnalGuru 1 Klik** → Klik **Menu Profil** di pojok kanan atas → klik **`Administrasi Guru (SSO)`** untuk langsung masuk ke JurnalGuru tanpa login ulang.

---

## Bagian Pembuka: Perbedaan Portal Guru Website Utama vs JurnalGuru

Sekolah menyediakan **2 portal khusus Guru** yang saling terhubung dengan **1 akun SSO yang sama** (tidak perlu menghafal dua kata sandi):

| Portal | Alamat | Fungsi Utama bagi Bapak/Ibu Guru |
| :--- | :--- | :--- |
| **Portal Guru Website Utama** *(Buku ini)* | `[URL Website]/guru` | Publikasi **Materi & Modul Ajar (PDF)** ke siswa di `/akademik`, penyusunan **Bank & Butir Soal**, penjadwalan **Ujian CBT**, serta **Monitoring & Nilai CBT**. |
| **Web Administrasi Guru (JurnalGuru)** | Terhubung 1 klik lewat **Menu Profil** (pojok kanan atas) → **`Web Administrasi Guru (SSO)`** | Pengisian **Jurnal Harian KBM**, **Absensi Siswa**, **Buku Nilai & Rumus NA**, **Sharing Nilai Murid**, unggah **Modul Ajar Supervisi**, dan cetak bundel PDF/Excel. |

---

## Bab 1: Cara Masuk, SSO 2-Arah, & Keluar Portal Guru

### 1. Cara A — Masuk Langsung dari Website Utama
1. Buka **`[URL Website]`**, klik tombol hijau **`Portal Guru`** di bagian atas, lalu pilih **`Login Portal Web Utama`** (atau buka langsung **`[URL Website]/guru/login`**).
2. Bapak/Ibu akan tetap berada di **tampilan login resmi Website Utama**.
3. Masukkan **Email atau NIP** serta **Kata Sandi** yang sama dengan akun **JurnalGuru (Web Administrasi Guru)** Anda, centang **`Ingat saya`** bila memakai perangkat pribadi, lalu klik **`Masuk`**.
4. Sistem secara otomatis memverifikasi akun Guru Anda dan langsung menampilkan Dasbor Portal Guru (`/guru`).

### 2. Cara B — Masuk 1 Klik dari Dalam JurnalGuru (SSO)
- Jika Bapak/Ibu sudah sedang login di **JurnalGuru**, cukup klik **Menu Akun** di pojok kanan atas → klik **`Portal Guru Web Sekolah (SSO)`** → otomatis masuk ke `/guru` tanpa mengetik ulang kata sandi.

### 3. Pindah 1 Klik dari Website Utama ke JurnalGuru
- Klik **Menu Profil** (avatar akun) di pojok kanan atas Portal Guru (`/guru`) → klik **`Web Administrasi Guru (SSO)`** — tab baru akan terbuka dan langsung masuk ke dashboard JurnalGuru tanpa login ulang.

### 4. Keluar & Mengganti Kata Sandi
- **Keluar:** Klik menu profil di pojok kanan atas → **`Keluar`**. Jika sesi JurnalGuru juga dibuka dari tab yang sama, sistem otomatis mengamankan keluar terpadu (*Single Logout*).
- **Ganti / Lupa Kata Sandi:** Karena akun Guru dipusatkan di **JurnalGuru**, ubah kata sandi melalui menu **`Profil & TTD Digital`** di JurnalGuru, atau hubungi **`[Kontak Admin]`** jika lupa kata sandi.

---

## Bab 2: Mengelola `Materi & Modul Ajar (PDF)` (Portal Akademik Publik)

Materi yang dipublikasikan melalui menu ini langsung tampil pada halaman **Portal Akademik** (`[URL Website]/akademik`) agar dapat dibaca dan diunduh siswa dari HP maupun laptop:

1. Buka menu **`Materi & Modul Ajar (PDF)`** pada kelompok *Akademik & Pembelajaran*, lalu klik **`Buat Materi Ajar`**.
2. **Guru Pengampu** otomatis terisi nama Anda. Isi **Judul Materi / Modul Ajar**, **Mata Pelajaran**, dan **Tingkat / Kelas** (`Semua Tingkat`, `VII`, `VIII`, atau `IX`).
3. Tulis ringkasan atau uraian lengkap pada **Isi Materi Pembelajaran (TinyMCE Editor)** — tersedia format judul, daftar, tabel, warna teks, hingga tombol sisip gambar langsung dari komputer.
4. *(Opsional tapi disarankan)* Unggah berkas **PDF Modul Ajar** (ukuran maksimal **30 MB**) agar siswa dapat langsung memakai tombol **`Lihat PDF`** maupun **`Unduh PDF`**.
5. Pastikan sakelar **`Publikasikan ke Website Sekarang`** dalam keadaan aktif (**ON**), lalu klik **`Buat`**.
6. Materi yang baru diterbitkan otomatis memperoleh lencana **`BARU`** di Portal Akademik publik.

---

## Bab 3: Menyusun `Bank & Butir Soal` CBT (Metode 3 Langkah *Step-by-Step*)

> **Privasi Bank Soal Guru:** Setiap Bapak/Ibu Guru hanya melihat dan mengelola **Bank Soal miliknya sendiri**, sehingga soal ujian tetap terjaga kerahasiaannya.

Menu **`Bank & Butir Soal`** dirancang bertahap 3 langkah agar sangat mudah digunakan:
1. **Langkah 1 — Identitas & Informasi Bank Soal:**
   - Jika belum memiliki bank soal, menu ini otomatis membuka Langkah 1 (atau klik **`Buat Bank Soal Baru`**).
   - Isi **Judul Bank Soal**, pilih **Mata Pelajaran** (otomatis dari JurnalGuru), **Tingkat Kelas**, dan **Keterangan / Kisi-Kisi Singkat** (opsional) → klik **`Lanjut ke Langkah 2`**.
2. **Langkah 2 — Jumlah Soal, Jenis Soal & Bobot Nilai:**
   - Pilih salah satu jenis soal: **`Pilihan Ganda Semua`**, **`Esai / Uraian Semua`**, atau **`Kombinasi (PG + Esai)`**.
   - Tentukan **Jumlah Soal** (tersedia tombol cepat `10` / `20` / `30` / `40` / `50`) dan **Bobot Nilai Default** (bisa memakai tombol bantu **`Hitung Bobot Otomatis = 100`**). Bobot nilai tetap dapat diubah satuan per soal di Langkah 3.
   - Klik **`Mulai Buat Soal Manual (Langkah 3)`** untuk mengetik sendiri, **ATAU** klik **`✨ Generate Soal Otomatis (AI)`** untuk membuat draf soal & kunci jawaban secara otomatis dari:
     - **Topik / Kisi-Kisi / Teks Materi**,
     - **Modul Ajar PDF dari PINTAR** milik Anda, atau
     - **Unggah File PDF / TXT** (maks. 10 MB).
     Atur tingkat kesulitan (*Campuran / Mudah / Sedang / HOTS*) dan jumlah pilihan jawaban (`4` atau `5`), lalu klik **`Mulai Generate Soal dengan AI`** — sistem langsung mengisi nomor soal dan membawa Anda ke Langkah 3 untuk ditinjau.
3. **Langkah 3 — Membuat / Meninjau Soal Satu per Satu dengan Editor MS Word & Peta Tombol Angka:**
   - Ketik atau revisi **Teks Pertanyaan** menggunakan **Text Editor bergaya Microsoft Word (TinyMCE)** — mendukung tebal/miring/garis bawah, pangkat (`x²`), indeks (`H₂O`), simbol Matematika/IPA, daftar bernomor, tabel, tulisan Arab (RTL), serta sisip atau tempel gambar langsung (`Ctrl + V`).
   - Tersedia pula tombol bantu AI di Langkah 3: **`✨ Isi Slot Kosong (AI)`** pada Peta Nomor (melengkapi nomor yang masih kosong tanpa menimpa soal buatan Anda) dan **`✨ Buat Ulang No. X (AI)`** untuk mengganti 1 nomor tertentu saja. **Penting:** selalu tinjau kembali redaksi soal dan kunci jawaban hasil AI sebelum digunakan ujian.
   - Ubah **Bobot Poin** soal ini bila perlu; untuk Pilihan Ganda isi opsi **A–D** *(atau klik `+ Tambah Opsi E`)* juga dengan **editor bergaya Word** (bisa rumus, simbol, maupun gambar jawaban) lalu klik tombol **`Jadikan Kunci`** tepat pada 1 jawaban benar.
   - Untuk berpindah nomor setelah selesai 1 soal, cukup klik **tombol angka soal (`1`, `2`, `3`, ..., `N`)** pada **Peta Nomor Soal** di kanan atau tekan **`Simpan & Lanjut ke No. Berikutnya`** — setiap perpindahan **otomatis menyimpan soal** ke server sehingga aman bila koneksi terputus.
   - Warna tombol angka membantu memantau progres: **Hijau** (lengkap), **Kuning** (belum lengkap/belum ada kunci), **Abu-abu** (kosong). Klik **`Simpan & Selesai`** setelah beres.

---

## Bab 4: Mengatur `Jadwal & Sesi Ujian` & Token CBT

1. Buka menu **`Jadwal & Sesi Ujian`** lalu klik **`Buat Jadwal Ujian`**.
2. Lengkapi pengaturan ujian:
   - **Nama / Judul Ujian**, **Mata Pelajaran**, dan **Paket Bank Soal** (daftar otomatis menampilkan Bank Soal milik Anda).
   - **Tipe Evaluasi** (`UTS`, `UAS`, `Kuis`, atau `TryOut`) dan **Tingkat Kelas Peserta**.
   - **Durasi Pengerjaan (Menit)** (default `90 Menit`) serta **Batas Maksimal Pelanggaran Layar** (default `3 Kali` — jika siswa keluar tab/aplikasi melebihi batas ini, lembar ujian otomatis **TERKUNCI**).
   - **Waktu Mulai Buka Akses** dan **Waktu Selesai Tutup Akses**.
   - Aktifkan **`Acak Urutan Soal`**, **`Acak Urutan Pilihan (A, B, C, D)`**, dan **`Status Aktif`**.
3. Pada bagian **`Sesi Ujian & Token Pengawas`**:
   - Klik tambah sesi, isi **Nama Sesi / Ruang** (contoh: `Sesi Utama` atau `Sesi 1`), **Khusus Kelas** (opsional), **Token Ujian (5–6 huruf)** (sudah dibuat otomatis dan bisa disesuaikan), serta **PIN Buka Kunci Pengawas** (default `1234`, sebaiknya diubah sesuai kesepakatan panitia/guru).
   - Pastikan **`Sesi Aktif`** menyala, lalu klik **`Buat`**.
4. Bagikan **Token Ujian** kepada siswa tepat saat ujian dimulai di ruang kelas (`[URL Website]/cbt`).

---

## Bab 5: `Monitoring & Nilai Siswa` (Live Pengawasan & Anti-Cheat)

Selama ujian berlangsung, Bapak/Ibu dapat memantau seluruh peserta secara langsung pada menu **`Monitoring & Nilai Siswa`**:

- **Auto-Refresh Real-Time (5 Detik):** Tabel otomatis memperbarui status peserta setiap 5 detik tanpa perlu menekan Refresh browser.
- **Arti Lencana Status Peserta:**
  - **`Belum Mulai`** (abu-abu) — siswa belum memulai lembar soal.
  - **`Mengerjakan`** (biru) — siswa sedang aktif menjawab soal.
  - **`TERKUNCI`** (merah) — siswa terdeteksi melanggar anti-cheat (berpindah tab / keluar layar penuh) melebihi batas pelanggaran.
  - **`Selesai`** (hijau) — siswa telah mengumpulkan jawaban; **Nilai Akhir** untuk soal Pilihan Ganda langsung terhitung otomatis (*auto-scoring*).
- **2 Tombol Tindakan Cepat Pengawas:**
  - **`Buka Kunci`** *(kuning — muncul saat status `TERKUNCI`)*: Membuka kembali ujian siswa agar dapat melanjutkan pengerjaan tanpa kehilangan jawaban yang sudah tersimpan.
  - **`Reset Sesi`** *(merah — gunakan hati-hati)*: Menghapus seluruh jawaban & pelanggaran siswa lalu memulai ulang waktu pengerjaan dari awal jika perangkat siswa mengalami gangguan fatal.
- Gunakan **Filter Pilih Ujian**, **Filter Kelas / Rombel**, dan **Filter Status** di kanan atas tabel untuk fokus memantau ujian kelas Anda.
- **Export Rekapitulasi Nilai (Excel `.xlsx` & PDF Resmi):**
  - Klik tombol **`Export Excel`** (hijau) atau **`Export PDF`** (merah) di kanan atas halaman **Monitoring & Nilai CBT**.
  - Pilih **Paket Ujian**, **Kelas / Rombel**, **Filter Status**, dan **Urutan Data** (dapat mengaktifkan opsi ***Sertakan siswa kelas yang belum mengerjakan*** agar siswa yang belum ikut ujian langsung terdata sebagai `Belum Mulai`).
  - Klik **Unduh Excel (`.xlsx`)** untuk file siap olah di MS Excel / Google Sheets, atau **Unduh PDF (`.pdf`)** untuk dokumen resmi A4 berkop SMP Negeri 2 Lemahabang lengkap dengan statistik rata-rata, tertinggi, terendah, dan blok tanda tangan Guru Mata Pelajaran.

---

## Lampiran A: Lembar Contekan Cepat Portal Guru (1 Halaman)

> **📋 Panduan Kilat Portal Guru Website Utama (`[URL Website]/guru`)**

### 1. Login & Pindah Portal (1 Akun SSO Guru)
- Klik **`Portal Guru`** di beranda → **`Login Portal Web Utama`** → ketik **Email atau NIP** + **kata sandi JurnalGuru**.
- Pindah ke JurnalGuru tanpa login ulang: klik **Menu Profil** di pojok kanan atas → **`Web Administrasi Guru (SSO)`**.

### 2. Publikasi Materi Ajar & PDF (`/akademik`)
- Menu **`Materi & Modul Ajar (PDF)`** → **`Buat Materi Ajar`** → isi judul, mapel, kelas → ketik materi di **TinyMCE** → unggah **PDF** (maks. 30 MB) → pastikan **`Publikasikan`** ON → **`Buat`**.

### 3. Persiapan & Pelaksanaan Ujian CBT (`/cbt`)
1. **`Bank & Butir Soal`** → buat paket → tambah butir soal PilGan (centang 1 **`Kunci Benar?`** + bobot poin) / Esai (atau pakai **`✨ Generate Soal Otomatis (AI)`**) → simpan.
2. **`Jadwal & Sesi Ujian`** → pilih Bank Soal → atur waktu, durasi, batas pelanggaran (`3x`), acak soal/opsi → catat **Token Ujian** & **PIN Pengawas** → simpan.
3. **`Monitoring & Nilai Siswa`** → pantau live (refresh 5 detik) → klik **`Buka Kunci`** bila ada siswa berstatus **`TERKUNCI`** → cek **Nilai Akhir** otomatis saat **`Selesai`** → unduh rekap lewat **`Export Excel`** / **`Export PDF`**.

### 4. Log Update & Pengaduan / Saran Fitur (`Bantuan & Panduan`)
- **`Log Update` (`/guru/log-update`)**: Cek daftar pembaruan fitur baru & perbaikan patch website terbaru secara otomatis beserta filter & pencarian.
- **`Pengaduan & Saran` (`/guru/pengaduan`)**: Laporkan bug/kendala atau ajukan saran fitur baru lengkap dengan unggahan screenshot bukti. Laporan langsung tercatat dengan nomor tiket, diteruskan ke **Bot Telegram Pengelola**, dan balasan Admin dapat dipantau langsung pada halaman yang sama.

---

## Lampiran B: Tanya Jawab & Solusi Masalah Guru (FAQ)

| Pertanyaan / Kendala | Solusi Cepat |
| :--- | :--- |
| **Saya lupa kata sandi untuk login di `/guru/login`.** | Akun Guru terpusat di **JurnalGuru**. Hubungi **`[Kontak Admin]`** agar kata sandi Anda direset dari menu *Master Guru* JurnalGuru; setelah direset, kata sandi baru langsung berlaku di kedua portal. |
| **Muncul pesan *"Portal Guru hanya untuk akun Guru"* saat login.** | Pesan tersebut muncul jika Anda memasukkan email akun Administrator JurnalGuru. Gunakan **Email atau NIP akun Guru** Anda untuk masuk ke `/guru/login`. |
| **Mengapa Bank Soal rekan guru lain tidak muncul di akun saya?** | Demi keamanan soal ujian, sistem memisahkan Bank Soal per guru sehingga setiap guru hanya melihat dan mengedit paket soal miliknya sendiri. |
| **Siswa melapor layarnya terkunci merah saat ujian CBT.** | Buka menu **`Monitoring & Nilai Siswa`** → cari nama siswa berstatus **`TERKUNCI`** → klik **`Buka Kunci`** (atau masukkan **PIN Buka Kunci Pengawas** langsung pada layar HP/laptop siswa). Jawaban yang sudah dipilih sebelumnya tetap tersimpan aman. |
| **Saya sudah mengunggah materi tetapi belum muncul di `/akademik`.** | Edit materi tersebut lalu pastikan sakelar **`Publikasikan ke Website Sekarang`** sudah menyala (**ON**) dan klik **Simpan**. |
| **Bisakah saya mengakses Jurnal Harian & Absensi dari sini?** | Ya! Klik **Menu Profil** di pojok kanan atas → **`Web Administrasi Guru (SSO)`** — tab baru akan langsung membuka **JurnalGuru** tanpa perlu mengetik ulang kata sandi. |
