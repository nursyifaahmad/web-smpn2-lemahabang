<?php

namespace App\Filament\Resources\Headmasters\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class HeadmasterForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identitas & Biodata Resmi Kepala Sekolah')
                    ->description('Data identitas resmi untuk ditampilkan dalam tabel biodata profil.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Lengkap & Gelar')
                            ->placeholder('Contoh: Teti Kusmiyati, S.Pd., M.M.')
                            ->required()
                            ->columnSpan(1),

                        TextInput::make('nip')
                            ->label('NIP / NUPTK')
                            ->placeholder('Contoh: 197011041998022001')
                            ->columnSpan(1),

                        TextInput::make('birth_place_date')
                            ->label('Tempat, Tanggal Lahir')
                            ->placeholder('Contoh: Cirebon, 4 November 1970')
                            ->columnSpan(1),

                        TextInput::make('religion')
                            ->label('Agama')
                            ->placeholder('Contoh: Islam')
                            ->default('Islam')
                            ->columnSpan(1),

                        TextInput::make('rank_group')
                            ->label('Pangkat / Golongan / Jabatan')
                            ->placeholder('Contoh: Pembina Tk. I, IV/b / Kepala Sekolah')
                            ->columnSpan(1),

                        TextInput::make('address')
                            ->label('Alamat Domisili')
                            ->placeholder('Contoh: Karangsembung, Kab. Cirebon')
                            ->columnSpan(1),

                        Textarea::make('education')
                            ->label('Riwayat Pendidikan')
                            ->placeholder("- SD (1983)\n- SMP (1986)\n- SMA (1989)\n- S1 Pendidikan\n- S2 Manajemen Pendidikan")
                            ->helperText('Tuliskan satu jenjang per baris dengan tanda minus (-) di depan agar tampil sebagai list ke bawah.')
                            ->rows(4)
                            ->columnSpanFull(),

                        TextInput::make('order_number')
                            ->label('Urutan Kepemimpinan (Ke-)')
                            ->numeric()
                            ->default(1)
                            ->helperText('Contoh: 1 untuk perintis, 7 untuk kepemimpinan ke-7, dst.')
                            ->required()
                            ->columnSpan(1),

                        Toggle::make('is_current')
                            ->label('Sedang Menjabat Saat Ini')
                            ->helperText('Aktifkan jika kepala sekolah ini merupakan pejabat aktif saat ini.')
                            ->default(false)
                            ->columnSpan(1),

                        FileUpload::make('photo')
                            ->label('Foto Resmi / Arsip')
                            ->image()
                            ->disk('public')
                            ->directory('headmasters')
                            ->columnSpanFull(),
                    ]),

                Section::make('Quotes & Pesan Inspiratif Kepala Sekolah')
                    ->description('Kalimat mutiara, kutipan visi kepemimpinan, atau pesan moral kepala sekolah yang ditampilkan khusus pada kartu kutipan.')
                    ->schema([
                        Textarea::make('quote')
                            ->label('Quotes / Kata Mutiara / Pesan Kepemimpinan')
                            ->rows(3)
                            ->placeholder('Contoh: Pendidikan adalah lentera yang menuntun generasi muda meraih masa depan gemilang melalui budaya GIAT...'),
                    ]),

                Section::make('Masa Bhakti & Jabatan')
                    ->columns(3)
                    ->schema([
                        TextInput::make('period_start')
                            ->label('Tahun Mulai')
                            ->placeholder('Contoh: 1990')
                            ->required(),

                        TextInput::make('period_end')
                            ->label('Tahun Selesai')
                            ->placeholder('Contoh: 1996 (kosongkan jika masih menjabat)'),

                        TextInput::make('period_label')
                            ->label('Label Periode')
                            ->placeholder('Contoh: 1990 – 1996 atau 2024 – Sekarang')
                            ->required(),
                    ]),

                Section::make('Capaian & Rekam Jejak (Legacy)')
                    ->schema([
                        Textarea::make('achievements')
                            ->label('Fokus Program, Capaian Penting & Legacy')
                            ->rows(2)
                            ->placeholder('Contoh: Transformasi Digital Sekolah, Penguatan Karakter GIAT & Peningkatan Mutu Lulusan.'),

                        Textarea::make('bio')
                            ->label('Catatan Biografi / Riwayat Pengabdian Tambahan (Opsional)')
                            ->rows(3)
                            ->placeholder('Catatan riwayat karir atau narasi pengabdian beliau.'),
                    ]),
            ]);
    }
}
