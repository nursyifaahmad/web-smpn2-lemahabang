<?php

namespace Database\Seeders;

use App\Models\CbtExam;
use App\Models\CbtExamSession;
use App\Models\CbtQuestion;
use App\Models\CbtQuestionBank;
use App\Models\CbtQuestionOption;
use App\Models\CbtStudent;
use App\Models\CbtSubject;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CbtDemoSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Mata Pelajaran
        $subject = CbtSubject::firstOrCreate(
            ['code' => 'IPA'],
            ['name' => 'Ilmu Pengetahuan Alam (IPA)']
        );

        // 2. Buat Bank Soal
        $questionBank = CbtQuestionBank::firstOrCreate(
            ['title' => 'Bank Soal UTS IPA Kelas VII - Sem 1'],
            [
                'subject_id' => $subject->id,
                'grade' => 'VII',
                'description' => 'Paket soal evaluasi tengah semester IPA kelas 7 SMPN 2 Lemahabang.',
                'total_questions' => 5,
            ]
        );

        // 3. Masukkan 5 Butir Soal Lengkap
        $soalList = [
            [
                'text' => 'Besaran pokok dalam Sistem Internasional (SI) yang digunakan untuk mengukur banyaknya zat adalah...',
                'options' => [
                    ['label' => 'A', 'text' => 'Kilogram', 'is_correct' => false],
                    ['label' => 'B', 'text' => 'Mol', 'is_correct' => true],
                    ['label' => 'C', 'text' => 'Meter', 'is_correct' => false],
                    ['label' => 'D', 'text' => 'Kandela', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Alat ukur yang paling tepat dan teliti untuk mengukur diameter dalam sebuah cincin atau pipa kecil adalah...',
                'options' => [
                    ['label' => 'A', 'text' => 'Mistar kayu', 'is_correct' => false],
                    ['label' => 'B', 'text' => 'Jangka sorong', 'is_correct' => true],
                    ['label' => 'C', 'text' => 'Meteran pita', 'is_correct' => false],
                    ['label' => 'D', 'text' => 'Mikrometer sekrup', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Perhatikan ciri-ciri zat berikut: bentuk berubah sesuai wadah, volume tetap, dan partikelnya bebas bergerak namun tetap berdekatan. Zat tersebut berwujud...',
                'options' => [
                    ['label' => 'A', 'text' => 'Padat', 'is_correct' => false],
                    ['label' => 'B', 'text' => 'Cair', 'is_correct' => true],
                    ['label' => 'C', 'text' => 'Gas', 'is_correct' => false],
                    ['label' => 'D', 'text' => 'Plasma', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Proses perubahan wujud zat dari gas langsung menjadi padat tanpa melalui fase cair disebut...',
                'options' => [
                    ['label' => 'A', 'text' => 'Mengembun', 'is_correct' => false],
                    ['label' => 'B', 'text' => 'Menyublim / Mengkristal', 'is_correct' => true],
                    ['label' => 'C', 'text' => 'Menguap', 'is_correct' => false],
                    ['label' => 'D', 'text' => 'Mencair', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Organel sel yang berfungsi sebagai tempat terjadinya respirasi seluler untuk menghasilkan energi (ATP) pada sel tumbuhan dan hewan adalah...',
                'options' => [
                    ['label' => 'A', 'text' => 'Ribosom', 'is_correct' => false],
                    ['label' => 'B', 'text' => 'Mitokondria', 'is_correct' => true],
                    ['label' => 'C', 'text' => 'Badan Golgi', 'is_correct' => false],
                    ['label' => 'D', 'text' => 'Retikulum Endoplasma', 'is_correct' => false],
                ],
            ],
        ];

        foreach ($soalList as $index => $item) {
            $question = CbtQuestion::firstOrCreate(
                [
                    'question_bank_id' => $questionBank->id,
                    'sort_order' => $index + 1,
                ],
                [
                    'question_text' => $item['text'],
                    'type' => 'pilihan_ganda',
                    'score_weight' => 20, // 5 soal x 20 = 100
                ]
            );

            foreach ($item['options'] as $opt) {
                CbtQuestionOption::firstOrCreate(
                    [
                        'question_id' => $question->id,
                        'option_label' => $opt['label'],
                    ],
                    [
                        'option_text' => $opt['text'],
                        'is_correct' => $opt['is_correct'],
                    ]
                );
            }
        }

        // 4. Buat Paket Ujian
        $exam = CbtExam::firstOrCreate(
            ['title' => 'UTS IPA Kelas VII Semester Ganjil'],
            [
                'subject_id' => $subject->id,
                'question_bank_id' => $questionBank->id,
                'exam_type' => 'UTS',
                'grade' => 'VII',
                'duration_minutes' => 60,
                'start_time' => now()->subHours(1),
                'end_time' => now()->addDays(7),
                'randomize_questions' => true,
                'randomize_options' => true,
                'max_violations' => 3,
                'is_active' => true,
            ]
        );

        // 5. Buat Sesi Ujian dengan Token
        CbtExamSession::firstOrCreate(
            [
                'exam_id' => $exam->id,
                'session_name' => 'Sesi 1 - Kelas 7A & 7B',
            ],
            [
                'classroom' => '7A',
                'exam_room' => 'Ruang 01',
                'token' => 'IPA7A',
                'supervisor_pin' => '2026',
                'is_active' => true,
            ]
        );

        // 6. Buat 3 Siswa Contoh
        $students = [
            [
                'nisn' => '0081234001',
                'name' => 'Ahmad Fauzi',
                'grade' => 'VII',
                'classroom' => '7A',
                'exam_room' => 'Ruang 01',
                'password' => Hash::make('123456'),
            ],
            [
                'nisn' => '0081234002',
                'name' => 'Siti Aisyah',
                'grade' => 'VII',
                'classroom' => '7A',
                'exam_room' => 'Ruang 01',
                'password' => Hash::make('123456'),
            ],
            [
                'nisn' => '0081234003',
                'name' => 'Budi Santoso',
                'grade' => 'VII',
                'classroom' => '7A',
                'exam_room' => 'Ruang 01',
                'password' => Hash::make('123456'),
            ],
        ];

        foreach ($students as $stu) {
            CbtStudent::firstOrCreate(
                ['nisn' => $stu['nisn']],
                $stu
            );
        }
    }
}
