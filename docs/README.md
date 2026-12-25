# Dokumentasi & Buku Panduan Resmi — Website SMP Negeri 2 Lemahabang (Xpendala)

**© 2026 Website Resmi SMP Negeri 2 Lemahabang (Xpendala). All rights reserved.**

Folder `docs/` ini berisi **2 Buku Panduan resmi** dalam format **Markdown (`.md`)** (mudah dibaca dan diperbarui) serta **HTML Siap Cetak PDF (`.html`)** (100% dapat dibuka secara offline, siap dicetak menjadi buku PDF, dan **otomatis ditampilkan langsung di dalam panel web** melalui menu sidebar **`Panduan Admin`** di `/admin` serta **`Panduan Guru`** di `/guru`).

## Daftar Berkas

| Berkas | Sasaran Pembaca | Keterangan |
| :--- | :--- | :--- |
| [`GUIDEBOOK_PORTAL_ADMIN.md`](GUIDEBOOK_PORTAL_ADMIN.md) | Administrator Utama Website & Operator Sekolah | Sumber Markdown panduan Profil/Hero, Kepala Sekolah, Berita, SPMB, Materi PDF, CBT, Kebijakan Maks. 3 Admin & Proteksi SSO, serta Backup & Restore. |
| [`GUIDEBOOK_PORTAL_ADMIN.html`](GUIDEBOOK_PORTAL_ADMIN.html) | Administrator Utama Website & Operator Sekolah | **Siap Cetak PDF** — lengkap dengan sampul, daftar isi interaktif, diagram alur kerja, Checklist 1 Halaman, dan FAQ. |
| [`GUIDEBOOK_PORTAL_GURU.md`](GUIDEBOOK_PORTAL_GURU.md) | Seluruh Bapak/Ibu Guru | Sumber Markdown panduan login SSO 2-arah, publikasi Materi & Modul Ajar (PDF), Bank & Butir Soal CBT, Jadwal/Token, dan Live Monitoring. |
| [`GUIDEBOOK_PORTAL_GURU.html`](GUIDEBOOK_PORTAL_GURU.html) | Seluruh Bapak/Ibu Guru | **Siap Cetak PDF** — lengkap dengan sampul, daftar isi interaktif, Lembar Contekan Cepat (*Cheat Sheet* 1 Halaman), dan FAQ. |

## Akses di Dalam Aplikasi & Cara Cetak PDF

1. **Portal Admin (`/admin`):** Buka menu sidebar **`Panduan Admin`** (kelompok *Bantuan & Panduan*). Admin dapat berpindah cepat antara tab **Panduan Portal Admin** dan **Panduan Portal Guru**, mencari topik, serta mengklik **`Versi Cetak / Simpan PDF`**.
2. **Portal Guru (`/guru`):** Buka menu sidebar **`Panduan Guru`** (kelompok *Bantuan & Panduan*), gunakan pencarian topik cepat, atau klik **`Versi Cetak / Simpan PDF`**.
3. **Sinkronisasi Otomatis:** Saat dibuka dari dalam aplikasi atau halaman cetak PDF, placeholder `[URL Website]`, `[Kontak Admin]`, nama sekolah, serta nomor versi `vX.Y.Z` otomatis terisi dari data **`Profil Sekolah`** dan `config('app.version')`.
