<?php

namespace App\Filament\Resources\SchoolProfiles\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class SchoolProfileForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identitas Utama Sekolah')
                    ->columns(2)
                    ->schema([
                        TextInput::make('school_name')
                            ->label('Nama Resmi Sekolah')
                            ->required(),
                        TextInput::make('npsn')
                            ->label('NPSN')
                            ->required(),
                        TextInput::make('accreditation')
                            ->label('Akreditasi')
                            ->default('A')
                            ->required(),
                        TextInput::make('welcome_title')
                            ->label('Judul Selamat Datang')
                            ->columnSpanFull(),
                        Textarea::make('welcome_message')
                            ->label('Teks Sambutan / Tentang Kami')
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),

                Section::make('Foto Utama Beranda (Hero Banner)')
                    ->description('Pengaturan foto gedung/kegiatan sekolah pada halaman depan dan background banner header sub-halaman.')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        FileUpload::make('hero_image')
                            ->label('Foto Utama Gedung / Sampul Sekolah')
                            ->image()
                            ->disk('public')
                            ->directory('profiles')
                            ->imageEditor()
                            ->helperText('Format JPG/PNG, rekomendasi resolusi minimal 800x600 px. Jika belum diunggah, foto bawaan akan digunakan.'),
                        FileUpload::make('page_banner_image')
                            ->label('Foto Background Header Halaman (Banner)')
                            ->image()
                            ->disk('public')
                            ->directory('profiles')
                            ->imageEditor()
                            ->imageEditorAspectRatios([
                                '16:5',
                                '16:9',
                                '3:1',
                                null,
                            ])
                            ->helperText('Background banner header pada semua sub-halaman (Berita, Profil, Fasilitas, Galeri, SPMB, dll.). Gunakan editor potong gambar (crop) rasio lebar agar proporsional. Jika kosong, otomatis memakai gambar bawaan.'),
                    ]),

                Section::make('Kartu Statistik Beranda (3 Kartu Highlight)')
                    ->description('Atur judul dan subjudul untuk ketiga kartu statistik yang tampil di bawah teks utama Beranda.')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextInput::make('stat_1_title')
                            ->label('Kartu 1 — Judul (Akreditasi)')
                            ->maxLength(100)
                            ->placeholder('Contoh: Akreditasi A')
                            ->helperText('Kosongkan agar otomatis mengikuti nilai Akreditasi di atas (mis. "Akreditasi A"), atau ketik judul bebas.'),
                        TextInput::make('stat_1_subtitle')
                            ->label('Kartu 1 — Subjudul')
                            ->maxLength(120)
                            ->default('BAN-S/M Unggul')
                            ->placeholder('Contoh: BAN-S/M Unggul'),

                        TextInput::make('stat_2_title')
                            ->label('Kartu 2 — Judul (Guru & Staf)')
                            ->maxLength(100)
                            ->placeholder('Kosongkan untuk hitung otomatis, atau mis. {total} Pendidik & Staf')
                            ->helperText('Kosongkan agar jumlah otomatis dihitung dari data Guru & Staf. Bisa menyisipkan {total} untuk angka otomatis atau tulis teks bebas.'),
                        TextInput::make('stat_2_subtitle')
                            ->label('Kartu 2 — Subjudul')
                            ->maxLength(120)
                            ->default('Pendidik & Staf Ahli')
                            ->placeholder('Contoh: Pendidik & Staf Ahli'),

                        TextInput::make('stat_3_title')
                            ->label('Kartu 3 — Judul (Highlight Ketiga)')
                            ->maxLength(100)
                            ->default('Adiwiyata')
                            ->placeholder('Contoh: Adiwiyata'),
                        TextInput::make('stat_3_subtitle')
                            ->label('Kartu 3 — Subjudul')
                            ->maxLength(120)
                            ->default('Sekolah Asri & Hijau')
                            ->placeholder('Contoh: Sekolah Asri & Hijau'),
                    ]),

                Section::make('Tombol Administrasi Guru (Menu Atas)')
                    ->description('Pengaturan link eksternal untuk tombol "Administrasi Guru" pada bilah navigasi atas website.')
                    ->schema([
                        TextInput::make('teacher_admin_url')
                            ->label('URL / Tautan Administrasi Guru')
                            ->url()
                            ->maxLength(500)
                            ->placeholder('https://drive.google.com/... atau https://guru.kemdikbud.go.id')
                            ->helperText('Masukkan tautan lengkap (diawali https://), seperti folder Google Drive perangkat ajar, e-Rapor, Ruang GTK, atau sistem administrasi guru lainnya.'),
                    ]),

                Section::make('Profil Kepala Sekolah')
                    ->columns(2)
                    ->schema([
                        TextInput::make('headmaster_name')
                            ->label('Nama Kepala Sekolah')
                            ->required(),
                        FileUpload::make('headmaster_photo')
                            ->label('Foto Kepala Sekolah')
                            ->image()
                            ->disk('public')
                            ->directory('profiles'),
                        Textarea::make('headmaster_bio')
                            ->label('Biografi Singkat Kepala Sekolah')
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),

                Section::make('Visi & Misi Sekolah')
                    ->schema([
                        Textarea::make('vision')
                            ->label('Visi Sekolah')
                            ->rows(3)
                            ->required(),
                        RichEditor::make('mission')
                            ->label('Misi Sekolah')
                            ->required(),
                    ]),

                Section::make('Kontak & Lokasi')
                    ->columns(2)
                    ->schema([
                        TextInput::make('phone')
                            ->label('Nomor Telepon'),
                        TextInput::make('email')
                            ->label('Email Resmi'),
                        Textarea::make('address')
                            ->label('Alamat Lengkap')
                            ->columnSpanFull(),
                        Textarea::make('maps_embed')
                            ->label('Embed URL Google Maps')
                            ->columnSpanFull(),
                        TextInput::make('facebook_url')
                            ->label('URL Facebook'),
                        TextInput::make('instagram_url')
                            ->label('URL Instagram'),
                        TextInput::make('youtube_url')
                            ->label('URL YouTube'),
                    ]),
            ]);
    }
}
