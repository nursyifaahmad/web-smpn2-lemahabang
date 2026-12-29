# Silabus & Lembar Praktik Bimtek — Admin/Operator & Dewan Guru (*Mobile-First*)

Panduan pelaksanaan pelatihan untuk memastikan **Tim Admin/Operator/Wakasek** dan **seluruh Dewan Guru** memahami fungsi, pemisahan peran, serta mahir mengoperasikan **Website Utama (`smpn2lemahabang.sch.id`)** dan **JurnalGuru (`jurnalguru.smpn2lemahabang.sch.id`)**.

---

## Ringkasan Pemisahan Peran (Wajib Dipahami Semua Peserta)

| Portal & Alamat | Siapa yang Masuk | Metode Login | Kewenangan Utama |
| :--- | :--- | :--- | :--- |
| **Portal Admin Website Utama**<br>`smpn2lemahabang.sch.id/admin/login` | Admin Utama / Operator Sekolah *(maks. 3 akun)* | **Lokal (Non-SSO)** — terpisah dari JurnalGuru | Profil Sekolah, Hero/Highlight, Kepala Sekolah, Dewan Guru & TU, Berita, Fasilitas, Ekstrakurikuler, Prestasi, Galeri, SPMB, Manajemen Pengguna, Backup `.sql`/`.zip`. *(Tidak mengelola PINTAR & CBT — `v1.12.0`.)* |
| **Portal Admin JurnalGuru**<br>`jurnalguru.smpn2lemahabang.sch.id/login` | Admin / Operator / Wakasek Kurikulum | Akun Admin JurnalGuru | Setup Semester 1→6 (Kop/Tahun Ajaran, Mapel/KKM, Master Guru, Master Rombel & *carry-over* Ganjil→Genap `v1.4.0`, Master Jadwal, Kalender Libur), Dashboard Monitoring, Supervisi Modul Ajar, Backup DB. |
| **Portal Guru JurnalGuru & Website Utama**<br>`jurnalguru.smpn2lemahabang.sch.id`<br>⇄ `smpn2lemahabang.sch.id/guru/login` | Seluruh Bapak/Ibu Guru | **1 Akun Tunggal (SSO 2-Arah)** — cukup hafal 1 email/NIP & 1 password! | **Di JurnalGuru**: PWA HP, Profil & TTD Digital, Jadwal Hari Ini, Absensi, Jurnal KBM, Nilai, Sharing Nilai Murid, Modul Ajar, Cetak PDF/Excel.<br>**Di Web Utama (`/guru`)**: kelola materi **PINTAR** (`/akademik`) & Bank Soal / Jadwal / Token / Hasil **CBT** (`/cbt`). |

---

## BAGIAN A — Silabus Bimtek Admin, Operator & Wakasek

- **Usulan Jadwal:** Jumat / Sabtu, **8 atau 9 Januari 2027** *(H-2 / H-1 — sebelum Bimtek Guru!)*
- **Durasi:** **90 menit** | **Peserta:** 3–6 orang (Admin, Operator, Wakasek Kurikulum, Staf TU) | **Perangkat:** Laptop / PC
- **Buku Panduan Pegangan:** `PANDUAN_ADMIN_WEB_UTAMA_v1.12.2.html` & `PANDUAN_ADMIN_JURNALGURU_v1.4.0.html` (di folder [`panduan-cetak/`](panduan-cetak/))

| Durasi | Topik | Praktik Langsung |
| :---: | :--- | :--- |
| 15 mnt | **1. Peta Arsitektur & Keamanan Akun** | Memahami perbedaan `/admin/login` (non-SSO) vs akun Guru SSO; kebijakan maks. 3 akun Admin Website Utama; penguncian email guru di JurnalGuru (`v1.2.1`: hanya Admin yang bisa mengubah email guru di *Master Guru*). |
| 25 mnt | **2. Pengelolaan Website Utama (`/admin`)** | Praktik mengedit Profil Sekolah & Foto Hero, menerbitkan 1 berita resmi (tips kompres foto ≤ 300 KB sebelum upload), memperbarui Data Kepala Sekolah/Guru/SPMB, membuka tab **Panduan Admin**, dan membuat 1 backup `.sql` (tanpa restore). |
| 35 mnt | **3. Alur Setup Semester 1→6 & Monitoring JurnalGuru** | Menjalankan/memverifikasi urutan **1→6** (Kop & Tahun Ajaran → Mapel/KKM → Master Guru → Master Rombel & fitur ***Carry-Over* Ganjil→Genap `v1.4.0`** + kolom terpisah `NISN`/`NIS` → Master Jadwal → Kalender Libur); meninjau **Dashboard Monitoring** & **Supervisi Modul Ajar**; serta cek Backup DB. |
| 15 mnt | **4. Persiapan Menjadi *Co-Facilitator* Bimtek Guru** | Simulasi membantu guru yang lupa password (reset di *Master Guru* JurnalGuru), membantu install PWA di HP Android/iPhone, dan menyiapkan kartu akun privat seluruh guru. |

---

## BAGIAN B — Silabus Bimtek Dewan Guru (*Mobile-First* / Berbasis HP)

- **Usulan Jadwal:** Senin, **11 Januari 2027** (siang, setelah KBM) atau Selasa, **12 Januari 2027**
- **Durasi:** **110 menit** *(70% praktik langsung di HP, 30% pemaparan)*
- **Peserta:** Seluruh Bapak/Ibu Guru | **Perangkat:** **HP masing-masing** *(bila membawa laptop juga dipersilakan untuk latihan Bank Soal CBT)*
- **Buku Panduan Pegangan:** `PANDUAN_GURU_JURNALGURU_v1.4.0.html` & `PANDUAN_GURU_WEB_UTAMA_v1.12.2.html` + cetak **Lembar Contekan Cepat (*Cheat Sheet* 1 Halaman)**

### Persiapan Ruangan Sebelum Guru Masuk
- [ ] **Proyektor + *Screen Mirroring* HP Pemateri** (pakai `scrcpy` kabel USB ke laptop atau tampilan mode mobile Chrome DevTools `F12`) agar guru melihat persis layar HP yang sama dengan milik mereka!
- [ ] **Wi-Fi ruangan diuji** untuk 40–60 HP + siapkan 1–2 hotspot cadangan (dan ingatkan guru menyiapkan kuota pribadi secukupnya).
- [ ] **Bagikan kartu / pesan WA pribadi berisi Email/NIP & password awal** kepada masing-masing guru sebelum sesi dimulai.
- [ ] **Tim Admin/Operator (3–4 orang)** berdiri tersebar di baris kursi untuk membantu guru yang kesulitan secara langsung (*zero guru tertinggal*).

### Susunan Modul Praktik (110 Menit)

| Durasi | Modul | Materi & Langkah Praktik di HP |
| :---: | :--- | :--- |
| **15 mnt** | **Modul 1 — Kenalan Ekosistem (2 Web, 1 Akun)** | Penjelasan santai tanpa istilah teknis rumit: bedanya **Website Utama** (untuk publik, PINTAR, CBT) dan **JurnalGuru** (buku kerja harian guru). Tekankan: **“Bapak/Ibu cukup ingat 1 akun JurnalGuru saja — untuk masuk Portal Guru di Website Utama tinggal klik, otomatis tersambung!”** |
| **20 mnt** | **Modul 2 — Login, Install PWA di HP & Tanda Tangan Digital** | **Praktik bersama di HP:**<br>1. Buka `https://jurnalguru.smpn2lemahabang.sch.id` di Chrome (Android) atau Safari (iPhone).<br>2. Login dengan email/NIP + password awal (tunjukkan ikon mata lihat/sembunyikan kata sandi).<br>3. Klik tombol **`Install Aplikasi JurnalGuru`** (Android) atau *Bagikan → Tambah ke Layar Utama* (iPhone) agar ikon **`JG`** tampil seperti aplikasi biasa di HP.<br>4. Buka menu **Profil & Tanda Tangan Digital** → ganti password standar menjadi password pribadi yang mudah diingat (minimal 8 karakter) → buat **Tanda Tangan Digital** langsung memakai jari di layar HP → Simpan! |
| **35 mnt** | **Modul 3 — Rutinitas Harian 3 Menit di JurnalGuru** | **Praktik langsung di kelas ajar masing-masing lewat HP:**<br>1. Cek **`Jadwal Hari Ini`** → masuk ke salah satu **Buku Kelas**.<br>2. **Absensi** (klik cepat H/S/I/A — tidak sampai 1 menit per kelas).<br>3. **Jurnal Harian KBM** (isi materi, catatan pembelajaran, simpan).<br>4. **Nilai** (buat/lihat 1 kolom penilaian & input contoh nilai) + perkenalkan fitur **Sharing Nilai Mandiri Murid** (agar murid/orang tua bisa cek nilai sendiri dengan NISN/NIS, dilengkapi opsi anti-screenshot!).<br>5. Tunjukkan cara unduh **Rekap PDF & Excel** (otomatis menampilkan Kop Sekolah & TTD Digital yang baru dibuat!). |
| **25 mnt** | **Modul 4 — Pindah Otomatis via SSO ke Portal Guru (PINTAR & CBT)** | **Praktik di HP:**<br>1. Dari JurnalGuru, buka tautan **Portal Guru Website Utama** (atau buka `smpn2lemahabang.sch.id` → dropdown **Portal → Guru** → **Login Portal Web Utama**) → buktikan masuk ke `/guru` memakai **1 akun yang sama**.<br>2. **PINTAR (`Materi & Modul Ajar`)**: tunjukkan cara mengunggah materi PDF/ringkasan agar langsung muncul di halaman `/akademik` siswa.<br>3. **CBT (`Ujian Siswa`)**: demo singkat membuat Bank Soal (pilihan ganda / mode soal & bobot desimal), Jadwal + Token Ujian, dan memantau hasil skor otomatis. *(Tips praktis: untuk mengetik 30–50 soal panjang lebih nyaman memakai **laptop/PC ruang guru**, sedangkan mengaktifkan token & melihat nilai bisa langsung dari **HP**!)*<br>4. Uji **Single Logout** (keluar bersih dari kedua portal). |
| **15 mnt** | **Modul 5 — Panduan Mandiri, *Exit Ticket* & Tanya Jawab** | 1. Tunjukkan menu **`Panduan Guru`** (`/panduan`) di sidebar JurnalGuru & di Portal Guru Website Utama — guru bisa mencari jawaban kapan saja langsung dari HP.<br>2. Bagikan PDF *Cheat Sheet* 1 halaman ke grup WA Guru.<br>3. Cek & kumpulkan ***Exit Ticket*** (Lampiran 1) + sesi tanya jawab. |

---

## LAMPIRAN 1 — Lembar Tugas Praktik & *Exit Ticket* Dewan Guru *(Siap Cetak)*

> **Nama Guru:** ...................................................... &nbsp;&nbsp; **Mapel:** .................................  
> **HP yang Dipakai:** [ ] Android &nbsp; [ ] iPhone &nbsp;&nbsp;&nbsp; **Status:** [ ] Selesai Semua &nbsp; [ ] Perlu Pendampingan Lanjutan

Silakan beri tanda centang (**✓**) setelah berhasil mempraktikkan langsung di HP Anda:

- [ ] **1. Login & Ganti Password**: Berhasil masuk ke `https://jurnalguru.smpn2lemahabang.sch.id` dan memperbarui kata sandi pribadi.
- [ ] **2. Install Aplikasi (PWA)**: Ikon **`JurnalGuru (JG)`** sudah terpasang di layar utama HP.
- [ ] **3. Tanda Tangan Digital**: Sudah membuat dan menyimpan TTD Digital di menu *Profil & Tanda Tangan Digital*.
- [ ] **4. Praktik Buku Kelas**: Sudah membuka *Jadwal Hari Ini* dan melihat/mencoba menu **Absensi**, **Jurnal Harian**, dan **Nilai**.
- [ ] **5. Akses SSO & Panduan**: Berhasil masuk ke **Portal Guru Website Utama** (`/guru`) dengan akun yang sama dan mengetahui letak menu **`Panduan Guru`**.

**Kendala / Pertanyaan yang Masih Ingin Dibantu (opsional):**  
........................................................................................................................................

---

## LAMPIRAN 2 — Template Pesan WhatsApp (Siap Copy-Paste)

### A. Pengumuman ke Grup WhatsApp Dewan Guru (H-2 / 9 Januari 2027)
> *Assalamu’alaikum Wr. Wb. Bapak/Ibu Dewan Guru SMP Negeri 2 Lemahabang yang kami hormati.*
>
> *Pada hari **Senin, 11 Januari 2027**, setelah Upacara Bendera kita akan melaksanakan **Peluncuran Resmi Website Sekolah (`smpn2lemahabang.sch.id`) & Aplikasi JurnalGuru (`jurnalguru.smpn2lemahabang.sch.id`)**, dilanjutkan dengan **Bimtek Praktik Penggunaan Aplikasi** pada:*
> - *Hari/Tanggal: **[isi hari & tanggal]***
> - *Waktu: **[isi jam]** WIB*
> - *Tempat: **[isi ruangan]***
>
> *Mohon Bapak/Ibu menyiapkan **HP dalam kondisi baterai penuh** (membawa laptop bersifat opsional). Informasi akun masing-masing akan dikirimkan secara pribadi oleh Admin sebelum acara. Terima kasih. Wassalamu’alaikum Wr. Wb.*

### B. Pesan Privat Akun Login ke Masing-Masing Guru *(Kirim 1-on-1, JANGAN di grup!)*
> *Assalamu’alaikum Bapak/Ibu **[Nama Guru]**, berikut akun terpadu (1 akun untuk JurnalGuru & Portal Guru Website Utama):*
> - *Link JurnalGuru: `https://jurnalguru.smpn2lemahabang.sch.id`*
> - *Email Login: `[email guru]`*
> - *Kata Sandi Awal: `[password awal]`*
>
> *Mohon segera ganti kata sandi melalui menu **Profil** saat pelatihan nanti dan jangan bagikan kata sandi kepada orang lain. Jika ada kendala, silakan hubungi Admin.*

### C. Pengumuman ke Grup Orang Tua / Wali Murid (H+0 / 11 Januari 2027 Sore)
> *Assalamu’alaikum Wr. Wb. Bapak/Ibu Orang Tua/Wali Murid SMP Negeri 2 Lemahabang.*
>
> *Alhamdulillah, hari ini **Website Resmi SMP Negeri 2 Lemahabang** telah resmi diluncurkan dan dapat diakses melalui HP/komputer di alamat:*
> 👉 **https://smpn2lemahabang.sch.id**
>
> *Melalui website ini, Bapak/Ibu dan putra-putri dapat mengikuti berita & prestasi sekolah, mengunduh materi belajar pada menu **PINTAR**, serta mengakses portal ujian **CBT** saat jadwal ulangan harian berlangsung. Terima kasih atas dukungan Bapak/Ibu. Wassalamu’alaikum Wr. Wb.*

---

## LAMPIRAN 3 — Rencana Pendampingan & Evaluasi Adopsi (30 Hari Pertama)

1. **Bentuk Kanal Bantuan**: siapkan 1 topik/grup WA *Helpdesk Digital Xpendala* (atau nomor admin) dan tunjuk **2–3 Guru Champion** (1 perwakilan tiap rumpun/jenjang) untuk mendampingi rekan sejawat secara santai.
2. **Evaluasi H+7 (Senin, 18 Januari 2027)**:
   - Admin membuka **Dashboard Monitoring JurnalGuru** untuk mengecek berapa % guru yang sudah login, mengisi TTD Digital, dan mulai mengisi absensi/jurnal harian.
   - Guru yang belum login dihubungi secara personal (bantuan 5 menit langsung di ruang guru — tanpa menyalahkan).
3. **Evaluasi H+30 (Pertengahan Februari 2027)**:
   - Rapat evaluasi singkat 15 menit bersama Kepala Sekolah & Wakasek: cek tren pengisian jurnal harian, jumlah materi **PINTAR**, percobaan ulangan harian **CBT** perdana, serta hasil pengecekan backup VPS (`/var/log/smpn2-backup.log`) dan status persetujuan final **Google Workspace for Education Fundamentals**.
