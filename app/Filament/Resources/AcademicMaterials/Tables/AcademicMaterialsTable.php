<?php

namespace App\Filament\Resources\AcademicMaterials\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AcademicMaterialsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Judul Materi')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->wrap(),
                TextColumn::make('subject')
                    ->label('Mata Pelajaran')
                    ->searchable()
                    ->sortable()
                    ->badge(),
                TextColumn::make('grade')
                    ->label('Kelas')
                    ->badge()
                    ->color('info'),
                TextColumn::make('user.name')
                    ->label('Guru Pengampu')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('download_count')
                    ->label('Unduhan')
                    ->numeric()
                    ->sortable(),
                IconColumn::make('is_published')
                    ->label('Terbit')
                    ->boolean(),
                TextColumn::make('created_at')
                    ->label('Tanggal Dibuat')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('grade')
                    ->label('Filter Kelas')
                    ->options([
                        'Semua Kelas' => 'Semua Tingkat',
                        'VII' => 'Kelas VII',
                        'VIII' => 'Kelas VIII',
                        'IX' => 'Kelas IX',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
