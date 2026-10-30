<?php

namespace App\Filament\Resources\Headmasters\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class HeadmastersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('order_number')
                    ->label('Urutan')
                    ->formatStateUsing(fn (int $state): string => $state === 1 ? 'Ke-1 (Perintis)' : "Ke-{$state}")
                    ->badge()
                    ->color('primary')
                    ->sortable(),

                ImageColumn::make('photo')
                    ->label('Foto')
                    ->circular()
                    ->defaultImageUrl(asset('assets/img/avatar-1.png'))
                    ->disk('public'),

                TextColumn::make('name')
                    ->label('Nama Lengkap')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('period_label')
                    ->label('Masa Bhakti')
                    ->badge()
                    ->color('gray')
                    ->searchable(),

                TextColumn::make('is_current')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Sedang Menjabat' : 'Purna Tugas')
                    ->color(fn (bool $state): string => $state ? 'success' : 'gray'),

                TextColumn::make('nip')
                    ->label('NIP')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('order_number', 'asc')
            ->recordActions([
                EditAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
