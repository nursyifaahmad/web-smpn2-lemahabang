<?php

namespace App\Filament\Resources\Facilities\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class FacilityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Fasilitas')
                    ->placeholder('Contoh: Laboratorium Komputer, Lapangan Serbaguna')
                    ->required(),
                Textarea::make('description')
                    ->label('Deskripsi Fasilitas')
                    ->rows(4)
                    ->required()
                    ->columnSpanFull(),
                FileUpload::make('photo')
                    ->label('Foto Fasilitas')
                    ->image()
                    ->disk('public')
                    ->directory('facilities')
                    ->columnSpanFull(),
                TextInput::make('sort_order')
                    ->label('Urutan')
                    ->numeric()
                    ->default(0),
            ]);
    }
}
