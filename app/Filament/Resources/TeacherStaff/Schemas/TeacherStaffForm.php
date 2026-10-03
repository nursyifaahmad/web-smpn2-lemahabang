<?php

namespace App\Filament\Resources\TeacherStaff\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TeacherStaffForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Lengkap & Gelar')
                    ->placeholder('Contoh: Hj. Supriyatin, M.Pd.I.')
                    ->required(),
                TextInput::make('nip_nuptk')
                    ->label('NIP / NUPTK')
                    ->placeholder('Nomor Induk Pegawai jika ada'),
                Select::make('type')
                    ->label('Kategori')
                    ->options([
                        'guru' => 'Tenaga Pendidik (Dewan Guru)',
                        'staf_tu' => 'Tenaga Kependidikan (Staf TU)',
                    ])
                    ->default('guru')
                    ->required(),
                TextInput::make('role_title')
                    ->label('Jabatan')
                    ->placeholder('Contoh: Guru Matematika, Kepala TU, Staf Sarpras')
                    ->required(),
                TextInput::make('subject')
                    ->label('Mata Pelajaran yang Diampu')
                    ->placeholder('Contoh: Matematika, IPA, Bahasa Indonesia'),
                FileUpload::make('photo')
                    ->label('Foto Profil / Avatar')
                    ->image()
                    ->disk('public')
                    ->directory('teachers')
                    ->avatar(),
                TextInput::make('whatsapp')
                    ->label('Nomor WhatsApp')
                    ->placeholder('Contoh: 081234567890'),
                TextInput::make('instagram')
                    ->label('Akun Instagram')
                    ->placeholder('Contoh: @username'),
                TextInput::make('facebook')
                    ->label('Akun Facebook'),
                TextInput::make('tiktok')
                    ->label('Akun TikTok'),
                TextInput::make('sort_order')
                    ->label('Urutan Tampilan')
                    ->numeric()
                    ->default(0),
            ]);
    }
}
