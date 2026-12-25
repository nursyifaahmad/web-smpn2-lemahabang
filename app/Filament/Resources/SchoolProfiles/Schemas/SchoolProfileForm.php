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
                    ->description('Pengaturan foto gedung/kegiatan sekolah pada halaman depan.')
                    ->schema([
                        FileUpload::make('hero_image')
                            ->label('Foto Utama Gedung / Sampul Sekolah')
                            ->image()
                            ->disk('public')
                            ->directory('profiles')
                            ->imageEditor()
                            ->columnSpanFull()
                            ->helperText('Format JPG/PNG, rekomendasi resolusi minimal 800x600 px. Jika belum diunggah, foto bawaan akan digunakan.'),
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
