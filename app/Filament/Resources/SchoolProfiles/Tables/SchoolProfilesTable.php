<?php

namespace App\Filament\Resources\SchoolProfiles\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SchoolProfilesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('school_name')
                    ->label('Nama Sekolah')
                    ->weight('bold'),
                TextColumn::make('npsn')
                    ->label('NPSN'),
                TextColumn::make('accreditation')
                    ->label('Akreditasi')
                    ->badge()
                    ->color('success'),
                TextColumn::make('headmaster_name')
                    ->label('Kepala Sekolah'),
                TextColumn::make('phone')
                    ->label('Telepon'),
                TextColumn::make('email')
                    ->label('Email'),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
