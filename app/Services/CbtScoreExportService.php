<?php

namespace App\Services;

use App\Models\CbtExam;
use App\Models\CbtStudent;
use App\Models\CbtStudentAttempt;
use App\Models\CbtTeacherClassroom;
use App\Models\SchoolProfile;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Barryvdh\DomPDF\PDF as DomPdfDocument;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Border;
use OpenSpout\Common\Entity\Style\BorderPart;
use OpenSpout\Common\Entity\Style\CellAlignment;
use OpenSpout\Common\Entity\Style\CellVerticalAlignment;
use OpenSpout\Common\Entity\Style\Color;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Writer\XLSX\Options;
use OpenSpout\Writer\XLSX\Writer;

class CbtScoreExportService
{
    public const STATUS_LABELS = [
        'all' => 'Semua Status',
        'submitted' => 'Hanya yang Selesai',
        'active' => 'Sedang Mengerjakan / Terkunci',
        'not_started' => 'Belum Mulai',
    ];

    public const SORT_LABELS = [
        'name_asc' => 'Nama Siswa (A–Z)',
        'score_desc' => 'Nilai Tertinggi',
        'score_asc' => 'Nilai Terendah',
        'submitted_desc' => 'Waktu Selesai Terbaru',
    ];

    /**
     * Daftar pilihan kelas/rombel yang dapat difilter oleh guru pada tabel & modal export.
     *
     * @return array<string, string>
     */
    public static function classroomOptionsForTeacher(User $teacher): array
    {
        $classrooms = CbtTeacherClassroom::query()
            ->where('user_id', $teacher->id)
            ->orderBy('classroom')
            ->pluck('classroom')
            ->filter(fn ($v) => trim((string) $v) !== '')
            ->values();

        // Gabungkan pula kelas dari peserta yang sudah tercatat mengerjakan ujian guru ini
        $attemptClassrooms = CbtStudent::query()
            ->whereHas('attempts.exam.questionBank', fn ($q) => $q->where('user_id', $teacher->id))
            ->whereNotNull('classroom')
            ->distinct()
            ->orderBy('classroom')
            ->pluck('classroom')
            ->filter(fn ($v) => trim((string) $v) !== '')
            ->values();

        $merged = $classrooms
            ->merge($attemptClassrooms)
            ->map(fn ($v) => trim((string) $v))
            ->unique(fn ($v) => CbtStudent::normalizeClassroomKey($v) ?: $v)
            ->sort(SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        $options = [];
        foreach ($merged as $classroom) {
            $options[$classroom] = $classroom;
        }

        return $options;
    }

    /**
     * Bangun dataset tervalidasi & terisolasi milik guru untuk export Excel maupun PDF.
     *
     * @param array{
     *     exam_id?: int|string|null,
     *     classroom?: string|null,
     *     status?: string|null,
     *     include_unstarted?: bool|int|string|null,
     *     sort?: string|null
     * } $filters
     * @return array<string, mixed>
     *
     * @throws AuthorizationException
     */
    public function buildDataset(User $teacher, array $filters = []): array
    {
        $examId = isset($filters['exam_id']) && $filters['exam_id'] !== '' ? (int) $filters['exam_id'] : null;
        $classroom = trim((string) ($filters['classroom'] ?? ''));
        $classroomKey = $classroom !== '' ? CbtStudent::normalizeClassroomKey($classroom) : '';
        $statusFilter = in_array(($filters['status'] ?? 'all'), array_keys(self::STATUS_LABELS), true)
            ? (string) $filters['status']
            : 'all';
        $includeUnstarted = filter_var($filters['include_unstarted'] ?? false, FILTER_VALIDATE_BOOLEAN);
        $sort = in_array(($filters['sort'] ?? 'name_asc'), array_keys(self::SORT_LABELS), true)
            ? (string) $filters['sort']
            : 'name_asc';

        $selectedExam = null;
        if ($examId !== null) {
            $selectedExam = CbtExam::query()
                ->with(['subject', 'questionBank', 'sessions'])
                ->whereKey($examId)
                ->whereHas('questionBank', fn ($q) => $q->where('user_id', $teacher->id))
                ->first();

            if (! $selectedExam) {
                throw new AuthorizationException('Paket ujian tidak ditemukan atau bukan milik Anda.');
            }
        }

        $attemptQuery = CbtStudentAttempt::query()
            ->with(['student', 'exam.subject', 'exam.questionBank'])
            ->whereHas('exam.questionBank', fn ($q) => $q->where('user_id', $teacher->id));

        if ($selectedExam !== null) {
            $attemptQuery->where('exam_id', $selectedExam->id);
        }

        $attempts = $attemptQuery->get();

        // Filter rombel berdasarkan normalisasi key agar "VII-A" & "7A" tetap cocok
        if ($classroomKey !== '') {
            $attempts = $attempts->filter(function (CbtStudentAttempt $attempt) use ($classroomKey): bool {
                $studentClassroom = $attempt->student?->classroom;

                return CbtStudent::normalizeClassroomKey($studentClassroom) === $classroomKey;
            })->values();
        }

        $rows = collect();
        $attemptedStudentIds = [];

        foreach ($attempts as $attempt) {
            $student = $attempt->student;
            if (! $student) {
                continue;
            }

            $attemptedStudentIds[$student->id] = true;
            $statusCode = (string) $attempt->status;

            $rows->push([
                'student_id' => $student->id,
                'nisn' => trim((string) ($student->nisn ?: ($student->raw_nis_nisn ?: '-'))),
                'student_name' => trim((string) $student->name),
                'classroom' => trim((string) ($student->classroom ?: '-')),
                'exam_title' => trim((string) ($attempt->exam?->title ?: '-')),
                'subject_name' => trim((string) ($attempt->exam?->subject?->name ?: '-')),
                'status_code' => $statusCode,
                'status_label' => self::mapStatusLabel($statusCode),
                'violation_count' => (int) ($attempt->violation_count ?? 0),
                'started_at' => $attempt->started_at,
                'submitted_at' => $attempt->submitted_at,
                'score' => $statusCode === 'submitted' ? round((float) $attempt->score, 2) : null,
            ]);
        }

        // Opsi menyertakan siswa aktif yang belum mengerjakan (khusus bila 1 paket ujian dipilih)
        if ($includeUnstarted && $selectedExam !== null) {
            $targetStudents = $this->resolveTargetStudentsForExam($teacher, $selectedExam, $classroomKey);

            foreach ($targetStudents as $student) {
                if (isset($attemptedStudentIds[$student->id])) {
                    continue;
                }

                $rows->push([
                    'student_id' => $student->id,
                    'nisn' => trim((string) ($student->nisn ?: ($student->raw_nis_nisn ?: '-'))),
                    'student_name' => trim((string) $student->name),
                    'classroom' => trim((string) ($student->classroom ?: '-')),
                    'exam_title' => trim((string) $selectedExam->title),
                    'subject_name' => trim((string) ($selectedExam->subject?->name ?: '-')),
                    'status_code' => 'not_started',
                    'status_label' => self::mapStatusLabel('not_started'),
                    'violation_count' => 0,
                    'started_at' => null,
                    'submitted_at' => null,
                    'score' => null,
                ]);
            }
        }

        // Terapkan filter status
        $rows = match ($statusFilter) {
            'submitted' => $rows->filter(fn (array $r): bool => $r['status_code'] === 'submitted')->values(),
            'active' => $rows->filter(fn (array $r): bool => in_array($r['status_code'], ['in_progress', 'locked'], true))->values(),
            'not_started' => $rows->filter(fn (array $r): bool => $r['status_code'] === 'not_started')->values(),
            default => $rows->values(),
        };

        // Urutkan sesuai pilihan guru
        $rows = $this->sortRows($rows, $sort);

        // Berikan nomor urut 1..N
        $numberedRows = $rows->values()->map(function (array $row, int $idx): array {
            $row['no'] = $idx + 1;

            return $row;
        })->all();

        // Hitung statistik ringkasan
        $submittedScores = collect($numberedRows)
            ->filter(fn (array $r): bool => $r['status_code'] === 'submitted' && $r['score'] !== null)
            ->pluck('score')
            ->map(fn ($s): float => (float) $s)
            ->values();

        $submittedCount = $submittedScores->count();
        $inProgressCount = collect($numberedRows)->where('status_code', 'in_progress')->count();
        $lockedCount = collect($numberedRows)->where('status_code', 'locked')->count();
        $notStartedCount = collect($numberedRows)->where('status_code', 'not_started')->count();

        $stats = [
            'total_rows' => count($numberedRows),
            'submitted_count' => $submittedCount,
            'in_progress_count' => $inProgressCount,
            'locked_count' => $lockedCount,
            'not_started_count' => $notStartedCount,
            'unfinished_count' => $inProgressCount + $lockedCount + $notStartedCount,
            'average_score' => $submittedCount > 0 ? round((float) $submittedScores->avg(), 2) : null,
            'highest_score' => $submittedCount > 0 ? round((float) $submittedScores->max(), 2) : null,
            'lowest_score' => $submittedCount > 0 ? round((float) $submittedScores->min(), 2) : null,
        ];

        $subjectLabel = $selectedExam?->subject?->name
            ?: (collect($numberedRows)->pluck('subject_name')->filter(fn ($v) => $v !== '' && $v !== '-')->unique()->implode(', ') ?: ($teacher->subject ?: '-'));

        $exportedAt = Carbon::now(config('app.timezone') ?: 'Asia/Jakarta');

        return [
            'teacher' => $teacher,
            'exam' => $selectedExam,
            'show_exam_column' => $selectedExam === null,
            'filters' => [
                'exam_id' => $examId,
                'exam_label' => $selectedExam?->title ?? 'Semua Paket Ujian',
                'subject_label' => $subjectLabel,
                'classroom_label' => $classroom !== '' ? $classroom : 'Semua Kelas',
                'status_code' => $statusFilter,
                'status_label' => self::STATUS_LABELS[$statusFilter],
                'include_unstarted' => $includeUnstarted,
                'sort_code' => $sort,
                'sort_label' => self::SORT_LABELS[$sort],
            ],
            'rows' => $numberedRows,
            'stats' => $stats,
            'exported_at' => $exportedAt,
            'exported_at_label' => $this->formatIndonesianDateTime($exportedAt),
            'titimangsa' => 'Lemahabang, ' . $this->formatIndonesianDate($exportedAt),
        ];
    }

    /**
     * Hasilkan file Excel (.xlsx) asli menggunakan OpenSpout dan kembalikan path file sementara.
     */
    public function generateExcelFile(array $dataset): string
    {
        $school = SchoolProfile::query()->first();
        $schoolName = strtoupper(trim((string) ($school?->school_name ?: 'SMP NEGERI 2 LEMAHABANG')));
        $showExamCol = (bool) $dataset['show_exam_column'];
        $lastColIndex = $showExamCol ? 9 : 8; // 0-indexed: A..J (9) atau A..I (8)

        $options = new Options();
        $options->DEFAULT_ROW_STYLE = (new Style())
            ->setFontName('Calibri')
            ->setFontSize(10)
            ->setCellVerticalAlignment(CellVerticalAlignment::CENTER);

        // Lebar kolom (1-indexed di OpenSpout AbstractOptions)
        $options->setColumnWidth(6.0, 1);   // No
        $options->setColumnWidth(18.0, 2);  // NIS / NISN
        $options->setColumnWidth(34.0, 3);  // Nama Peserta Didik
        $options->setColumnWidth(13.0, 4);  // Kelas
        if ($showExamCol) {
            $options->setColumnWidth(26.0, 5); // Paket Ujian
            $options->setColumnWidth(16.0, 6); // Status
            $options->setColumnWidth(14.0, 7); // Pelanggaran
            $options->setColumnWidth(19.0, 8); // Waktu Mulai
            $options->setColumnWidth(19.0, 9); // Waktu Selesai
            $options->setColumnWidth(14.0, 10); // Nilai Akhir
        } else {
            $options->setColumnWidth(16.0, 5); // Status
            $options->setColumnWidth(14.0, 6); // Pelanggaran
            $options->setColumnWidth(19.0, 7); // Waktu Mulai
            $options->setColumnWidth(19.0, 8); // Waktu Selesai
            $options->setColumnWidth(14.0, 9); // Nilai Akhir
        }

        // Merge baris judul & subjudul (kolom 0-indexed, baris 1-indexed)
        $options->mergeCells(0, 1, $lastColIndex, 1);
        $options->mergeCells(0, 2, $lastColIndex, 2);

        $tempPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'cbt_nilai_' . Str::uuid()->toString() . '.xlsx';

        $writer = new Writer($options);
        $writer->setCreator($schoolName);
        $writer->openToFile($tempPath);
        $writer->getCurrentSheet()->setName('Nilai CBT');

        $thinBorder = new Border(
            new BorderPart(Border::TOP, 'CBD5E1', Border::WIDTH_THIN, Border::STYLE_SOLID),
            new BorderPart(Border::BOTTOM, 'CBD5E1', Border::WIDTH_THIN, Border::STYLE_SOLID),
            new BorderPart(Border::LEFT, 'CBD5E1', Border::WIDTH_THIN, Border::STYLE_SOLID),
            new BorderPart(Border::RIGHT, 'CBD5E1', Border::WIDTH_THIN, Border::STYLE_SOLID),
        );

        $headerBorder = new Border(
            new BorderPart(Border::TOP, '0F766E', Border::WIDTH_THIN, Border::STYLE_SOLID),
            new BorderPart(Border::BOTTOM, '0F766E', Border::WIDTH_THIN, Border::STYLE_SOLID),
            new BorderPart(Border::LEFT, '0F766E', Border::WIDTH_THIN, Border::STYLE_SOLID),
            new BorderPart(Border::RIGHT, '0F766E', Border::WIDTH_THIN, Border::STYLE_SOLID),
        );

        $titleStyle = (new Style())
            ->setFontBold()
            ->setFontSize(13)
            ->setFontColor('0F172A')
            ->setCellAlignment(CellAlignment::CENTER)
            ->setCellVerticalAlignment(CellVerticalAlignment::CENTER);

        $subtitleStyle = (new Style())
            ->setFontItalic()
            ->setFontSize(10)
            ->setFontColor('475569')
            ->setCellAlignment(CellAlignment::CENTER)
            ->setCellVerticalAlignment(CellVerticalAlignment::CENTER);

        $metaLabelStyle = (new Style())
            ->setFontBold()
            ->setFontSize(10)
            ->setFontColor('1E293B');

        $metaValueStyle = (new Style())
            ->setFontSize(10)
            ->setFontColor('334155');

        $tableHeaderStyle = (new Style())
            ->setFontBold()
            ->setFontSize(10)
            ->setFontColor(Color::WHITE)
            ->setBackgroundColor('0F766E')
            ->setCellAlignment(CellAlignment::CENTER)
            ->setCellVerticalAlignment(CellVerticalAlignment::CENTER)
            ->setShouldWrapText()
            ->setBorder($headerBorder);

        // Baris 1–2: Judul & Subjudul
        $writer->addRow(
            Row::fromValues(['REKAPITULASI NILAI UJIAN CBT — ' . $schoolName], $titleStyle)->setHeight(24)
        );
        $writer->addRow(
            Row::fromValues([
                $this->sanitizeSpreadsheetText(
                    $dataset['filters']['exam_label'] . ' • Kelas: ' . $dataset['filters']['classroom_label'] . ' • Mata Pelajaran: ' . $dataset['filters']['subject_label']
                ),
            ], $subtitleStyle)->setHeight(18)
        );
        // Baris 3: Spacer
        $writer->addRow(Row::fromValues([]));

        // Baris 4–6: Metadata
        $metaRows = [
            ['Paket Ujian', ': ' . $dataset['filters']['exam_label'], '', 'Kelas / Rombel', ': ' . $dataset['filters']['classroom_label']],
            ['Mata Pelajaran', ': ' . $dataset['filters']['subject_label'], '', 'Filter Status', ': ' . $dataset['filters']['status_label']],
            ['Guru Pengampu', ': ' . $dataset['teacher']->name . ($dataset['teacher']->nip ? ' (NIP. ' . $dataset['teacher']->nip . ')' : ''), '', 'Tanggal Ekspor', ': ' . $dataset['exported_at_label']],
        ];
        foreach ($metaRows as $metaRow) {
            $writer->addRow(Row::fromValuesWithStyles(
                array_map(fn ($v) => $this->sanitizeSpreadsheetText((string) $v), $metaRow),
                null,
                [
                    0 => $metaLabelStyle,
                    1 => $metaValueStyle,
                    3 => $metaLabelStyle,
                    4 => $metaValueStyle,
                ]
            )->setHeight(18));
        }

        // Baris 7: Spacer
        $writer->addRow(Row::fromValues([]));

        // Baris 8: Header Tabel
        $headers = $showExamCol
            ? ['No', 'NIS / NISN', 'Nama Peserta Didik', 'Kelas', 'Paket Ujian', 'Status', 'Pelanggaran', 'Waktu Mulai', 'Waktu Selesai', 'Nilai Akhir']
            : ['No', 'NIS / NISN', 'Nama Peserta Didik', 'Kelas', 'Status', 'Pelanggaran', 'Waktu Mulai', 'Waktu Selesai', 'Nilai Akhir'];
        $writer->addRow(Row::fromValues($headers, $tableHeaderStyle)->setHeight(24));

        // Style data rows (zebra striping)
        $makeDataStyle = function (bool $isAlt, string $align = CellAlignment::LEFT, ?string $fontColor = null, bool $bold = false, ?string $format = null) use ($thinBorder): Style {
            $style = (new Style())
                ->setFontSize(10)
                ->setFontColor($fontColor ?? '0F172A')
                ->setCellAlignment($align)
                ->setCellVerticalAlignment(CellVerticalAlignment::CENTER)
                ->setBorder($thinBorder);

            if ($isAlt) {
                $style->setBackgroundColor('F8FAFC');
            }
            if ($bold) {
                $style->setFontBold();
            }
            if ($format !== null) {
                $style->setFormat($format);
            }

            return $style;
        };

        $dataRowCount = count($dataset['rows']);
        if ($dataRowCount === 0) {
            $emptyCells = array_fill(0, $lastColIndex + 1, '');
            $emptyCells[0] = 'Belum ada data pengerjaan siswa sesuai filter yang dipilih.';
            $writer->addRow(Row::fromValues($emptyCells, $makeDataStyle(false, CellAlignment::LEFT, '64748B')));
        } else {
            foreach ($dataset['rows'] as $index => $row) {
                $isAlt = ($index % 2) === 1;
                $statusColor = match ($row['status_code']) {
                    'submitted' => '065F46',
                    'locked' => '991B1B',
                    'in_progress' => '075985',
                    default => '64748B',
                };

                $startedLabel = $row['started_at'] instanceof Carbon
                    ? $row['started_at']->timezone(config('app.timezone') ?: 'Asia/Jakarta')->format('d/m/Y H:i')
                    : '-';
                $submittedLabel = $row['submitted_at'] instanceof Carbon
                    ? $row['submitted_at']->timezone(config('app.timezone') ?: 'Asia/Jakarta')->format('d/m/Y H:i')
                    : '-';

                $scoreValue = $row['score'] !== null ? (float) $row['score'] : '-';
                $scoreStyle = $row['score'] !== null
                    ? $makeDataStyle($isAlt, CellAlignment::CENTER, '0F766E', true, '0.0')
                    : $makeDataStyle($isAlt, CellAlignment::CENTER, '64748B', false);

                if ($showExamCol) {
                    $values = [
                        $row['no'],
                        $this->sanitizeSpreadsheetText($row['nisn']),
                        $this->sanitizeSpreadsheetText($row['student_name']),
                        $this->sanitizeSpreadsheetText($row['classroom']),
                        $this->sanitizeSpreadsheetText($row['exam_title']),
                        $row['status_label'],
                        $row['violation_count'] . 'x',
                        $startedLabel,
                        $submittedLabel,
                        $scoreValue,
                    ];
                    $colStyles = [
                        0 => $makeDataStyle($isAlt, CellAlignment::CENTER),
                        1 => $makeDataStyle($isAlt, CellAlignment::CENTER),
                        2 => $makeDataStyle($isAlt, CellAlignment::LEFT),
                        3 => $makeDataStyle($isAlt, CellAlignment::CENTER),
                        4 => $makeDataStyle($isAlt, CellAlignment::LEFT),
                        5 => $makeDataStyle($isAlt, CellAlignment::CENTER, $statusColor, true),
                        6 => $makeDataStyle($isAlt, CellAlignment::CENTER),
                        7 => $makeDataStyle($isAlt, CellAlignment::CENTER),
                        8 => $makeDataStyle($isAlt, CellAlignment::CENTER),
                        9 => $scoreStyle,
                    ];
                } else {
                    $values = [
                        $row['no'],
                        $this->sanitizeSpreadsheetText($row['nisn']),
                        $this->sanitizeSpreadsheetText($row['student_name']),
                        $this->sanitizeSpreadsheetText($row['classroom']),
                        $row['status_label'],
                        $row['violation_count'] . 'x',
                        $startedLabel,
                        $submittedLabel,
                        $scoreValue,
                    ];
                    $colStyles = [
                        0 => $makeDataStyle($isAlt, CellAlignment::CENTER),
                        1 => $makeDataStyle($isAlt, CellAlignment::CENTER),
                        2 => $makeDataStyle($isAlt, CellAlignment::LEFT),
                        3 => $makeDataStyle($isAlt, CellAlignment::CENTER),
                        4 => $makeDataStyle($isAlt, CellAlignment::CENTER, $statusColor, true),
                        5 => $makeDataStyle($isAlt, CellAlignment::CENTER),
                        6 => $makeDataStyle($isAlt, CellAlignment::CENTER),
                        7 => $makeDataStyle($isAlt, CellAlignment::CENTER),
                        8 => $scoreStyle,
                    ];
                }

                $writer->addRow(Row::fromValuesWithStyles($values, null, $colStyles)->setHeight(20));
            }
        }

        // Ringkasan Statistik di bagian bawah
        $writer->addRow(Row::fromValues([]));

        $summaryHeaderStyle = (new Style())
            ->setFontBold()
            ->setFontSize(10)
            ->setFontColor('0F172A')
            ->setBackgroundColor('E2E8F0')
            ->setBorder($thinBorder);

        $summaryLabelStyle = (new Style())
            ->setFontBold()
            ->setFontSize(10)
            ->setFontColor('334155')
            ->setBackgroundColor('F8FAFC')
            ->setBorder($thinBorder);

        $summaryValueStyle = (new Style())
            ->setFontBold()
            ->setFontSize(10)
            ->setFontColor('0F766E')
            ->setBackgroundColor('FFFFFF')
            ->setCellAlignment(CellAlignment::CENTER)
            ->setBorder($thinBorder);

        $summaryNumericStyle = (new Style())
            ->setFontBold()
            ->setFontSize(10)
            ->setFontColor('0F766E')
            ->setBackgroundColor('FFFFFF')
            ->setCellAlignment(CellAlignment::CENTER)
            ->setFormat('0.0')
            ->setBorder($thinBorder);

        $stats = $dataset['stats'];
        $writer->addRow(Row::fromValuesWithStyles(
            ['', 'RINGKASAN STATISTIK NILAI', ''],
            null,
            [1 => $summaryHeaderStyle, 2 => $summaryHeaderStyle]
        )->setHeight(20));

        $summaryItems = [
            ['Total Peserta dalam Daftar', $stats['total_rows'], false],
            ['Peserta Selesai', $stats['submitted_count'], false],
            ['Belum Selesai / Belum Mulai', $stats['unfinished_count'], false],
            ['Rata-Rata Nilai (Selesai)', $stats['average_score'] ?? '-', $stats['average_score'] !== null],
            ['Nilai Tertinggi', $stats['highest_score'] ?? '-', $stats['highest_score'] !== null],
            ['Nilai Terendah', $stats['lowest_score'] ?? '-', $stats['lowest_score'] !== null],
        ];

        foreach ($summaryItems as [$label, $val, $isFloat]) {
            $writer->addRow(Row::fromValuesWithStyles(
                ['', $label, $val],
                null,
                [
                    1 => $summaryLabelStyle,
                    2 => $isFloat ? $summaryNumericStyle : $summaryValueStyle,
                ]
            )->setHeight(19));
        }

        $writer->close();

        return $tempPath;
    }

    /**
     * Hasilkan dokumen PDF A4 berkop resmi sekolah menggunakan DomPDF.
     */
    public function generatePdf(array $dataset): DomPdfDocument
    {
        $school = SchoolProfile::query()->first();

        $leftLogoUri = $this->fileToDataUri(public_path('assets/img/logo-pemda.png'));
        $rightLogoUri = $this->fileToDataUri(public_path('assets/img/logo-xpendala.png'));

        return Pdf::loadView('exports.cbt-scores-pdf', [
            'dataset' => $dataset,
            'school' => $school,
            'leftLogoUri' => $leftLogoUri,
            'rightLogoUri' => $rightLogoUri,
        ])
            ->setPaper('a4', 'portrait')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('defaultFont', 'DejaVu Sans');
    }

    /**
     * Susun nama berkas unduhan yang bersih, deskriptif, dan aman untuk header HTTP.
     */
    public function buildFilename(array $dataset, string $extension): string
    {
        $examPart = $dataset['exam']
            ? Str::slug($dataset['exam']->title, '_')
            : 'Semua_Ujian';
        $examPart = Str::limit($examPart !== '' ? $examPart : 'Ujian', 40, '');

        $classroomRaw = $dataset['filters']['classroom_label'] ?? 'Semua Kelas';
        $classroomPart = $classroomRaw !== 'Semua Kelas'
            ? '_' . Str::slug($classroomRaw, '_')
            : '';

        $datePart = ($dataset['exported_at'] instanceof Carbon ? $dataset['exported_at'] : now())->format('Y-m-d');
        $cleanExt = ltrim(strtolower($extension), '.');

        return "Nilai_CBT_{$examPart}{$classroomPart}_{$datePart}.{$cleanExt}";
    }

    /**
     * Cegah Excel Formula Injection untuk nilai teks bebas.
     */
    public function sanitizeSpreadsheetText(string $value): string
    {
        if ($value === '') {
            return '';
        }

        if (preg_match('/^[=+\-@\t\r]/', $value) === 1) {
            return "'" . $value;
        }

        return $value;
    }

    public static function mapStatusLabel(string $status): string
    {
        return match ($status) {
            'submitted' => 'Selesai',
            'in_progress' => 'Mengerjakan',
            'locked' => 'Terkunci',
            'not_started' => 'Belum Mulai',
            default => ucfirst(str_replace('_', ' ', $status)),
        };
    }

    /**
     * Tentukan daftar siswa aktif target yang berhak mengikuti ujian untuk opsi "Sertakan Belum Mulai".
     *
     * @return Collection<int, CbtStudent>
     */
    private function resolveTargetStudentsForExam(User $teacher, CbtExam $exam, string $classroomKey): Collection
    {
        $studentsQuery = CbtStudent::query()->where('is_active', true);

        // Jika filter kelas dipilih, batasi strictly ke kelas tersebut
        if ($classroomKey !== '') {
            return $studentsQuery
                ->orderBy('name')
                ->get()
                ->filter(fn (CbtStudent $s): bool => CbtStudent::normalizeClassroomKey($s->classroom) === $classroomKey)
                ->values();
        }

        // Cek apakah sesi ujian menargetkan rombel tertentu
        $sessionClassroomKeys = $exam->sessions
            ->pluck('classroom')
            ->filter(fn ($v) => trim((string) $v) !== '')
            ->map(fn ($v) => CbtStudent::normalizeClassroomKey((string) $v))
            ->filter()
            ->unique()
            ->values();

        if ($sessionClassroomKeys->isNotEmpty()) {
            return $studentsQuery
                ->orderBy('classroom')
                ->orderBy('name')
                ->get()
                ->filter(fn (CbtStudent $s): bool => $sessionClassroomKeys->contains(CbtStudent::normalizeClassroomKey($s->classroom)))
                ->values();
        }

        // Fallback: ambil kelas yang diajar guru pada tingkat kelas ujian tersebut (dari sinkronisasi JurnalGuru)
        $teacherClassroomQuery = CbtTeacherClassroom::query()->where('user_id', $teacher->id);
        if (! empty($exam->grade)) {
            $teacherClassroomQuery->where('grade', $exam->grade);
        }

        $teacherClassKeys = $teacherClassroomQuery
            ->pluck('classroom')
            ->map(fn ($v) => CbtStudent::normalizeClassroomKey((string) $v))
            ->filter()
            ->unique()
            ->values();

        if ($teacherClassKeys->isNotEmpty()) {
            return $studentsQuery
                ->orderBy('classroom')
                ->orderBy('name')
                ->get()
                ->filter(fn (CbtStudent $s): bool => $teacherClassKeys->contains(CbtStudent::normalizeClassroomKey($s->classroom)))
                ->values();
        }

        // Fallback terakhir: berdasarkan grade ujian bila guru belum punya roster rombel
        if (! empty($exam->grade)) {
            $studentsQuery->where('grade', $exam->grade);
        }

        return $studentsQuery->orderBy('classroom')->orderBy('name')->get();
    }

    /**
     * @param Collection<int, array<string, mixed>> $rows
     * @return Collection<int, array<string, mixed>>
     */
    private function sortRows(Collection $rows, string $sort): Collection
    {
        return match ($sort) {
            'score_desc' => $rows->sort(function (array $a, array $b): int {
                $sa = $a['score'] ?? -1.0;
                $sb = $b['score'] ?? -1.0;
                if ($sa !== $sb) {
                    return $sb <=> $sa;
                }

                return strcasecmp($a['student_name'], $b['student_name']);
            })->values(),
            'score_asc' => $rows->sort(function (array $a, array $b): int {
                $sa = $a['score'] ?? 999999.0;
                $sb = $b['score'] ?? 999999.0;
                if ($sa !== $sb) {
                    return $sa <=> $sb;
                }

                return strcasecmp($a['student_name'], $b['student_name']);
            })->values(),
            'submitted_desc' => $rows->sort(function (array $a, array $b): int {
                $ta = $a['submitted_at'] instanceof Carbon ? $a['submitted_at']->getTimestamp() : 0;
                $tb = $b['submitted_at'] instanceof Carbon ? $b['submitted_at']->getTimestamp() : 0;
                if ($ta !== $tb) {
                    return $tb <=> $ta;
                }

                return strcasecmp($a['student_name'], $b['student_name']);
            })->values(),
            default => $rows->sort(function (array $a, array $b): int {
                $cmpClass = strnatcasecmp($a['classroom'], $b['classroom']);
                if ($cmpClass !== 0) {
                    return $cmpClass;
                }

                return strcasecmp($a['student_name'], $b['student_name']);
            })->values(),
        };
    }

    private function fileToDataUri(string $absolutePath): ?string
    {
        if (! is_file($absolutePath) || ! is_readable($absolutePath)) {
            return null;
        }

        $bytes = @file_get_contents($absolutePath);
        if ($bytes === false || $bytes === '') {
            return null;
        }

        $ext = strtolower(pathinfo($absolutePath, PATHINFO_EXTENSION));
        $mime = match ($ext) {
            'jpg', 'jpeg' => 'image/jpeg',
            'webp' => 'image/webp',
            default => 'image/png',
        };

        return 'data:' . $mime . ';base64,' . base64_encode($bytes);
    }

    private function formatIndonesianDate(Carbon $date): string
    {
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        return $date->day . ' ' . ($months[$date->month] ?? $date->format('F')) . ' ' . $date->year;
    }

    private function formatIndonesianDateTime(Carbon $date): string
    {
        return $this->formatIndonesianDate($date) . ', ' . $date->format('H:i') . ' WIB';
    }
}
