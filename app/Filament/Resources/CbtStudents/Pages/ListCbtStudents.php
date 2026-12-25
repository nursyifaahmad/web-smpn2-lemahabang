<?php

namespace App\Filament\Resources\CbtStudents\Pages;

use App\Filament\Resources\CbtStudents\CbtStudentResource;
use App\Services\CbtRosterSyncService;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Throwable;

class ListCbtStudents extends ListRecords
{
    protected static string $resource = CbtStudentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('sync_from_idp')
                ->label('Sinkron dari Administrasi Guru')
                ->icon('heroicon-o-arrow-path')
                ->color('primary')
                ->action(function (): void {
                    $user = auth()->user();
                    if (! $user) {
                        return;
                    }

                    try {
                        $result = app(CbtRosterSyncService::class)->syncForTeacher($user);

                        $body = sprintf(
                            'Berhasil menyinkronkan %d rombel, %d siswa aktif, dan %d mata pelajaran%s.',
                            $result['classrooms_synced'],
                            $result['students_synced'],
                            $result['subjects_synced'],
                            $result['academic_year'] !== '' ? ' (' . $result['academic_year'] . ')' : ''
                        );

                        if ($result['skipped_without_nisn'] > 0) {
                            $body .= sprintf(
                                ' Catatan: %d siswa dilewati karena NIS/NISN belum diisi di Web Administrasi Guru.',
                                $result['skipped_without_nisn']
                            );
                        }

                        Notification::make()
                            ->title('Sinkronisasi Data Siswa Berhasil')
                            ->body($body)
                            ->success()
                            ->send();
                    } catch (Throwable $e) {
                        Notification::make()
                            ->title('Sinkronisasi Gagal')
                            ->body($e->getMessage())
                            ->danger()
                            ->send();
                    }
                }),
        ];
    }
}
