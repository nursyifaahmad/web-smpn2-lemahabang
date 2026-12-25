<?php

namespace App\Filament\Resources\CbtStudentAttempts\Pages;

use App\Filament\Resources\CbtStudentAttempts\CbtStudentAttemptResource;
use App\Models\CbtExam;
use App\Services\CbtScoreExportService;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Utilities\Get;

class ListCbtStudentAttempts extends ListRecords
{
    protected static string $resource = CbtStudentAttemptResource::class;

    protected function getHeaderActions(): array
    {
        return [
            $this->makeExportAction(
                name: 'exportExcel',
                label: 'Export Excel',
                icon: 'heroicon-o-table-cells',
                color: 'success',
                modalHeading: 'Export Rekap Nilai CBT ke Excel (.xlsx)',
                modalDescription: 'Unduh daftar nilai ujian dalam format Microsoft Excel (.xlsx) lengkap dengan statistik rata-rata, tertinggi, dan terendah.',
                submitLabel: 'Unduh Excel (.xlsx)',
                routeName: 'guru.cbt-export.excel',
            ),
            $this->makeExportAction(
                name: 'exportPdf',
                label: 'Export PDF',
                icon: 'heroicon-o-document-arrow-down',
                color: 'danger',
                modalHeading: 'Export Rekap Nilai CBT ke PDF Resmi',
                modalDescription: 'Unduh dokumen PDF A4 berkop resmi SMP Negeri 2 Lemahabang lengkap dengan ringkasan statistik dan kolom tanda tangan Guru.',
                submitLabel: 'Unduh PDF (.pdf)',
                routeName: 'guru.cbt-export.pdf',
            ),
        ];
    }

    private function makeExportAction(
        string $name,
        string $label,
        string $icon,
        string $color,
        string $modalHeading,
        string $modalDescription,
        string $submitLabel,
        string $routeName,
    ): Action {
        return Action::make($name)
            ->label($label)
            ->icon($icon)
            ->color($color)
            ->modalHeading($modalHeading)
            ->modalDescription($modalDescription)
            ->modalSubmitActionLabel($submitLabel)
            ->modalWidth('lg')
            ->form([
                Select::make('exam_id')
                    ->label('Paket Ujian')
                    ->placeholder('Semua Paket Ujian Saya')
                    ->options(function (): array {
                        $user = auth()->user();
                        if (! $user) {
                            return [];
                        }

                        return CbtExam::query()
                            ->whereHas('questionBank', fn ($q) => $q->where('user_id', $user->id))
                            ->orderByDesc('created_at')
                            ->pluck('title', 'id')
                            ->all();
                    })
                    ->searchable()
                    ->live()
                    ->default(fn (): mixed => $this->tableFilters['exam_id']['value'] ?? null),

                Select::make('classroom')
                    ->label('Kelas / Rombel')
                    ->placeholder('Semua Kelas')
                    ->options(function (): array {
                        $user = auth()->user();

                        return $user ? CbtScoreExportService::classroomOptionsForTeacher($user) : [];
                    })
                    ->searchable()
                    ->default(fn (): mixed => $this->tableFilters['classroom']['value'] ?? null),

                Select::make('status')
                    ->label('Filter Status Pengerjaan')
                    ->options(CbtScoreExportService::STATUS_LABELS)
                    ->default(function (): string {
                        $tableStatus = $this->tableFilters['status']['value'] ?? null;

                        return match ($tableStatus) {
                            'submitted' => 'submitted',
                            'in_progress', 'locked' => 'active',
                            default => 'all',
                        };
                    })
                    ->required(),

                Toggle::make('include_unstarted')
                    ->label('Sertakan siswa kelas yang belum mengerjakan')
                    ->helperText('Aktifkan agar seluruh siswa di kelas target yang belum memulai ujian ikut tercantum dengan status "Belum Mulai" dan nilai "-".')
                    ->default(false)
                    ->visible(fn (Get $get): bool => filled($get('exam_id'))),

                Select::make('sort')
                    ->label('Urutkan Data Berdasarkan')
                    ->options(CbtScoreExportService::SORT_LABELS)
                    ->default('name_asc')
                    ->required(),
            ])
            ->action(function (array $data) use ($routeName) {
                $params = [
                    'status' => $data['status'] ?? 'all',
                    'sort' => $data['sort'] ?? 'name_asc',
                    'include_unstarted' => (! empty($data['exam_id']) && ! empty($data['include_unstarted'])) ? 1 : 0,
                ];

                if (! empty($data['exam_id'])) {
                    $params['exam_id'] = (int) $data['exam_id'];
                }

                if (! empty($data['classroom'])) {
                    $params['classroom'] = trim((string) $data['classroom']);
                }

                return redirect()->to(route($routeName, $params));
            });
    }
}
