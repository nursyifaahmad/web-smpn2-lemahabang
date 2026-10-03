<?php

namespace App\Filament\Resources\Achievements\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AchievementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Nama Kejuaraan / Prestasi')
                    ->placeholder('Contoh: Juara 1 Lomba Catur Putra')
                    ->required(),
                TextInput::make('winner_name')
                    ->label('Nama Pemenang / Tim')
                    ->placeholder('Contoh: Fajar Pratama (Kelas VIII B)')
                    ->required(),
                Select::make('level')
                    ->label('Tingkat Kejuaraan')
                    ->options([
                        'Kecamatan' => 'Tingkat Kecamatan',
                        'Kabupaten' => 'Tingkat Kabupaten',
                        'Provinsi' => 'Tingkat Provinsi',
                        'Nasional' => 'Tingkat Nasional',
                        'Internasional' => 'Tingkat Internasional',
                    ])
                    ->default('Kabupaten')
                    ->required(),
                TextInput::make('year')
                    ->label('Tahun Perolehan')
                    ->placeholder('Contoh: 2024')
                    ->maxLength(4)
                    ->required(),
                FileUpload::make('photo')
                    ->label('Foto Dokumentasi / Piagam')
                    ->image()
                    ->disk('public')
                    ->directory('achievements')
                    ->columnSpanFull(),
                Textarea::make('description')
                    ->label('Deskripsi Singkat')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }
}
