<?php

namespace Database\Seeders;

use App\Models\Headmaster;
use App\Models\SchoolProfile;
use Illuminate\Database\Seeder;

class HeadmasterSeeder extends Seeder
{
    public function run(): void
    {
        $profile = SchoolProfile::first();
        $currentName = $profile->headmaster_name ?? 'Teti Kusmiyati, S.Pd., M.M.';
        $currentPhoto = $profile->headmaster_photo ?? null;
        $currentBio = $profile->headmaster_bio ?? 'Berkomitmen memajukan mutu pendidikan, pembinaan karakter berakhlak mulia melalui budaya GIAT (Gotong Royong, Inovatif, Aktif, Taqwa), serta mengantarkan generasi muda SMPN 2 Lemahabang berdaya saing global.';

        $data = [
            [
                'order_number' => 1,
                'name' => 'Drs. H. Suwandi, M.Pd.',
                'nip' => '195208151978031004',
                'period_start' => '1990',
                'period_end' => '1996',
                'period_label' => '1990 – 1996',
                'photo' => null,
                'is_current' => false,
                'bio' => 'Kepala sekolah perintis yang memimpin pembangunan awal gedung, peletakan fondasi kelembagaan, dan penerimaan angkatan pertama siswa SMPN 2 Lemahabang.',
                'achievements' => 'Merintis pendirian sekolah & pembangunan 6 ruang kelas awal.',
            ],
            [
                'order_number' => 2,
                'name' => 'H. Makmur, S.Pd.',
                'nip' => '195604121981021003',
                'period_start' => '1996',
                'period_end' => '2002',
                'period_label' => '1996 – 2002',
                'photo' => null,
                'is_current' => false,
                'bio' => 'Fokus pada pengembangan sarana laboratorium IPA terpadu serta penguatan kegiatan ekstrakurikuler kepramukaan dan seni budaya.',
                'achievements' => 'Pembangunan Laboratorium IPA & Perpustakaan Perdana.',
            ],
            [
                'order_number' => 3,
                'name' => 'Dra. Hj. Siti Rohmah, M.Pd.I.',
                'nip' => '196009211985032002',
                'period_start' => '2002',
                'period_end' => '2008',
                'period_label' => '2002 – 2008',
                'photo' => null,
                'is_current' => false,
                'bio' => 'Mengembangkan program bimbingan keagamaan, kedisiplinan siswa, dan perluasan ruang kelas bertingkat.',
                'achievements' => 'Peningkatan status akreditasi sekolah dan penataan lingkungan asri.',
            ],
            [
                'order_number' => 4,
                'name' => 'Drs. H. Ahmad Fauzi, M.M.',
                'nip' => '196307181989031005',
                'period_start' => '2008',
                'period_end' => '2014',
                'period_label' => '2008 – 2014',
                'photo' => null,
                'is_current' => false,
                'bio' => 'Menginisiasi modernisasi laboratorium komputer pertama dan fasilitas teknologi informasi bagi para guru dan staf.',
                'achievements' => 'Laboratorium Komputer & Lapangan Olahraga Multifungsi.',
            ],
            [
                'order_number' => 5,
                'name' => 'H. Dedi Mulyadi, S.Pd., M.Pd.',
                'nip' => '196702051992031006',
                'period_start' => '2014',
                'period_end' => '2020',
                'period_label' => '2014 – 2020',
                'photo' => null,
                'is_current' => false,
                'bio' => 'Meraih Akreditasi A unggul dan mengantarkan siswa menjuarai berbagai kompetisi sains dan olahraga tingkat kabupaten serta provinsi.',
                'achievements' => 'Meraih Predikat Sekolah Adiwiyata & Akreditasi A.',
            ],
            [
                'order_number' => 6,
                'name' => 'Drs. H. Subarkah, M.Pd.',
                'nip' => '196511121990031004',
                'period_start' => '2020',
                'period_end' => '2024',
                'period_label' => '2020 – 2024',
                'photo' => null,
                'is_current' => false,
                'bio' => 'Memimpin masa transisi pembelajaran berbasis teknologi digital, peningkatan literasi membaca siswa, dan revitalisasi ruang terbuka hijau.',
                'achievements' => 'Penguatan Digitalisasi Pembelajaran & Smart Classroom.',
            ],
            [
                'order_number' => 7,
                'name' => $currentName,
                'nip' => '197011041998022001',
                'birth_place_date' => 'Cirebon, 4 November 1970',
                'address' => 'Karangsembung, Kab. Cirebon',
                'religion' => 'Islam',
                'rank_group' => 'Kepala Sekolah',
                'education' => 'SD (1983), SMP (1986), SMA (1989), S1 Pendidikan, S2 Manajemen Pendidikan.',
                'period_start' => '2024',
                'period_end' => null,
                'period_label' => '2024 – Sekarang',
                'photo' => $currentPhoto,
                'is_current' => true,
                'quote' => 'Pendidikan adalah lentera yang menuntun generasi muda meraih masa depan gemilang. Melalui sinergi dewan guru, orang tua, dan masyarakat, mari kita kuatkan karakter GIAT (Gotong Royong, Inovatif, Aktif, Taqwa) untuk melahirkan generasi yang cerdas dan berakhlak mulia.',
                'bio' => 'Berkomitmen memajukan mutu pendidikan, pembinaan karakter berakhlak mulia melalui budaya GIAT (Gotong Royong, Inovatif, Aktif, Taqwa), serta mengantarkan generasi muda SMPN 2 Lemahabang berdaya saing global.',
                'achievements' => 'Transformasi Digital Sekolah, Penguatan Karakter GIAT & Peningkatan Mutu Lulusan.',
            ],
        ];

        foreach ($data as $item) {
            Headmaster::updateOrCreate(
                ['order_number' => $item['order_number']],
                $item
            );
        }
    }
}
