<?php

namespace App\Filament\Resources\Galleries\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class GalleryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Judul Dokumentasi Kegiatan')
                    ->required()
                    ->columnSpanFull(),
                Select::make('type')
                    ->label('Tipe Media')
                    ->options([
                        'foto' => 'Foto Kegiatan',
                        'video' => 'Video YouTube',
                    ])
                    ->default('foto')
                    ->reactive()
                    ->required(),
                FileUpload::make('media_file_or_url')
                    ->label('Upload File Foto')
                    ->image()
                    ->disk('public')
                    ->directory('galleries')
                    ->visible(fn ($get) => $get('type') === 'foto')
                    ->required(fn ($get) => $get('type') === 'foto')
                    ->columnSpanFull(),
                TextInput::make('media_file_or_url')
                    ->label('URL Video YouTube (Embed/Link)')
                    ->placeholder('Contoh: https://www.youtube.com/watch?v=...')
                    ->visible(fn ($get) => $get('type') === 'video')
                    ->required(fn ($get) => $get('type') === 'video')
                    ->columnSpanFull(),
                DatePicker::make('event_date')
                    ->label('Tanggal Kegiatan'),
                Textarea::make('description')
                    ->label('Keterangan Singkat')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }
}
