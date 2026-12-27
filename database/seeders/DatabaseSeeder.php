<?php

namespace Database\Seeders;

use App\Models\AcademicMaterial;
use App\Models\Achievement;
use App\Models\Extracurricular;
use App\Models\Facility;
use App\Models\Gallery;
use App\Models\Post;
use App\Models\SchoolProfile;
use App\Models\SpmbInfo;
use App\Models\TeacherStaff;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Admin Utama
        $admin = User::updateOrCreate(
            ['email' => 'admin@smpn2lemahabang.sch.id'],
            [
                'name' => 'Administrator SMPN 2 Lemahabang',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'nip' => '198001012005011001',
                'phone' => '081234567890',
            ]
        );

        // 2. Profil Sekolah
        SchoolProfile::updateOrCreate(
            ['id' => 1],
            [
                'school_name' => 'SMP Negeri 2 Lemahabang',
                'npsn' => '20214811',
                'accreditation' => 'A',
                'welcome_title' => 'Selamat Datang di Official Website SMPN 2 Lemahabang',
                'welcome_message' => 'Sekolah Menengah Pertama (SMP) adalah jenjang pendidikan menengah pertama untuk siswa setelah menyelesaikan pendidikan dasar. SMP Negeri 2 Lemahabang merupakan salah satu sekolah negeri berprestasi yang diselenggarakan oleh Pemerintah Daerah Kabupaten Cirebon dengan akreditasi A, berdiri dan mulai beroperasi pada 10 Maret 2008.',
                'headmaster_name' => 'Teti Kusmiyati, S.Pd., M.M.',
                'headmaster_photo' => 'assets/img/avatar-1.png',
                'headmaster_bio' => "Nama: Teti Kusmiyati, S.Pd., M.M.\nTempat, Tanggal Lahir: Cirebon, 4 November 1970\nAlamat: Karangsembung, Kab. Cirebon\nAgama: Islam\nPangkat/Jabatan: Kepala Sekolah\nRiwayat Pendidikan: SD (1983), SMP (1986), SMA (1989), S1 Pendidikan, S2 Manajemen Pendidikan.",
                'vision' => 'Terwujudnya Siswa/i SMP Negeri 2 Lemahabang Yang Gotong Royong, Inovatif, Aktif, Taqwa (GIAT), dan Berwawasan Lingkungan.',
                'mission' => "1. Meningkatkan keimanan dan ketaqwaan kepada Tuhan YME melalui penanaman budi pekerti dan program kegiatan keagamaan.\n2. Melaksanakan pembelajaran aktif, inovatif, kreatif, efektif, dan menyenangkan (PAIKEM).\n3. Mengembangkan budaya kompetitif bagi siswa dalam upaya meningkatkan prestasi di segala bidang.\n4. Mengembangkan bakat, minat, kemampuan serta kreatifitas siswa agar tumbuh dan berkembang secara optimal.\n5. Menumbuhkan kesadaran dan kepedulian warga sekolah terhadap kelestarian lingkungan hidup.\n6. Mewujudkan lingkungan sekolah yang bersih, asri, nyaman, dan ramah anak.",
                'phone' => '(0231) 8639355',
                'email' => 'info@smpn2lemahabang.sch.id',
                'address' => 'Jalan KH. Hasyim Asyari Sindanglaut, Cipeujeuh Kulon, Kec. Lemahabang, Kab. Cirebon, Jawa Barat 45183',
                'maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3961.459875434383!2d108.60447497475619!3d-6.835335693162699!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6f1b2df965f223%3A0xf590dbc715e8a3a7!2sSMP%20Negeri%202%20Lemahabang!5e0!3m2!1sid!2sid!4v1739331614667!5m2!1sid!2sid',
                'facebook_url' => 'https://facebook.com',
                'instagram_url' => 'https://instagram.com/xpendala.id',
                'youtube_url' => 'https://youtube.com',
            ]
        );

        // 3. Daftar Dewan Guru (33 Guru) & Buat Akun Login Guru
        $guruList = [
            ['name' => 'Hj. Supriyatin, M.Pd.I.', 'subject' => 'Pendidikan Agama Islam', 'gender' => 'f'],
            ['name' => 'Dra. Eem Amirah', 'subject' => 'Bahasa Indonesia', 'gender' => 'f'],
            ['name' => 'Maman Suparman, S.E.', 'subject' => 'Ilmu Pengetahuan Sosial', 'gender' => 'm'],
            ['name' => 'Rudi Indrawan, S.Pd.', 'subject' => 'Olah Raga (PJOK)', 'gender' => 'm'],
            ['name' => 'Tohir, S.Ag.', 'subject' => 'Pendidikan Agama Islam', 'gender' => 'm'],
            ['name' => 'Watiah, S.Pd.', 'subject' => 'Matematika', 'gender' => 'f'],
            ['name' => 'Susilawati, S.Pd.', 'subject' => 'Matematika', 'gender' => 'f'],
            ['name' => 'Linlin Suherlina, S.E.', 'subject' => 'Ilmu Pengetahuan Sosial', 'gender' => 'f'],
            ['name' => 'Susi Herlina, M.Pd.', 'subject' => 'Bahasa Indonesia', 'gender' => 'f'],
            ['name' => 'Tri Mulyani, S.Pd.', 'subject' => 'Bahasa Inggris', 'gender' => 'f'],
            ['name' => 'Aditya Sri Rumawas, S.Pd.', 'subject' => 'Ilmu Pengetahuan Alam', 'gender' => 'm'],
            ['name' => 'Muhamad Irfan, S.Pd.', 'subject' => 'Bahasa Inggris', 'gender' => 'm'],
            ['name' => 'Suryati, S.Pd.I.', 'subject' => 'Bahasa Cirebon', 'gender' => 'f'],
            ['name' => 'Ismail, S.Pd.I.', 'subject' => 'Pendidikan Agama Islam', 'gender' => 'm'],
            ['name' => 'Intan Putri R., S.Pd.', 'subject' => 'Bahasa Inggris', 'gender' => 'f'],
            ['name' => 'Soetan Asrul S., S.Pd.', 'subject' => 'Olah Raga (PJOK)', 'gender' => 'm'],
            ['name' => 'Kiki Sukirno, S.Pd.', 'subject' => 'Bahasa Indonesia', 'gender' => 'm'],
            ['name' => 'Dudi Gumilar, S.Pd.', 'subject' => 'Ilmu Pengetahuan Alam', 'gender' => 'm'],
            ['name' => 'Nopi Nopiani, S.Pd.', 'subject' => 'Seni Budaya & Prakarya', 'gender' => 'f'],
            ['name' => 'Moh. Rifki Firdiansyah, S.Pd.', 'subject' => 'Matematika', 'gender' => 'm'],
            ['name' => 'Maksum, S.Kom., M.Pd.', 'subject' => 'Informatika', 'gender' => 'm'],
            ['name' => 'Ade Sri Putih, M.Pd.', 'subject' => 'Pendidikan Pancasila', 'gender' => 'f'],
            ['name' => 'Ahmad Nashih, S.Pd.', 'subject' => 'Pendidikan Pancasila', 'gender' => 'm'],
            ['name' => 'Teti Oktaviani, S.Pd.', 'subject' => 'Bimbingan Konseling', 'gender' => 'f'],
            ['name' => 'Suningsih, S.Ag.', 'subject' => 'Ilmu Pengetahuan Sosial', 'gender' => 'f'],
            ['name' => 'Purwanto, S.Pd.', 'subject' => 'Bahasa Inggris', 'gender' => 'm'],
            ['name' => 'Afnita Puspitasari, S.Pd.', 'subject' => 'Bahasa Indonesia', 'gender' => 'f'],
            ['name' => 'Sri Rahayu, S.Pd.', 'subject' => 'Ilmu Pengetahuan Alam', 'gender' => 'f'],
            ['name' => 'Yogi Setiawan, S.Pd.', 'subject' => 'Matematika', 'gender' => 'm'],
            ['name' => 'Lailina Muziyah, S.Pd.', 'subject' => 'Ilmu Pengetahuan Alam', 'gender' => 'f'],
            ['name' => 'Laelatul Nurjanah, S.E.', 'subject' => 'Seni Budaya & Prakarya', 'gender' => 'f'],
            ['name' => 'Nurul Maulina F., S.Pd.', 'subject' => 'Bahasa Indonesia', 'gender' => 'f'],
            ['name' => 'Ahmad Nursyifa, S.Kom.', 'subject' => 'Informatika', 'gender' => 'm'],
        ];

        $teacherUsers = [];
        $order = 1;
        foreach ($guruList as $guru) {
            $avatarImg = ($guru['gender'] === 'f') ? 'assets/img/avatar-1.png' : 'assets/img/avatar-2.png';
            $cleanEmailName = Str::slug(explode(',', $guru['name'])[0], '.');
            $email = $cleanEmailName . '@smpn2lemahabang.sch.id';

            // Buat akun User guru
            $userGuru = User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $guru['name'],
                    'password' => Hash::make('guru123'),
                    'role' => 'guru',
                    'subject' => $guru['subject'],
                    'avatar' => $avatarImg,
                ]
            );
            $teacherUsers[] = $userGuru;

            // Simpan profil di tabel teachers_and_staff
            TeacherStaff::updateOrCreate(
                ['name' => $guru['name']],
                [
                    'type' => 'guru',
                    'role_title' => 'Guru ' . $guru['subject'],
                    'subject' => $guru['subject'],
                    'photo' => $avatarImg,
                    'sort_order' => $order++,
                ]
            );
        }

        // 4. Staf Tata Usaha (9 Staf)
        $staffList = [
            ['name' => 'Ikhwanul Ma’arif, S.E.', 'role' => 'Kepala Tata Usaha', 'gender' => 'm'],
            ['name' => 'Nasir Sidik, A.Md.Kom', 'role' => 'Staf Administrasi & TI', 'gender' => 'm'],
            ['name' => 'M. Hasan', 'role' => 'Staf Kesiswaan & Persuratan', 'gender' => 'm'],
            ['name' => 'Dhiemas Anjar Saketi', 'role' => 'Staf Keuangan & BOS', 'gender' => 'm'],
            ['name' => 'Dewi Wahyuningsari', 'role' => 'Staf Administrasi Guru & Kurikulum', 'gender' => 'f'],
            ['name' => 'Maman Kardiman', 'role' => 'Staf Sarana Prasarana', 'gender' => 'm'],
            ['name' => 'Oong', 'role' => 'Petugas Keamanan & Ketertiban', 'gender' => 'm'],
            ['name' => 'Ade Abdul Yusup', 'role' => 'Petugas Kebersihan & Layanan Umum', 'gender' => 'm'],
            ['name' => 'Indi Amalia Jamrud', 'role' => 'Staf Perpustakaan', 'gender' => 'f'],
        ];

        foreach ($staffList as $staff) {
            $avatarImg = ($staff['gender'] === 'f') ? 'assets/img/avatar-1.png' : 'assets/img/avatar-2.png';
            TeacherStaff::updateOrCreate(
                ['name' => $staff['name']],
                [
                    'type' => 'staf_tu',
                    'role_title' => $staff['role'],
                    'photo' => $avatarImg,
                    'sort_order' => $order++,
                ]
            );
        }

        // 5. Fasilitas Sekolah
        $facilities = [
            [
                'name' => 'Lapangan Serbaguna',
                'description' => 'SMPN 2 Lemahabang menyediakan lapangan serbaguna yang luas untuk kegiatan upacara bendera, olahraga futsal, basket, voli, dan acara kesenian serta kegiatan kepramukaan.',
                'photo' => 'assets/img/service-1.jpg',
                'sort_order' => 1,
            ],
            [
                'name' => 'Laboratorium Komputer',
                'description' => 'Memiliki laboratorium komputer berstandar UBK/CAT dengan 32 unit PC berkecepatan tinggi, koneksi internet serat optik, AC, proyektor LCD, dan sound system untuk pembelajaran TIK dan ujian online.',
                'photo' => 'assets/img/service-2.jpg',
                'sort_order' => 2,
            ],
            [
                'name' => 'Laboratorium IPA',
                'description' => 'Ruang praktikum sains dilengkapi dengan peralatan mikroskop, model anatomis biologi, dan reagen kimia dasar untuk menunjang penelitian dan eksperimen sains siswa.',
                'photo' => 'assets/img/service-3.jpg',
                'sort_order' => 3,
            ],
            [
                'name' => 'Mushola Sekolah',
                'description' => 'Sarana ibadah yang bersih dan nyaman untuk kegiatan sholat berjamaah, pembinaan akhlak, dan kajian keagamaan rutin warga sekolah.',
                'photo' => 'assets/img/service-4.jpg',
                'sort_order' => 4,
            ],
            [
                'name' => 'Perpustakaan Digital & Ruang Baca',
                'description' => 'Koleksi buku referensi, novel sastra, buku kurikulum merdeka, serta akses pojok baca yang ramah siswa untuk memacu literasi.',
                'photo' => 'assets/img/service-5.jpg',
                'sort_order' => 5,
            ],
            [
                'name' => 'Restroom & Sanitasi Sehat',
                'description' => 'Fasilitas toilet terpisah untuk guru, siswa laki-laki, dan siswi perempuan dengan pasokan air bersih melimpah dan kebersihan terjaga.',
                'photo' => 'assets/img/service-6.jpg',
                'sort_order' => 6,
            ],
        ];

        foreach ($facilities as $fac) {
            Facility::updateOrCreate(['name' => $fac['name']], $fac);
        }

        // 6. Ekstrakurikuler
        $ekskul = [
            [
                'name' => 'Pramuka (Gugus Depan)',
                'description' => 'Berdasarkan Permendikbud RI No. 63 Tahun 2014, Pramuka adalah kegiatan wajib yang melatih kemandirian, kepemimpinan, gotong royong, dan kedisiplinan siswa.',
                'logo' => 'assets/img/logopramuka.png',
                'photo' => 'assets/img/offer-1.jpg',
            ],
            [
                'name' => 'Paskibra (Pasukan Pengibar Bendera)',
                'description' => 'Melatih ketahanan fisik, postur, disiplin baris-berbaris tinggi, serta loyalitas dan patriotisme generasi muda bangsa.',
                'logo' => 'assets/img/logopaskibra.png',
                'photo' => 'assets/img/offer-2.jpg',
            ],
            [
                'name' => 'Palang Merah Remaja (PMR)',
                'description' => 'Mendidik siswa memiliki jiwa kemanusiaan, keterampilan pertolongan pertama pada kecelakaan (P3K), donor darah, dan pola hidup sehat.',
                'logo' => 'assets/img/logopmr.png',
                'photo' => 'assets/img/offer-3.jpg',
            ],
            [
                'name' => 'OSIS (Organisasi Siswa Intra Sekolah)',
                'description' => 'Wadah pembentukan karakter kepemimpinan, demokrasi siswa, dan motor penggerak berbagai kegiatan kreatif sekolah.',
                'logo' => 'assets/img/logo-osis-smp.png',
                'photo' => 'assets/img/offer-4.jpg',
            ],
        ];

        foreach ($ekskul as $e) {
            Extracurricular::updateOrCreate(['name' => $e['name']], $e);
        }

        // 7. Berita & Pengumuman Sekolah
        $posts = [
            [
                'user_id' => $admin->id,
                'title' => 'Peringatan Hari Guru Nasional dan Hari Ulang Tahun PGRI di SMPN 2 Lemahabang',
                'slug' => 'peringatan-hari-guru-nasional-smpn-2-lemahabang',
                'category' => 'berita',
                'content' => '<p>SMP Negeri 2 Lemahabang menggelar upacara peringatan Hari Guru Nasional dengan khidmat. Seluruh petugas upacara dibawakan oleh dewan guru, diselingi pertunjukan seni dan apresiasi murid kepada guru-guru berprestasi.</p><p>Kepala Sekolah dalam amanatnya menyampaikan pentingnya adaptasi teknologi dan penguatan karakter Profil Pelajar Pancasila di era modern.</p>',
                'thumbnail' => 'assets/img/carousel-1.jpg',
                'is_published' => true,
                'published_at' => now()->subDays(2),
            ],
            [
                'user_id' => $admin->id,
                'title' => 'Pengumuman Jadwal Penilaian Asesmen Sumatif Akhir Jenjang Kelas IX',
                'slug' => 'pengumuman-jadwal-asesmen-sumatif-kelas-ix',
                'category' => 'pengumuman',
                'content' => '<p>Diberitahukan kepada seluruh peserta didik kelas IX bahwa Asesmen Sumatif Akhir Jenjang (Ujian Sekolah) akan dilaksanakan dengan sistem Computer Assisted Test (CAT). Diharapkan siswa mempersiapkan diri dan mematuhi tata tertib yang telah ditetapkan.</p>',
                'thumbnail' => 'assets/img/carousel-2.jpg',
                'is_published' => true,
                'published_at' => now()->subDays(5),
            ],
            [
                'user_id' => $admin->id,
                'title' => 'Gerakan Sekolah Adiwiyata: SMPN 2 Lemahabang Hijaukan Lingkungan Sekolah',
                'slug' => 'gerakan-sekolah-adiwiyata-hijaukan-lingkungan',
                'category' => 'berita',
                'content' => '<p>Sebagai sekolah berwawasan lingkungan, seluruh warga SMPN 2 Lemahabang bergotong royong melakukan penanaman bibit pohon buah dan tanaman hias di sepanjang taman sekolah guna menciptakan lingkungan belajar yang asri dan sejuk.</p>',
                'thumbnail' => 'assets/img/carousel-1.jpg',
                'is_published' => true,
                'published_at' => now()->subDays(10),
            ],
        ];

        foreach ($posts as $post) {
            Post::updateOrCreate(['slug' => $post['slug']], $post);
        }

        // 8. Portal Akademik (Materi Ajar & File Modul Guru)
        // Cari akun guru informatika & bahasa inggris
        $guruTIK = User::where('subject', 'Informatika')->first() ?? $admin;
        $guruInggris = User::where('subject', 'Bahasa Inggris')->first() ?? $admin;
        $guruMTK = User::where('subject', 'Matematika')->first() ?? $admin;

        $materials = [
            [
                'user_id' => $guruTIK->id,
                'title' => 'Modul Ajar Informatika Kelas IX: Algoritma dan Pemrograman Dasar',
                'slug' => 'modul-ajar-informatika-kelas-ix-algoritma',
                'subject' => 'Informatika',
                'grade' => 'IX',
                'description' => '<p>Materi komprehensif mengenai <strong>logika algoritma</strong>, diagram alir (<em>flowchart</em>), dan pengenalan konsep dasar pemrograman untuk siswa tingkat kelas IX semester ganjil.</p><ul><li>Definisi Algoritma</li><li>Simbol-simbol Flowchart Standar</li><li>Struktur Sekuensial, Percabangan, dan Perulangan</li></ul>',
                'pdf_file' => 'academic-materials/modul-informatika-kelas-ix.pdf',
                'download_count' => 45,
                'is_published' => true,
            ],
            [
                'user_id' => $guruInggris->id,
                'title' => 'English Module Grade VIII: Recount Text and Personal Experiences',
                'slug' => 'english-module-grade-viii-recount-text',
                'subject' => 'Bahasa Inggris',
                'grade' => 'VIII',
                'description' => '<p>Comprehensive learning material regarding generic structure, language features, and vocabulary of <strong>Recount Text</strong> with guided practice questions.</p><ol><li>Social Function of Recount Text</li><li>Generic Structure: Orientation, Events, Re-orientation</li><li>Past Tense Verbs & Time Connectives</li></ol>',
                'pdf_file' => 'academic-materials/modul-bahasa-inggris-kelas-viii.pdf',
                'download_count' => 62,
                'is_published' => true,
            ],
            [
                'user_id' => $guruMTK->id,
                'title' => 'Bahan Ajar Matematika Kelas VII: Persamaan dan Pertidaksamaan Linear Satu Variabel',
                'slug' => 'bahan-ajar-matematika-kelas-vii-ptlsv',
                'subject' => 'Matematika',
                'grade' => 'VII',
                'description' => '<p>Ringkasan rumus cepat, pemahaman konsep aljabar satu variabel, serta kumpulan latihan soal persiapan penilaian sumatif tengah semester.</p>',
                'pdf_file' => 'academic-materials/modul-matematika-kelas-vii.pdf',
                'download_count' => 88,
                'is_published' => true,
            ],
        ];

        foreach ($materials as $m) {
            AcademicMaterial::updateOrCreate(['slug' => $m['slug']], $m);
        }

        // 9. Prestasi Sekolah & Siswa
        $achievements = [
            [
                'title' => 'Juara 1 Lomba Catur Putra Pelajar',
                'winner_name' => 'Fajar Pratama (Kelas VIII B)',
                'level' => 'Kabupaten',
                'year' => '2024',
                'photo' => 'assets/img/team-1.jpg',
                'description' => 'Meraih medali emas pada Kejuaraan Olahraga Pelajar Tingkat Kabupaten Cirebon tahun 2024.',
            ],
            [
                'title' => 'Juara 2 Lomba Ketangkasan Baris Berbaris (LKBB)',
                'winner_name' => 'Tim Paskibra Pasukan Xpendala',
                'level' => 'Provinsi',
                'year' => '2024',
                'photo' => 'assets/img/team-2.jpg',
                'description' => 'Berhasil memboyong piala bergilir pada kompetisi baris-berbaris tingkat pelajar SMP/MTs se-Jawa Barat.',
            ],
            [
                'title' => 'Juara Harapan 1 Olimpiade Sains Nasional (OSN) IPA',
                'winner_name' => 'Siti Aisyah (Kelas IX A)',
                'level' => 'Kabupaten',
                'year' => '2024',
                'photo' => 'assets/img/team-3.jpg',
                'description' => 'Mewakili kontingen kecamatan Lemahabang dalam ajang seleksi OSN IPA Kabupaten Cirebon.',
            ],
        ];

        foreach ($achievements as $ach) {
            Achievement::updateOrCreate(['title' => $ach['title']], $ach);
        }

        // 10. Informasi SPMB / PPDB
        SpmbInfo::updateOrCreate(
            ['academic_year' => '2025/2026'],
            [
                'title' => 'Penerimaan Murid Baru (SPMB) SMP Negeri 2 Lemahabang Tahun Ajaran 2025/2026',
                'requirements' => "1. Berusia paling tinggi 15 tahun pada tanggal 1 Juli tahun berjalan.\n2. Telah menyelesaikan kelas 6 SD atau bentuk lain yang sederajat (Memiliki Ijazah / Surat Keterangan Lulus).\n3. Memiliki Akta Kelahiran atau Surat Keterangan Lahir.\n4. Memiliki Kartu Keluarga (KK) yang diterbitkan paling singkat 1 tahun sebelum pendaftaran.\n5. Pas foto berwarna ukuran 3x4 (3 lembar).\n6. Fotokopi Kartu KIP / PKH / KKS (khusus jalur Afirmasi).\n7. Piagam penghargaan / sertifikat kejuaraan asli (khusus jalur Prestasi).",
                'schedule_timeline' => "• Jalur Afirmasi & Prestasi: 16 - 20 Juni 2025\n• Pengumuman Jalur Afirmasi & Prestasi: 23 Juni 2025\n• Jalur Zonasi & Perpindahan Orang Tua: 25 - 30 Juni 2025\n• Pengumuman Jalur Zonasi: 3 Juli 2025\n• Daftar Ulang Peserta Didik Baru: 4 - 8 Juli 2025\n• Hari Pertama Masuk Sekolah & MPLS: 14 Juli 2025",
                'registration_flow' => "1. Calon peserta didik / orang tua menyiapkan berkas persyaratan administrasi.\n2. Mengunjungi Posko Pelayanan SPMB di Kampus SMPN 2 Lemahabang atau melalui portal resmi SPMB Kabupaten Cirebon.\n3. Mengisi formulir pendaftaran dan menyerahkan berkas verifikasi data ke panitia SPMB sekolah.\n4. Menerima bukti tanda pendaftaran dari panitia.\n5. Memantau hasil seleksi melalui website resmi sekolah atau papan pengumuman sekolah.",
                'contact_person' => 'Humas SPMB: Rudi Indrawan, S.Pd. (0812-3456-7890) / Nasir Sidik, A.Md.Kom (0898-7654-3210)',
                'external_registration_url' => 'https://cirebonkab.siap-ppdb.com',
                'is_active' => true,
            ]
        );

        // 11. Galeri Kegiatan
        $galleries = [
            [
                'title' => 'Upacara Peringatan Hari Kemerdekaan RI ke-79',
                'type' => 'foto',
                'media_file_or_url' => 'assets/img/carousel-1.jpg',
                'event_date' => '2024-08-17',
                'description' => 'Pengibaran bendera merah putih oleh tim Paskibra SMPN 2 Lemahabang.',
            ],
            [
                'title' => 'Kegiatan Pembiasaan Sholat Dhuha dan Literasi Al-Qur\'an',
                'type' => 'foto',
                'media_file_or_url' => 'assets/img/carousel-2.jpg',
                'event_date' => '2024-09-06',
                'description' => 'Membentuk karakter religius siswa melalui pembiasaan ibadah rutin setiap Jumat pagi.',
            ],
            [
                'title' => 'Latihan Gabungan Pramuka Penggalang se-Kecamatan',
                'type' => 'foto',
                'media_file_or_url' => 'assets/img/service-1.jpg',
                'event_date' => '2024-10-12',
                'description' => 'Simulasi pioneering dan penjelajahan alam oleh pangkalan SMPN 2 Lemahabang.',
            ],
        ];

        foreach ($galleries as $g) {
            Gallery::updateOrCreate(['title' => $g['title']], $g);
        }
    }
}
