<?php

namespace App\Filament\Resources\CbtQuestionBanks\Tables;

use App\Models\CbtQuestionBank;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CbtQuestionBanksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Judul Bank Soal')
                    ->description(fn (CbtQuestionBank $record) => $record->subject->name ?? '-')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('user.name')
                    ->label('Guru Pembuat')
                    ->default('Admin / Umum')
                    ->badge()
                    ->color('info')
                    ->visible(fn () => auth()->user()?->isAdmin()),

                TextColumn::make('grade')
                    ->label('Tingkat Kelas')
                    ->badge(),


                TextColumn::make('questions_count')
                    ->label('Jumlah Soal')
                    ->counts('questions')
                    ->badge()
                    ->color('primary')
                    ->formatStateUsing(fn ($state) => "{$state} Butir"),

                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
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
