<?php

namespace App\Filament\Resources\SpmbInfos\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class SpmbInfoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('academic_year')
                    ->label('Tahun Pelajaran')
                    ->placeholder('Contoh: 2025/2026')
                    ->required(),
                TextInput::make('title')
                    ->label('Judul Pengumuman SPMB')
                    ->required()
                    ->columnSpanFull(),
                RichEditor::make('requirements')
                    ->label('Syarat & Ketentuan Pendaftaran')
                    ->columnSpanFull(),
                RichEditor::make('schedule_timeline')
                    ->label('Jadwal & Agenda Pelaksanaan')
                    ->columnSpanFull(),
                RichEditor::make('registration_flow')
                    ->label('Alur Pendaftaran Murid Baru')
                    ->columnSpanFull(),
                FileUpload::make('brochure_file')
                    ->label('Upload File Brosur SPMB (PDF / Gambar)')
                    ->disk('public')
                    ->directory('spmb')
                    ->columnSpanFull(),
                TextInput::make('contact_person')
                    ->label('Kontak Narahubung Panitia')
                    ->placeholder('Contoh: Bpk. Rudi (081234567890)')
                    ->columnSpanFull(),
                TextInput::make('external_registration_url')
                    ->label('Link Portal Pendaftaran Eksternal (Opsional)')
                    ->placeholder('Contoh: https://cirebonkab.siap-ppdb.com')
                    ->url()
                    ->columnSpanFull(),
                Toggle::make('is_active')
                    ->label('Aktifkan SPMB di Website')
                    ->default(true)
                    ->required(),
            ]);
    }
}
