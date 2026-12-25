<?php

namespace App\Filament\Resources\CbtStudents\Tables;

use App\Models\CbtStudent;
use App\Models\CbtTeacherClassroom;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class CbtStudentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('classroom', 'asc')
            ->columns([
                TextColumn::make('nisn')
                    ->label('NIS / NISN Login CBT')
                    ->description(fn (CbtStudent $record): ?string => (
                        $record->raw_nis_nisn && $record->raw_nis_nisn !== $record->nisn
                            ? 'Format JurnalGuru: ' . $record->raw_nis_nisn
                            : null
                    ))
                    ->searchable(['nisn', 'raw_nis_nisn'])
                    ->sortable()
                    ->copyable()
                    ->weight('bold'),

                TextColumn::make('name')
                    ->label('Nama Lengkap Siswa')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('grade')
                    ->label('Tingkat')
                    ->badge(),

                TextColumn::make('classroom')
                    ->label('Rombel / Kelas')
                    ->badge()
                    ->color('info')
                    ->sortable(),

                TextColumn::make('synced_at')
                    ->label('Sinkron Terakhir')
                    ->dateTime('d M Y H:i')
                    ->placeholder('Belum tersinkron')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('classroom')
                    ->label('Filter Kelas Saya')
                    ->options(function (): array {
                        $user = auth()->user();
                        if (! $user) {
                            return [];
                        }

                        return CbtTeacherClassroom::query()
                            ->where('user_id', $user->id)
                            ->orderBy('grade')
                            ->orderBy('classroom')
                            ->pluck('classroom', 'classroom')
                            ->unique()
                            ->all();
                    }),

                SelectFilter::make('grade')
                    ->label('Tingkat Kelas')
                    ->options([
                        'VII' => 'Kelas VII',
                        'VIII' => 'Kelas VIII',
                        'IX' => 'Kelas IX',
                    ]),
            ])
            ->emptyStateHeading('Belum Ada Data Siswa pada Kelas Anda')
            ->emptyStateDescription('Data murid disamakan otomatis dari Web Administrasi Guru (JurnalGuru). Klik tombol "Sinkron dari Administrasi Guru" di kanan atas untuk menarik daftar siswa, rombel, dan mata pelajaran yang Anda ajar.')
            ->recordActions([])
            ->toolbarActions([]);
    }
}
