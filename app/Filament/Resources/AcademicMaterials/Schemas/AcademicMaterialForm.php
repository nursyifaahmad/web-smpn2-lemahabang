<?php

namespace App\Filament\Resources\AcademicMaterials\Schemas;

use AmidEsfahani\FilamentTinyEditor\TinyEditor;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class AcademicMaterialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->label('Guru Pengampu')
                    ->relationship('user', 'name', fn ($query) => $query->whereIn('role', ['admin', 'guru']))
                    ->default(auth()->id())
                    ->disabled(fn () => auth()->user()?->isGuru())
                    ->dehydrated()
                    ->required(),
                TextInput::make('title')
                    ->label('Judul Materi / Modul Ajar')
                    ->placeholder('Contoh: Modul Pembelajaran Informatika Bab 2 Algoritma')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('subject')
                    ->label('Mata Pelajaran')
                    ->default(fn () => auth()->user()?->subject)
                    ->placeholder('Contoh: Informatika, Matematika, IPA')
                    ->required(),
                Select::make('grade')
                    ->label('Tingkat / Kelas')
                    ->options([
                        'Semua Kelas' => 'Semua Tingkat',
                        'VII' => 'Kelas VII (Tujuh)',
                        'VIII' => 'Kelas VIII (Delapan)',
                        'IX' => 'Kelas IX (Sembilan)',
                    ])
                    ->default('Semua Kelas')
                    ->required(),
                TinyEditor::make('description')
                    ->label('Isi Materi Pembelajaran (Editor Lengkap Mirip MS Word)')
                    ->profile('full')
                    ->fileAttachmentsDisk('public')
                    ->fileAttachmentsDirectory('materials/editor-images')
                    ->fileAttachmentsVisibility('public')
                    ->minHeight(400)
                    ->columnSpanFull()
                    ->required(),
                FileUpload::make('pdf_file')
                    ->label('Upload Berkas PDF Modul Ajar (Opsional)')
                    ->acceptedFileTypes(['application/pdf'])
                    ->disk('public')
                    ->directory('materials')
                    ->maxSize(30720) // 30MB
                    ->downloadable()
                    ->openable()
                    ->helperText('Unggah berkas PDF jika ingin siswa dapat membaca dan mengunduh buku/modul ajar secara utuh.')
                    ->columnSpanFull(),
                Toggle::make('is_published')
                    ->label('Publikasikan ke Website Sekarang')
                    ->default(true)
                    ->required(),
            ]);
    }
}
