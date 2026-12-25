<?php

namespace App\Filament\Resources\CbtQuestionBanks\Tables;

use App\Models\CbtQuestionBank;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class CbtQuestionBanksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->with(['subject', 'questions.options']))
            ->defaultSort('updated_at', 'desc')
            ->columns([
                TextColumn::make('title')
                    ->label('Judul Bank Soal')
                    ->description(fn (CbtQuestionBank $record) => $record->subject->name ?? '-')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('grade')
                    ->label('Tingkat')
                    ->badge(),

                TextColumn::make('question_mode')
                    ->label('Jenis Soal')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        CbtQuestionBank::MODE_URAIAN => 'info',
                        CbtQuestionBank::MODE_KOMBINASI => 'warning',
                        default => 'success',
                    })
                    ->formatStateUsing(fn (?string $state, CbtQuestionBank $record): string => $record->question_mode_label),

                TextColumn::make('filled_questions_count')
                    ->label('Kelengkapan Soal')
                    ->badge()
                    ->getStateUsing(function (CbtQuestionBank $record): string {
                        $total = $record->questions->count();
                        $filled = $record->filled_questions_count;

                        return "{$filled} / {$total} Lengkap";
                    })
                    ->color(function (CbtQuestionBank $record): string {
                        $total = $record->questions->count();
                        $filled = $record->filled_questions_count;

                        if ($total === 0) {
                            return 'gray';
                        }

                        return $filled >= $total ? 'success' : 'warning';
                    }),

                TextColumn::make('total_weight')
                    ->label('Total Bobot')
                    ->getStateUsing(fn (CbtQuestionBank $record): string => rtrim(rtrim(number_format($record->total_weight, 2, '.', ''), '0'), '.') . ' Poin')
                    ->color('primary')
                    ->weight('bold'),

                TextColumn::make('updated_at')
                    ->label('Terakhir Diubah')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make()
                    ->label('Kelola Soal'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
