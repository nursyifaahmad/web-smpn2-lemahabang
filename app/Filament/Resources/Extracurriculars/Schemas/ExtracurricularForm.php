<?php

namespace App\Filament\Resources\Extracurriculars\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ExtracurricularForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Ekstrakurikuler')
                    ->placeholder('Contoh: Pramuka, Paskibra, PMR, Futsal')
                    ->required(),
                FileUpload::make('logo')
                    ->label('Logo Ekstrakurikuler')
                    ->image()
                    ->disk('public')
                    ->directory('ekskul'),
                Textarea::make('description')
                    ->label('Deskripsi Kegiatan Ekskul')
                    ->rows(4)
                    ->required()
                    ->columnSpanFull(),
                FileUpload::make('photo')
                    ->label('Foto Dokumentasi Kegiatan')
                    ->image()
                    ->disk('public')
                    ->directory('ekskul')
                    ->columnSpanFull(),
            ]);
    }
}
