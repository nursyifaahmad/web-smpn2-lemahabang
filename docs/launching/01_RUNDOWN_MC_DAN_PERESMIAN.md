# Rundown, Naskah MC, Sambutan Kepala Sekolah & SOP Peresmian

**Acara:** Grand Launching Website Resmi Sekolah & Aplikasi JurnalGuru SMP Negeri 2 Lemahabang (*Xpendala*)  
**Hari / Tanggal:** Senin, 11 Januari 2027  
**Waktu:** ±07.40 – 08.15 WIB *(langsung setelah Upacara Bendera selesai, durasi ringkas ±35 menit agar siswa tetap bugar)*  
**Lokasi:** Lapangan Upacara SMP Negeri 2 Lemahabang  
**Peserta:** Seluruh Warga Sekolah (Kepala Sekolah, Dewan Guru, Staf TU, dan ±752 Peserta Didik)

---

## 1. Timeline Persiapan (H-10 s.d. Hari H)

| Waktu | Agenda | Penanggung Jawab | Target Selesai |
| :--- | :--- | :--- | :--- |
| **Sel–Kam, 29 Des – 2 Jan** | Finalisasi desain banner berdasarkan [`02_BRIEF_DESAIN_BANNER_DAN_QR.md`](02_BRIEF_DESAIN_BANNER_DAN_QR.md) + lampirkan `qr-smpn2lemahabang.svg`; uji scan QR di layar & print A4. | Admin Digital / Humas | Desain disetujui Kepala Sekolah |
| **Sen–Sel, 4–5 Jan** | Kirim desain banner ke percetakan (Flexi Korea 440 gsm *doff/matte*, ukuran `4×2 m`); siapkan kain tirai penutup + tali tarik samping/velcro. | Panitia / Sarpras | Banner & tirai siap |
| **Rab–Kam, 6–7 Jan** | **Kesiapan Teknis VPS & Konten**: deploy versi terbaru (`v1.12.2` & `v1.4.0`), jalankan *carry-over* rombel Genap (bila sudah masuk Genap), pastikan akun seluruh guru aktif & akun demo dihapus, kompres foto beranda (≤ 400 KB), jalankan `backup.sh all`, dan cetak 4 PDF Panduan + *Cheat Sheet* 1 halaman. | Admin / Operator | VPS 3/3 `healthy` & konten bersih |
| **Jum–Sab, 8–9 Jan** | **Bimtek Khusus Admin, Operator & Wakasek** (±90 menit) + pemasangan rangka banner di lapangan + **Gladi Resik tarik tirai 2–3 kali** + cek sound system. | Admin Digital, Wakasek, Sarpras | Tim Admin siap jadi pendamping & tirai lancar 100% |
| **Senin, 11 Jan (07.40 WIB)** | **Grand Launching** di Lapangan Upacara → dokumentasi foto langsung diunggah menjadi berita utama hari itu! | Kepala Sekolah, MC, Dokumentasi | Banner terbuka mulus & berita live |
| **Senin, 11 Jan (Siang) / Sel, 12 Jan** | **Bimtek Praktik Dewan Guru (*Mobile-First* HP)** (±110 menit) di ruang guru/aula. | Pemateri & Tim Admin (*Co-Facilitator*) | ≥ 90% guru lulus *Exit Ticket* |

### Checklist Teknis VPS (Wajib Dicek H-2 / 9 Januari)
```bash
# 1. Backup dulu sebelum update
sudo /srv/smpn2-stack/scripts/backup.sh all

# 2. Pastikan kedua web menjalankan versi terbaru dari GitHub
/srv/smpn2-stack/scripts/deploy-web-utama.sh
/srv/smpn2-stack/scripts/deploy-jurnalguru.sh

# 3. Verifikasi 3 container sehat & RAM lega
docker compose -f /srv/smpn2-stack/docker-compose.yml ps
free -h && df -h
```

---

## 2. Rundown Detail Acara Launching (Senin, 11 Januari 2027)

| Jam (WIB) | Durasi | Segmen | Keterangan & Petugas |
| :--- | :---: | :--- | :--- |
| **07.00 – 07.40** | 40 mnt | Upacara Bendera Hari Senin | Berjalan seperti biasa. Banner sudah terpasang tertutup kain tirai di sisi podium/depan lapangan. |
| **07.40 – 07.44** | 4 mnt | **Pembukaan Launching** | Pemimpin upacara mengistirahatkan barisan *(“Istirahat di tempat, grak!”)*. MC mengambil alih mikrofon. |
| **07.44 – 07.52** | 8 mnt | **Sambutan Kepala Sekolah** | Ibu **Teti Kusmiyati, S.Pd., M.M.** menyampaikan makna transformasi digital SMPN 2 Lemahabang (Website Resmi, PINTAR, CBT, & JurnalGuru). |
| **07.52 – 07.57** | 5 mnt | **Prosesi Peresmian & Pembukaan Tirai Banner** | Kepala Sekolah didampingi Wakasek/perwakilan Guru & OSIS maju ke depan banner → mengucapkan **Kalimat Peresmian** → MC memimpin hitung mundur **`3… 2… 1…`** → **tirai banner dibuka** → efek fanfare/sirine singkat & tepuk tangan meriah seluruh warga sekolah. |
| **07.57 – 08.05** | 8 mnt | **Pengenalan Singkat 3 Layanan untuk Siswa** | Pemateri/Admin menjelaskan secara singkat & menarik dari pengeras suara: alamat `smpn2lemahabang.sch.id`, kegunaan **PINTAR** (materi & tugas PDF), **CBT** (ulangan harian jujur & cepat), dan cara cek info sekolah dari rumah. |
| **08.05 – 08.13** | 8 mnt | **Foto Bersama & Dokumentasi** | Sesi foto 1: Kepala Sekolah + Dewan Guru & TU di depan banner. Sesi foto 2: pose bersama seluruh siswa (latar lapangan penuh). |
| **08.13 – 08.15** | 2 mnt | **Penutup & Pembubaran Barisan** | MC menutup acara, menginformasikan jadwal Bimtek Dewan Guru (sesi siang), lalu barisan dibubarkan tertib ke kelas. |

---

## 3. Naskah Lengkap MC (Pembawa Acara)

> *Catatan untuk MC: cetak dengan ukuran huruf besar (14–16 pt), gunakan nada suara energik, hangat, dan jelas. Pastikan 2 petugas penarik tirai dan operator sound system sudah siap di posisi sejak awal sambutan Kepala Sekolah.*

### A. Pembukaan *(07.40 WIB — setelah pasukan diistirahatkan)*
> *“Assalamu’alaikum warahmatullahi wabarakatuh. Selamat pagi dan salam sejahtera untuk kita semua.*
> *Yang terhormat Kepala SMP Negeri 2 Lemahabang, Ibu **Teti Kusmiyati, S.Pd., M.M.***
> *Yang kami hormati Bapak dan Ibu Wakil Kepala Sekolah, Dewan Guru, serta Staf Tata Usaha.*
> *Dan anak-anakku siswa-siswi SMP Negeri 2 Lemahabang — keluarga besar Xpendala — yang kami banggakan!*
>
> *Pagi yang cerah ini menjadi hari bersejarah bagi sekolah kita. Setelah menyelesaikan Upacara Bendera, kita tidak langsung bubar dulu, karena hari ini kita akan bersama-sama menyaksikan **Peluncuran Resmi Ekosistem Digital SMP Negeri 2 Lemahabang**, yaitu **Website Resmi Sekolah (`smpn2lemahabang.sch.id`)** beserta **Aplikasi Administrasi Guru Terpadu (`JurnalGuru`)**.*
>
> *Untuk mengawali momen istimewa ini, marilah kita dengarkan bersama sambutan sekaligus peresmian dari Kepala SMP Negeri 2 Lemahabang. Kepada yang terhormat Ibu **Teti Kusmiyati, S.Pd., M.M.**, kami persilakan.”*

### B. Prosesi Pembukaan Tirai Banner *(07.52 WIB — tepat setelah Kepala Sekolah selesai sambutan)*
> *(Saat Kepala Sekolah menuju depan banner tertutup tirai, didampingi Wakasek dan 2 perwakilan Pengurus OSIS; 2 petugas penarik tirai berdiri siap di sisi kiri & kanan banner.)*
>
> *“Bapak, Ibu, dan seluruh siswa-siswi SMP Negeri 2 Lemahabang, saat yang kita nantikan telah tiba. Mari kita saksikan bersama peresmian Website Resmi dan Aplikasi JurnalGuru SMP Negeri 2 Lemahabang. Kepada Ibu Kepala Sekolah, kami persilakan untuk mengucapkan kalimat peresmian.”*
>
> *(Kepala Sekolah mengucapkan kalimat peresmian — lihat Bagian 4 di bawah.)*
>
> *(Begitu Kepala Sekolah selesai mengucapkan “…resmi saya nyatakan diluncurkan!”, MC langsung berseru penuh semangat:)*
> *“Mari kita hitung mundur bersama dengan suara lantang!*
> ***TIGA… DUA… SATU…!*** *(Petugas menarik tirai banner ke samping, operator sound memutar efek tepuk tangan/fanfare pendek 5 detik!)*
> *Beri tepuk tangan yang paling meriah untuk **smpn2lemahabang.sch.id** — Wajah Digital Baru SMP Negeri 2 Lemahabang!”*

### C. Pengenalan Singkat Layanan untuk Warga Sekolah *(07.57 WIB)*
> *“Terima kasih Ibu Kepala Sekolah dan seluruh pendamping. Anak-anakku sekalian, lihat banner besar di depan kita! Mulai hari ini, SMP Negeri 2 Lemahabang resmi hadir di alamat **`smpn2lemahabang.sch.id`**. Untuk mengenal sekilas manfaatnya bagi kalian semua — mulai dari **PINTAR** sampai **CBT** — mari kita dengarkan pemaparan singkat dari Tim Pengembang/Admin Digital sekolah kita.”*
>
> *(Pemaparan singkat 5–7 menit: jelaskan bahwa siswa tidak perlu khawatir — cukup buka `smpn2lemahabang.sch.id` dari HP di rumah bersama orang tua untuk melihat berita, prestasi, mengunduh materi/modul ajar di menu **PINTAR**, melihat nilai secara mandiri, dan mengenal **CBT** untuk ulangan harian yang jujur dan modern.)*

### D. Foto Bersama & Penutup *(08.05 – 08.15 WIB)*
> *“Alhamdulillah, seluruh rangkaian peresmian telah berjalan dengan lancar. Sebelum barisan dibubarkan, kami mengundang Ibu Kepala Sekolah beserta seluruh Bapak/Ibu Guru dan Staf TU untuk berfoto bersama di depan banner peresmian — foto ini insyaAllah akan langsung tayang sebagai berita perdana hari ini di `smpn2lemahabang.sch.id`!*
> *(Setelah foto guru selesai, arahkan kamera menghadap seluruh siswa untuk foto bersama satu lapangan.)*
>
> *Sebagai pengingat, untuk Bapak dan Ibu Guru, hari ini kita juga akan melaksanakan **Pelatihan Praktik (Bimtek)** agar semakin lancar menggunakan JurnalGuru dan Portal Guru cukup dari HP masing-masing pada pukul **[isi jam, mis. 13.00 WIB]** bertempat di **[isi ruangan, mis. Ruang Guru / Aula]**. Mohon membawa HP dalam kondisi baterai penuh.*
>
> *Demikian rangkaian peluncuran hari ini. Mari terus wujudkan budaya **GIAT — Gotong Royong, Inovatif, Aktif, dan Taqwa**. Terima kasih atas perhatiannya. Wassalamu’alaikum warahmatullahi wabarakatuh.”*

---

## 4. Draf Sambutan Singkat & Kalimat Peresmian Kepala Sekolah

> *Disiapkan untuk Ibu **Teti Kusmiyati, S.Pd., M.M.** — durasi baca ±5–6 menit (sangat pas untuk suasana lapangan pagi).*

*Assalamu’alaikum warahmatullahi wabarakatuh.*  
*Selamat pagi, salam sejahtera bagi kita semua.*

Bapak dan Ibu Wakil Kepala Sekolah, Bapak dan Ibu Dewan Guru, Staf Tata Usaha yang saya hormati, serta anak-anakku siswa-siswi SMP Negeri 2 Lemahabang yang Ibu cintai dan banggakan.

Puji syukur marilah senantiasa kita panjatkan ke hadirat Allah SWT, Tuhan Yang Maha Esa, karena atas rahmat dan karunia-Nya pada pagi hari Senin, 11 Januari 2027 ini kita masih diberi kesehatan untuk melaksanakan upacara bendera sekaligus menyaksikan satu langkah maju bagi sekolah kita tercinta.

Anak-anakku dan Bapak-Ibu sekalian,  
Perkembangan teknologi digital hari ini menuntut sekolah untuk terus beradaptasi, terbuka, dan memberikan layanan pendidikan yang semakin cepat, rapi, dan transparan. Berangkat dari semangat budaya sekolah kita **GIAT — Gotong Royong, Inovatif, Aktif, dan Taqwa** — hari ini SMP Negeri 2 Lemahabang resmi menghadirkan dua layanan digital terpadu karya kita bersama:

1. **Website Resmi SMP Negeri 2 Lemahabang (`smpn2lemahabang.sch.id`)**, sebagai jendela informasi resmi bagi masyarakat, orang tua, dan siswa — yang dilengkapi menu **PINTAR** (*Pusat Informasi Tugas dan Materi Ajar*) agar anak-anak mudah mengakses modul belajar, serta portal **CBT** untuk mendukung ulangan harian yang lebih modern, cepat, dan melatih kejujuran.
2. **Aplikasi JurnalGuru (`jurnalguru.smpn2lemahabang.sch.id`)**, sebagai ruang administrasi digital terpadu bagi Bapak dan Ibu Guru untuk mencatat absensi, jurnal harian, penilaian, hingga modul ajar secara tertib, efisien, dan terhubung langsung dalam satu akun dengan Portal Guru di Website Utama.

Harapan Ibu sangat sederhana namun bermakna: teknologi ini **bukan sekadar pajangan**, melainkan alat bantu nyata agar Bapak dan Ibu Guru semakin ringan dalam administrasi sehingga lebih fokus mendidik di kelas, dan agar anak-anakku sekalian semakin semangat belajar serta memanfaatkan gawai untuk hal-hal yang positif dan berprestasi.

Mari kita jaga, manfaatkan, dan kembangkan bersama layanan digital ini demi kemajuan SMP Negeri 2 Lemahabang.

*(Berhenti sejenak, menghadap seluruh warga sekolah di depan banner yang masih tertutup tirai)*

### Kalimat Peresmian *(Dibaca lantang & mantap)*
> ***“Dengan mengucap Bismillahirrahmanirrahim, pada hari ini, Senin tanggal 11 Januari 2027, Website Resmi SMP Negeri 2 Lemahabang (`smpn2lemahabang.sch.id`) beserta Aplikasi Administrasi Guru Terpadu JurnalGuru secara resmi saya nyatakan DILUNCURKAN!”***

*(Langsung disambut hitung mundur MC: “Tiga… Dua… Satu…!” dan penarikan tirai banner!)*

*Wassalamu’alaikum warahmatullahi wabarakatuh.*

---

## 5. SOP Teknis Pembukaan Tirai Banner (Anti-Macet di Lapangan)

Agar momen klimaks berjalan dramatis dan 100% bebas insiden:

1. **Struktur Rangka**: pasang banner ukuran `4×2 m` (atau `3×1,5 m`) pada rangka besi/bambu/truss yang kokoh dan **diberi pemberat (karung pasir/batako)** di kaki rangka agar tidak roboh tertiup angin lapangan.
2. **Kain Tirai Penutup**:
   - Gunakan **kain ringan tidak tembus pandang** (mis. kain satin/peles warna biru tua atau putih, dibagi 2 belahan kiri-kanan di tengah agar terbuka simetris seperti tirai panggung!).
   - Kaitkan bagian atas kain ke **kawat sling / tali tambang kecil** dengan cincin tirai (atau jepitan lepas cepat / *velcro*) sehingga cukup ditarik ke kiri & kanan dalam 2 detik — **hindari peniti atau ikatan mati!**
   - Beri sedikit pemberat lembut di tepi bawah kain (atau jepit ringan yang lepas saat ditarik) agar kain tidak tersingkap angin *sebelum* waktunya!
3. **Petugas Khusus (2 Orang)**: 1 petugas di belakang sisi kiri, 1 petugas di belakang sisi kanan. Begitu MC mengucap **“SATU!”**, keduanya menarik tali bersamaan ke arah luar hingga seluruh permukaan banner + QR Code terbuka sempurna.
4. **Gladi Resik Wajib (H-1 / Sabtu 9 Januari)**: uji tarik tirai **minimal 3 kali** dengan aba-aba MC, cek arah cahaya matahari terhadap kamera dokumentasi, dan cek volume musik fanfare/sirine pendek (5–8 detik).
5. **Dokumentasi Cepat (H+0)**: sebelum jam 12.00 WIB, unggah 3–5 foto terbaik (kompres terlebih dahulu ke **≤ 300 KB / foto**) menjadi **Berita Utama** di `https://smpn2lemahabang.sch.id/admin` agar orang tua/siswa yang membuka website sepulang sekolah langsung melihat momen peluncuran!
