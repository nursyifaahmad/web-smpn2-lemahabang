<?php

namespace App\Filament\Resources\CbtExams\Schemas;

use App\Models\CbtStudent;
use App\Models\CbtTeacherClassroom;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class CbtExamForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Nama / Judul Ujian')
                    ->placeholder('Contoh: Penilaian Harian Bab 1 - Informatika Kelas VII-A')
                    ->required()
                    ->columnSpanFull(),

                Select::make('subject_id')
                    ->label('Mata Pelajaran')
                    ->relationship('subject', 'name', function (Builder $query): void {
                        $user = auth()->user();
                        if (! $user || ! $user->isGuru()) {
                            return;
                        }

                        $idpSubjectIds = CbtTeacherClassroom::query()
                            ->where('user_id', $user->id)
                            ->whereNotNull('idp_subject_id')
                            ->pluck('idp_subject_id')
                            ->unique()
                            ->values()
                            ->all();

                        if ($idpSubjectIds !== [] && (clone $query)->whereIn('idp_subject_id', $idpSubjectIds)->exists()) {
                            $query->whereIn('idp_subject_id', $idpSubjectIds);
                        }
                    })
                    ->helperText('Otomatis disinkronkan dari mata pelajaran yang Anda ajar di Web Administrasi Guru.')
                    ->required(),

                Select::make('question_bank_id')
                    ->label('Paket Bank Soal')
                    ->relationship('questionBank', 'title', function (Builder $query): void {
                        if (auth()->user()?->isGuru()) {
                            $query->where('user_id', auth()->id());
                        }
                    })
                    ->required(),

                Select::make('exam_type')
                    ->label('Tipe Evaluasi')
                    ->options([
                        'Kuis' => 'Penilaian Harian / Kuis Formatif',
                        'UTS' => 'UTS / STS (Sumatif Tengah Semester)',
                        'UAS' => 'UAS / SAS (Sumatif Akhir Semester)',
                        'TryOut' => 'Try Out / Simulasi Ujian',
                    ])
                    ->default('Kuis')
                    ->required(),

                Select::make('grade')
                    ->label('Tingkat Kelas Peserta')
                    ->options([
                        'Semua Kelas' => 'Semua Tingkat',
                        'VII' => 'Kelas VII (Tujuh)',
                        'VIII' => 'Kelas VIII (Delapan)',
                        'IX' => 'Kelas IX (Sembilan)',
                    ])
                    ->default('Semua Kelas')
                    ->required(),

                TextInput::make('duration_minutes')
                    ->label('Durasi Pengerjaan (Menit)')
                    ->numeric()
                    ->default(60)
                    ->suffix('Menit')
                    ->required(),

                TextInput::make('max_violations')
                    ->label('Batas Maksimal Pelanggaran Layar')
                    ->helperText('Ujian otomatis terkunci jika siswa melanggar melebihi batas ini')
                    ->numeric()
                    ->default(3)
                    ->suffix('Kali')
                    ->required(),

                DateTimePicker::make('start_time')
                    ->label('Waktu Mulai Buka Akses')
                    ->required(),

                DateTimePicker::make('end_time')
                    ->label('Waktu Selesai Tutup Akses')
                    ->required(),

                Toggle::make('randomize_questions')
                    ->label('Acak Urutan Soal')
                    ->helperText('Setiap siswa menerima urutan nomor soal yang berbeda')
                    ->default(true),

                Toggle::make('randomize_options')
                    ->label('Acak Urutan Pilihan (A, B, C, D)')
                    ->helperText('Urutan opsi jawaban teracak otomatis di HP masing-masing siswa')
                    ->default(true),

                Toggle::make('is_active')
                    ->label('Status Aktif')
                    ->default(true),

                // Sesi Ujian, Filter Rombel, Token, & PIN Pengawas
                Repeater::make('sessions')
                    ->label('Sesi Ujian, Target Rombel & Token Pengawas')
                    ->relationship('sessions')
                    ->schema([
                        TextInput::make('session_name')
                            ->label('Nama Sesi / Ruang')
                            ->default('Sesi Utama')
                            ->required(),
                        Select::make('classroom')
                            ->label('Khusus Rombel / Kelas (Opsional)')
                            ->options(fn (?string $state): array => self::getTeacherClassroomOptions($state))
                            ->searchable()
                            ->nullable()
                            ->placeholder('Semua Kelas pada Tingkat Ini')
                            ->helperText('Pilih 1 kelas agar ujian harian ini hanya tampil & bisa dimasuki siswa kelas tersebut.'),
                        TextInput::make('token')
                            ->label('Token Ujian (5-6 Huruf)')
                            ->default(fn () => strtoupper(substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZ23456789'), 0, 5)))
                            ->required(),
                        TextInput::make('supervisor_pin')
                            ->label('PIN Buka Kunci Pengawas')
                            ->default('1234')
                            ->helperText('PIN yang digunakan guru pengawas untuk membuka ujian siswa yang ter-lock')
                            ->required(),
                        Toggle::make('is_active')
                            ->label('Sesi Aktif')
                            ->default(true),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }

    /**
     * @return array<string, string>
     */
    private static function getTeacherClassroomOptions(?string $currentValue = null): array
    {
        $options = [];
        $user = auth()->user();

        if ($user && $user->isGuru()) {
            $rows = CbtTeacherClassroom::query()
                ->where('user_id', $user->id)
                ->orderBy('grade')
                ->orderBy('classroom')
                ->get(['classroom', 'subject_name']);

            foreach ($rows as $row) {
                $cls = trim((string) $row->classroom);
                if ($cls === '') {
                    continue;
                }
                $label = $row->subject_name ? "{$cls} ({$row->subject_name})" : $cls;
                $options[$cls] = $label;
            }
        }

        if ($options === []) {
            $options = CbtStudent::query()
                ->where('is_active', true)
                ->orderBy('grade')
                ->orderBy('classroom')
                ->pluck('classroom', 'classroom')
                ->unique()
                ->all();
        }

        if ($currentValue !== null && trim($currentValue) !== '' && ! array_key_exists($currentValue, $options)) {
            $options[$currentValue] = $currentValue;
        }

        return $options;
    }
}
