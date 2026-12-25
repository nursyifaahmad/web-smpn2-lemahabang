<?php

namespace App\Filament\Resources\CbtStudentAttempts\Tables;

use App\Models\CbtExam;
use App\Models\CbtStudent;
use App\Models\CbtStudentAttempt;
use App\Services\CbtScoreExportService;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class CbtStudentAttemptsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->poll('5s') // Auto-refresh setiap 5 detik untuk Live Monitoring Pengawas
            ->defaultSort('updated_at', 'desc')
            ->columns([
                TextColumn::make('student.name')
                    ->label('Nama Peserta')
                    ->description(fn (CbtStudentAttempt $record) => 'NISN: ' . ($record->student->nisn ?? '-') . ' | Kelas: ' . ($record->student->classroom ?? '-') . ' (' . ($record->student->exam_room ?? '-') . ')')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('exam.title')
                    ->label('Paket Ujian')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'not_started' => 'Belum Mulai',
                        'in_progress' => 'Mengerjakan',
                        'locked' => 'TERKUNCI',
                        'submitted' => 'Selesai',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'not_started' => 'gray',
                        'in_progress' => 'info',
                        'locked' => 'danger',
                        'submitted' => 'success',
                        default => 'gray',
                    }),

                TextColumn::make('violation_count')
                    ->label('Pelanggaran Layar')
                    ->badge()
                    ->color(fn (int $state): string => match (true) {
                        $state === 0 => 'success',
                        $state < 3 => 'warning',
                        default => 'danger',
                    })
                    ->formatStateUsing(fn (int $state) => "{$state}x"),

                TextColumn::make('score')
                    ->label('Nilai Akhir')
                    ->sortable()
                    ->weight('black')
                    ->color('primary')
                    ->formatStateUsing(fn ($state, CbtStudentAttempt $record) => $record->status === 'submitted' ? number_format((float) $state, 1) : '-'),

                TextColumn::make('started_at')
                    ->label('Mulai')
                    ->time('H:i:s')
                    ->sortable(),

                TextColumn::make('submitted_at')
                    ->label('Selesai')
                    ->time('H:i:s')
                    ->sortable(),

                TextColumn::make('ip_address')
                    ->label('IP / Perangkat')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('exam_id')
                    ->label('Pilih Ujian')
                    ->relationship('exam', 'title', function (Builder $query): void {
                        if (auth()->user()?->isGuru()) {
                            $query->whereHas('questionBank', fn ($q) => $q->where('user_id', auth()->id()));
                        }
                    }),

                SelectFilter::make('classroom')
                    ->label('Kelas / Rombel')
                    ->options(function (): array {
                        $user = auth()->user();

                        return $user ? CbtScoreExportService::classroomOptionsForTeacher($user) : [];
                    })
                    ->query(function (Builder $query, array $data): Builder {
                        $selected = trim((string) ($data['value'] ?? ''));
                        if ($selected === '') {
                            return $query;
                        }

                        $targetKey = CbtStudent::normalizeClassroomKey($selected);
                        $matchingStudentIds = CbtStudent::query()
                            ->select(['id', 'classroom'])
                            ->get()
                            ->filter(fn (CbtStudent $s): bool => CbtStudent::normalizeClassroomKey($s->classroom) === $targetKey)
                            ->pluck('id')
                            ->all();

                        return $query->whereIn('student_id', $matchingStudentIds);
                    }),

                SelectFilter::make('status')
                    ->label('Filter Status')
                    ->options([
                        'in_progress' => 'Sedang Mengerjakan',
                        'locked' => 'Terkunci (Melanggar)',
                        'submitted' => 'Selesai',
                    ]),
            ])
            ->recordActions([
                // Tombol Cepat Buka Kunci Siswa oleh Guru Pengawas
                Action::make('unlock')
                    ->label('Buka Kunci')
                    ->icon('heroicon-o-lock-open')
                    ->color('warning')
                    ->visible(fn (CbtStudentAttempt $record): bool => $record->is_locked || $record->status === 'locked')
                    ->requiresConfirmation()
                    ->modalHeading('Buka Kunci Lembar Ujian Siswa')
                    ->modalDescription('Apakah Anda yakin ingin membuka kunci pengerjaan untuk siswa ini? Hitungan pelanggaran akan diturunkan agar siswa bisa melanjutkan ujian.')
                    ->action(function (CbtStudentAttempt $record) {
                        $record->update([
                            'is_locked' => false,
                            'status' => 'in_progress',
                            'lock_reason' => null,
                            'violation_count' => max(0, ($record->exam->max_violations ?? 3) - 1),
                        ]);

                        Notification::make()
                            ->title('Ujian Siswa Berhasil Dibuka Kembali')
                            ->success()
                            ->send();
                    }),

                // Reset Ujian jika siswa mengalami kendala perangkat fatal
                Action::make('reset')
                    ->label('Reset Sesi')
                    ->icon('heroicon-o-arrow-path')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Reset Pengerjaan Siswa')
                    ->modalDescription('Perhatian: Tindakan ini akan menghapus semua jawaban yang telah dipilih siswa dan memulai ulang waktu ujian dari awal.')
                    ->action(function (CbtStudentAttempt $record) {
                        $record->answers()->delete();
                        $record->violations()->delete();
                        $record->update([
                            'started_at' => now(),
                            'submitted_at' => null,
                            'status' => 'in_progress',
                            'is_locked' => false,
                            'violation_count' => 0,
                            'score' => 0,
                        ]);

                        Notification::make()
                            ->title('Pengerjaan Siswa Berhasil Direset')
                            ->success()
                            ->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
