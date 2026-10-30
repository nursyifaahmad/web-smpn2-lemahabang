<?php

namespace App\Filament\Resources\CbtExams\Tables;

use App\Models\CbtExam;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CbtExamsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Nama Ujian')
                    ->description(fn (CbtExam $record) => ($record->subject->name ?? '-') . ' • ' . $record->duration_minutes . ' Menit')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('exam_type')
                    ->label('Tipe')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'UTS' => 'warning',
                        'UAS' => 'danger',
                        'Kuis' => 'info',
                        default => 'gray',
                    }),

                TextColumn::make('grade')
                    ->label('Tingkat Kelas')
                    ->badge(),

                TextColumn::make('sessions_count')
                    ->label('Sesi / Token')
                    ->counts('sessions')
                    ->formatStateUsing(fn ($state, CbtExam $record) => $record->sessions->pluck('token')->implode(', ') ?: '-')
                    ->badge()
                    ->color('primary'),

                TextColumn::make('start_time')
                    ->label('Jadwal Pelaksanaan')
                    ->dateTime('d M Y H:i')
                    ->sortable(),

                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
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
