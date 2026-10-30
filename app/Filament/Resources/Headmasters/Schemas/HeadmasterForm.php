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
                Section::make('Identitas Kepala Sekolah')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Lengkap & Gelar')
                            ->placeholder('Contoh: Drs. H. Suwandi, M.Pd.')
                            ->required()
                            ->columnSpan(1),

                        TextInput::make('nip')
                            ->label('NIP (Nomor Induk Pegawai)')
                            ->placeholder('Contoh: 197011041998022001')
                            ->columnSpan(1),

                        TextInput::make('order_number')
                            ->label('Urutan Kepemimpinan (Ke-)')
                            ->numeric()
                            ->default(1)
                            ->helperText('Contoh: 1 untuk kepala sekolah pertama/perintis, 2 untuk kedua, dst.')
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

                Section::make('Dedikasi & Riwayat Singkat')
                    ->schema([
                        Textarea::make('bio')
                            ->label('Biografi Singkat / Visi Kepemimpinan')
                            ->rows(3)
                            ->placeholder('Pesan, visi, atau latar belakang kepemimpinan beliau.'),

                        Textarea::make('achievements')
                            ->label('Capaian Penting / Peninggalan Jasa (Legacy)')
                            ->rows(2)
                            ->placeholder('Contoh: Pembangunan laboratorium IPA, meraih status Akreditasi A, dsb.'),
                    ]),
            ]);
    }
}
