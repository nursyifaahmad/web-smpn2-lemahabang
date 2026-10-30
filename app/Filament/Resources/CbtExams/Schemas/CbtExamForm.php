<?php

namespace App\Filament\Resources\CbtExams\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CbtExamForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Nama / Judul Ujian')
                    ->placeholder('Contoh: Penilaian Tengah Semester (UTS) Ganjil - IPA Kelas VII')
                    ->required()
                    ->columnSpanFull(),

                Select::make('subject_id')
                    ->label('Mata Pelajaran')
                    ->relationship('subject', 'name')
                    ->required(),

                Select::make('question_bank_id')
                    ->label('Paket Bank Soal')
                    ->relationship('questionBank', 'title', function ($query) {
                        if (auth()->user()?->isGuru()) {
                            $query->where('user_id', auth()->id());
                        }
                    })
                    ->required(),


                Select::make('exam_type')
                    ->label('Tipe Evaluasi')
                    ->options([
                        'UTS' => 'UTS (Ujian Tengah Semester)',
                        'UAS' => 'UAS (Ujian Akhir Semester)',
                        'Kuis' => 'Kuis Harian / Penilaian Formatif',
                        'TryOut' => 'Try Out / Simulasi Ujian',
                    ])
                    ->default('UTS')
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
                    ->default(90)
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

                // Sesi Ujian, Token, & PIN Pengawas
                Repeater::make('sessions')
                    ->label('Sesi Ujian & Token Pengawas')
                    ->relationship('sessions')
                    ->schema([
                        TextInput::make('session_name')
                            ->label('Nama Sesi / Ruang')
                            ->default('Sesi Utama')
                            ->required(),
                        TextInput::make('classroom')
                            ->label('Khusus Kelas (Opsional)')
                            ->placeholder('Contoh: 7A, 7B atau kosongkan jika semua'),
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
}
