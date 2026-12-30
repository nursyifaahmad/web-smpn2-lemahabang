<?php

namespace Tests\Feature;

use App\Filament\Pages\AiSettings;
use App\Filament\Resources\CbtQuestionBanks\Pages\CreateCbtQuestionBank;
use App\Filament\Resources\CbtQuestionBanks\Pages\EditCbtQuestionBank;
use App\Models\AcademicMaterial;
use App\Models\AiSetting;
use App\Models\CbtAiGenerationLog;
use App\Models\CbtQuestion;
use App\Models\CbtQuestionBank;
use App\Models\CbtQuestionOption;
use App\Models\CbtSubject;
use App\Models\User;
use App\Services\CbtAiQuestionGeneratorService;
use Filament\Facades\Filament;
use Illuminate\Http\Client\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class CbtAiQuestionGeneratorTest extends TestCase
{
    public function test_admin_only_ai_settings_page_encrypts_api_key_and_tests_connection(): void
    {
        DB::beginTransaction();
        try {
            // 1. Guest diarahkan ke login admin
            $this->get('/admin/ai-settings')->assertRedirect('/admin/login');

            // 2. Guru ditolak mengakses halaman Pengaturan AI Admin
            $guru = User::where('role', 'guru')->firstOrFail();
            $this->actingAs($guru);
            $this->get('/admin/ai-settings')->assertStatus(403);

            // 3. Admin dapat membuka halaman, menyimpan API Key terenkripsi, dan menguji koneksi
            $this->flushSession();
            $admin = User::where('role', 'admin')->firstOrFail();
            Filament::setCurrentPanel(Filament::getPanel('admin'));
            $this->actingAs($admin);

            $this->get('/admin/ai-settings')
                ->assertStatus(200)
                ->assertSee('Konfigurasi Provider');

            Http::fake([
                'generativelanguage.googleapis.com/*' => Http::response([
                    'candidates' => [
                        [
                            'content' => [
                                'parts' => [
                                    ['text' => '{"status":"ok","pesan":"Koneksi berhasil"}'],
                                ],
                            ],
                        ],
                    ],
                ], 200),
            ]);

            Livewire::test(AiSettings::class)
                ->set('isEnabled', true)
                ->set('provider', AiSetting::PROVIDER_GEMINI)
                ->set('model', 'gemini-2.5-flash')
                ->set('apiKeyInput', 'AIzaSySecretKeyForTesting9876')
                ->set('dailyQuotaPerTeacher', 12)
                ->set('maxQuestionsPerRequest', 35)
                ->call('saveSettings')
                ->assertHasNoErrors()
                ->call('testConnection')
                ->assertSet('lastTestResult.ok', true);

            // Pastikan raw DB terenkripsi (bukan plaintext) dan resolvedConfig membaca nilai terdekripsi
            $rawDbKey = DB::table('ai_settings')->value('api_key');
            $this->assertNotEmpty($rawDbKey);
            $this->assertNotEquals('AIzaSySecretKeyForTesting9876', $rawDbKey);
            $this->assertStringNotContainsString('SecretKeyForTesting', (string) $rawDbKey);

            $resolved = AiSetting::resolvedConfig();
            $this->assertTrue($resolved['ready']);
            $this->assertSame('AIzaSySecretKeyForTesting9876', $resolved['api_key']);
            $this->assertSame('database', $resolved['api_key_source']);
            $this->assertStringStartsWith('AIza', $resolved['masked_api_key']);
            $this->assertStringEndsWith('9876', $resolved['masked_api_key']);
            $this->assertSame(12, $resolved['daily_quota_per_teacher']);

            Http::assertSent(fn (Request $req): bool => $req->hasHeader('x-goog-api-key', 'AIzaSySecretKeyForTesting9876'));
        } finally {
            DB::rollBack();
        }
    }

    public function test_wizard_generates_sanitized_pg_and_essay_questions_via_gemini(): void
    {
        DB::beginTransaction();
        try {
            $guru = User::where('role', 'guru')->firstOrFail();
            $subject = CbtSubject::first() ?? CbtSubject::create(['name' => 'IPA Terpadu']);

            AiSetting::query()->delete();
            AiSetting::create([
                'is_enabled' => true,
                'provider' => AiSetting::PROVIDER_GEMINI,
                'model' => 'gemini-2.5-flash',
                'api_key' => 'AIzaSyTestGeminiKey1234',
                'daily_quota_per_teacher' => 10,
                'max_questions_per_request' => 40,
                'timeout_seconds' => 60,
            ]);

            $geminiPayload = [
                'questions' => [
                    [
                        'type' => 'pilihan_ganda',
                        'question_html' => '<p>1. Rumus kimia air adalah H<sub>2</sub>O<script>alert(1)</script> dan luas persegi s<sup>2</sup>.</p>',
                        'options' => [
                            ['label' => 'A', 'text_html' => '<p>A. Oksigen murni</p>', 'is_correct' => false],
                            ['label' => 'B', 'text_html' => '<p>B. H<sub>2</sub>O (Benar)</p><script>evil()</script>', 'is_correct' => true],
                            ['label' => 'C', 'text_html' => '<p>C. CO<sub>2</sub></p>', 'is_correct' => false],
                            ['label' => 'D', 'text_html' => '<p>D. NaCl</p>', 'is_correct' => false],
                        ],
                    ],
                    [
                        'type' => 'pilihan_ganda',
                        'question_html' => '<p>2. Organ utama fotosintesis pada tumbuhan hijau adalah?</p>',
                        'options' => [
                            ['label' => 'A', 'text_html' => '<p>Akar</p>', 'is_correct' => false],
                            ['label' => 'B', 'text_html' => '<p>Batang</p>', 'is_correct' => false],
                            ['label' => 'C', 'text_html' => '<p>Daun</p>', 'is_correct' => true],
                            ['label' => 'D', 'text_html' => '<p>Bunga</p>', 'is_correct' => false],
                        ],
                    ],
                    [
                        'type' => 'uraian',
                        'question_html' => '<p>3. Jelaskan secara singkat proses <strong>fotosintesis</strong> pada daun!</p>',
                        'options' => [],
                    ],
                ],
            ];

            Http::fake([
                'generativelanguage.googleapis.com/*' => Http::response([
                    'candidates' => [
                        [
                            'content' => [
                                'parts' => [
                                    ['text' => json_encode($geminiPayload, JSON_UNESCAPED_UNICODE)],
                                ],
                            ],
                        ],
                    ],
                ], 200),
            ]);

            Filament::setCurrentPanel(Filament::getPanel('guru'));
            $this->actingAs($guru);

            $component = Livewire::test(CreateCbtQuestionBank::class)
                ->set('bankTitle', 'PH IPA Bab 1 AI Test')
                ->set('subjectId', $subject->id)
                ->set('grade', 'VIII')
                ->set('description', 'Zat, molekul air, dan fotosintesis tumbuhan')
                ->call('goToStep2')
                ->call('setQuestionMode', CbtQuestionBank::MODE_KOMBINASI)
                ->set('pgCount', 2)
                ->set('pgWeight', 25)
                ->set('essayCount', 1)
                ->set('essayWeight', 50)
                ->call('openAiModal', CbtAiGenerationLog::MODE_GENERATE_BANK)
                ->assertSet('showAiModal', true)
                ->set('aiSourceType', CbtAiGenerationLog::SOURCE_TOPIC)
                ->set('aiTopicPrompt', 'Materi Zat dan Fotosintesis kelas VIII SMP')
                ->set('aiDifficulty', 'campuran')
                ->set('aiOptionCount', 4)
                ->call('runAiGeneration')
                ->assertSet('showAiModal', false)
                ->assertSet('currentStep', 3)
                ->assertHasNoErrors();

            $bankId = (int) $component->get('bankId');
            $bank = CbtQuestionBank::with('questions.options')->findOrFail($bankId);
            $this->assertCount(3, $bank->questions);

            $q1 = $bank->questions[0];
            $this->assertSame('pilihan_ganda', $q1->type);
            $this->assertStringContainsString('H<sub>2</sub>O', $q1->question_text);
            $this->assertStringContainsString('s<sup>2</sup>', $q1->question_text);
            $this->assertStringNotContainsString('<script>', $q1->question_text);
            $this->assertStringNotContainsString('1. ', strip_tags($q1->question_text));
            $this->assertCount(4, $q1->options);
            $this->assertSame(1, $q1->options->where('is_correct', true)->count());
            $correctOpt = $q1->options->firstWhere('is_correct', true);
            $this->assertSame('B', $correctOpt->option_label);
            $this->assertStringNotContainsString('<script>', $correctOpt->option_text);

            $q3 = $bank->questions[2];
            $this->assertSame('uraian', $q3->type);
            $this->assertStringContainsString('<strong>fotosintesis</strong>', $q3->question_text);
            $this->assertCount(0, $q3->options);

            // Log sukses tercatat dan kuota guru berkurang 1
            $this->assertSame(1, CbtAiGenerationLog::usedTodayByUser($guru->id));
        } finally {
            DB::rollBack();
        }
    }

    public function test_auto_batching_and_pintar_pdf_attachment_work_with_gemini(): void
    {
        DB::beginTransaction();
        $pdfRelativePath = 'academic-materials/test-ai-modul-' . uniqid() . '.pdf';
        try {
            $guru = User::where('role', 'guru')->firstOrFail();

            AiSetting::query()->delete();
            AiSetting::create([
                'is_enabled' => true,
                'provider' => AiSetting::PROVIDER_GEMINI,
                'model' => 'gemini-2.5-flash',
                'api_key' => 'AIzaSyTestBatchKey9999',
                'daily_quota_per_teacher' => 10,
                'max_questions_per_request' => 40,
                'timeout_seconds' => 60,
            ]);

            Storage::disk('public')->put($pdfRelativePath, '%PDF-1.4 dummy modul pintar content');

            $material = AcademicMaterial::create([
                'user_id' => $guru->id,
                'title' => 'Modul Ajar Sistem Tata Surya',
                'subject' => 'IPA',
                'grade' => 'VII',
                'description' => '<p>Planet dalam dan planet luar pada tata surya.</p>',
                'pdf_file' => $pdfRelativePath,
                'is_published' => true,
            ]);

            $callNumber = 0;
            Http::fake(function (Request $req) use (&$callNumber) {
                $callNumber++;
                $count = $callNumber === 1 ? 15 : 5;
                $items = [];
                for ($i = 1; $i <= $count; $i++) {
                    $num = (($callNumber - 1) * 15) + $i;
                    $items[] = [
                        'type' => 'pilihan_ganda',
                        'question_html' => "<p>Pertanyaan Tata Surya #{$num}?</p>",
                        'options' => [
                            ['label' => 'A', 'text_html' => 'Merkurius', 'is_correct' => true],
                            ['label' => 'B', 'text_html' => 'Venus', 'is_correct' => false],
                            ['label' => 'C', 'text_html' => 'Bumi', 'is_correct' => false],
                            ['label' => 'D', 'text_html' => 'Mars', 'is_correct' => false],
                        ],
                    ];
                }

                return Http::response([
                    'candidates' => [
                        [
                            'content' => [
                                'parts' => [
                                    ['text' => json_encode(['questions' => $items])],
                                ],
                            ],
                        ],
                    ],
                ], 200);
            });

            $slots = array_fill(0, 20, ['type' => 'pilihan_ganda']);

            /** @var CbtAiQuestionGeneratorService $service */
            $service = app(CbtAiQuestionGeneratorService::class);
            $result = $service->generateQuestions($guru, [
                'mode' => CbtAiGenerationLog::MODE_GENERATE_BANK,
                'bank_title' => 'PH Tata Surya 20 Soal',
                'subject_name' => 'IPA',
                'grade' => 'VII',
                'source_type' => CbtAiGenerationLog::SOURCE_PINTAR,
                'pintar_material_id' => $material->id,
                'difficulty' => 'sedang',
                'option_count' => 4,
                'slots' => $slots,
            ]);

            $this->assertSame(20, $result['generated_count']);
            $this->assertCount(20, $result['questions']);
            // 20 soal otomatis dipecah menjadi 2 batch (15 + 5)
            Http::assertSentCount(2);

            // Verifikasi PDF PINTAR benar-benar dikirim sebagai inline_data application/pdf
            Http::assertSent(function (Request $req): bool {
                $parts = $req->data()['contents'][0]['parts'] ?? [];
                foreach ($parts as $part) {
                    if (($part['inline_data']['mime_type'] ?? null) === 'application/pdf'
                        && ! empty($part['inline_data']['data'])) {
                        return true;
                    }
                }

                return false;
            });
        } finally {
            Storage::disk('public')->delete($pdfRelativePath);
            DB::rollBack();
        }
    }

    public function test_fill_empty_preserves_manual_questions_and_regenerate_single_updates_active_only(): void
    {
        DB::beginTransaction();
        try {
            $guru = User::where('role', 'guru')->firstOrFail();
            $subject = CbtSubject::first() ?? CbtSubject::create(['name' => 'Matematika']);

            AiSetting::query()->delete();
            AiSetting::create([
                'is_enabled' => true,
                'provider' => AiSetting::PROVIDER_OPENAI_COMPATIBLE,
                'model' => 'llama-3.3-70b-versatile',
                'base_url' => 'https://api.groq.com/openai/v1',
                'api_key' => 'gsk_test_groq_key_1234',
                'daily_quota_per_teacher' => 10,
                'max_questions_per_request' => 40,
                'timeout_seconds' => 60,
            ]);

            $bank = CbtQuestionBank::create([
                'user_id' => $guru->id,
                'subject_id' => $subject->id,
                'title' => 'Bank Aljabar Campuran',
                'grade' => 'VII',
                'question_mode' => CbtQuestionBank::MODE_PILIHAN_GANDA,
                'total_questions' => 2,
            ]);

            // Soal No. 1 sudah ditulis manual oleh guru
            $manualQ = CbtQuestion::create([
                'question_bank_id' => $bank->id,
                'question_text' => '<p>Soal manual asli buatan guru: 2x + 3 = 11</p>',
                'type' => 'pilihan_ganda',
                'score_weight' => 50,
                'sort_order' => 1,
            ]);
            foreach (['A' => ['4', true], 'B' => ['5', false], 'C' => ['6', false], 'D' => ['7', false]] as $lbl => [$txt, $corr]) {
                CbtQuestionOption::create([
                    'question_id' => $manualQ->id,
                    'option_label' => $lbl,
                    'option_text' => $txt,
                    'is_correct' => $corr,
                ]);
            }

            // Soal No. 2 masih kosong
            $emptyQ = CbtQuestion::create([
                'question_bank_id' => $bank->id,
                'question_text' => '',
                'type' => 'pilihan_ganda',
                'score_weight' => 50,
                'sort_order' => 2,
            ]);
            foreach (['A', 'B', 'C', 'D'] as $lbl) {
                CbtQuestionOption::create([
                    'question_id' => $emptyQ->id,
                    'option_label' => $lbl,
                    'option_text' => '',
                    'is_correct' => false,
                ]);
            }

            Http::fake([
                'api.groq.com/*' => Http::sequence()
                    ->push([
                        'choices' => [[
                            'message' => [
                                'content' => json_encode([
                                    'questions' => [[
                                        'type' => 'pilihan_ganda',
                                        'question_html' => '<p>Hasil dari 3x - 6 = 9 adalah?</p>',
                                        'options' => [
                                            ['label' => 'A', 'text_html' => '3', 'is_correct' => false],
                                            ['label' => 'B', 'text_html' => '5', 'is_correct' => true],
                                            ['label' => 'C', 'text_html' => '7', 'is_correct' => false],
                                            ['label' => 'D', 'text_html' => '9', 'is_correct' => false],
                                        ],
                                    ]],
                                ]),
                            ],
                        ]],
                    ], 200)
                    ->push([
                        'choices' => [[
                            'message' => [
                                'content' => json_encode([
                                    'questions' => [[
                                        'type' => 'pilihan_ganda',
                                        'question_html' => '<p>Soal versi baru hasil buat ulang: 5x = 25</p>',
                                        'options' => [
                                            ['label' => 'A', 'text_html' => '5', 'is_correct' => true],
                                            ['label' => 'B', 'text_html' => '4', 'is_correct' => false],
                                            ['label' => 'C', 'text_html' => '3', 'is_correct' => false],
                                            ['label' => 'D', 'text_html' => '2', 'is_correct' => false],
                                        ],
                                    ]],
                                ]),
                            ],
                        ]],
                    ], 200),
            ]);

            Filament::setCurrentPanel(Filament::getPanel('guru'));
            $this->actingAs($guru);

            // Uji 1: Isi Slot Kosong via upload file .TXT (Soal No. 1 manual HARUS tetap utuh!)
            $txtFile = UploadedFile::fake()->createWithContent('ringkasan-aljabar.txt', 'Persamaan linear satu variabel kelas VII.');

            $wizard = Livewire::test(EditCbtQuestionBank::class, ['record' => $bank->getRouteKey()])
                ->call('openAiModal', CbtAiGenerationLog::MODE_FILL_EMPTY)
                ->set('aiSourceType', CbtAiGenerationLog::SOURCE_UPLOAD)
                ->set('aiUploadedFile', $txtFile)
                ->call('runAiGeneration')
                ->assertSet('showAiModal', false);

            $manualQ->refresh();
            $emptyQ->refresh();
            $this->assertStringContainsString('Soal manual asli buatan guru', $manualQ->question_text);
            $this->assertStringContainsString('3x - 6 = 9', $emptyQ->question_text);

            // Uji 2: Buat Ulang Soal No. 2 saja — revisi editor harus naik agar TinyMCE remount
            $revBefore = (int) $wizard->get('editorRevision');
            $wizard->call('selectQuestion', 1)
                ->call('openAiModal', CbtAiGenerationLog::MODE_REGENERATE_SINGLE)
                ->set('aiSourceType', CbtAiGenerationLog::SOURCE_TOPIC)
                ->set('aiTopicPrompt', 'Persamaan linear sederhana')
                ->call('runAiGeneration')
                ->assertSet('showAiModal', false);

            $this->assertGreaterThan($revBefore, (int) $wizard->get('editorRevision'));
            $manualQ->refresh();
            $emptyQ->refresh();
            $this->assertStringContainsString('Soal manual asli buatan guru', $manualQ->question_text);
            $this->assertStringContainsString('5x = 25', $emptyQ->question_text);
        } finally {
            DB::rollBack();
        }
    }

    public function test_daily_quota_limit_and_provider_error_logging(): void
    {
        DB::beginTransaction();
        try {
            $guru = User::where('role', 'guru')->firstOrFail();

            AiSetting::query()->delete();
            AiSetting::create([
                'is_enabled' => true,
                'provider' => AiSetting::PROVIDER_GEMINI,
                'model' => 'gemini-2.5-flash',
                'api_key' => 'AIzaSyQuotaTestKey5555',
                'daily_quota_per_teacher' => 1,
                'max_questions_per_request' => 40,
                'timeout_seconds' => 60,
            ]);

            /** @var CbtAiQuestionGeneratorService $service */
            $service = app(CbtAiQuestionGeneratorService::class);

            // 1. Error HTTP 429 tercatat sebagai failed dan TIDAK menghabiskan kuota sukses
            Http::fake([
                'generativelanguage.googleapis.com/*' => Http::response([
                    'error' => ['message' => 'Resource exhausted'],
                ], 429),
            ]);

            try {
                $service->generateQuestions($guru, [
                    'bank_title' => 'Tes Rate Limit',
                    'subject_name' => 'Bahasa Indonesia',
                    'grade' => 'VII',
                    'source_type' => CbtAiGenerationLog::SOURCE_TOPIC,
                    'topic_prompt' => 'Teks Deskripsi',
                    'slots' => [['type' => 'uraian']],
                ]);
                $this->fail('Seharusnya melempar RuntimeException pada HTTP 429.');
            } catch (\RuntimeException $e) {
                $this->assertStringContainsString('429', $e->getMessage());
                $this->assertStringNotContainsString('AIzaSyQuotaTestKey5555', $e->getMessage());
            }

            $this->assertSame(0, CbtAiGenerationLog::usedTodayByUser($guru->id));
            $this->assertSame(1, CbtAiGenerationLog::where('user_id', $guru->id)->where('status', CbtAiGenerationLog::STATUS_FAILED)->count());

            // 2. Setelah 1 kali sukses (mencapai daily_quota_per_teacher = 1), request berikutnya ditolak
            CbtAiGenerationLog::create([
                'user_id' => $guru->id,
                'provider' => AiSetting::PROVIDER_GEMINI,
                'model' => 'gemini-2.5-flash',
                'source_type' => CbtAiGenerationLog::SOURCE_TOPIC,
                'mode' => CbtAiGenerationLog::MODE_GENERATE_BANK,
                'requested_count' => 1,
                'generated_count' => 1,
                'status' => CbtAiGenerationLog::STATUS_SUCCESS,
            ]);

            $this->expectException(\RuntimeException::class);
            $this->expectExceptionMessage('Kuota generate soal AI harian Anda telah habis');

            $service->generateQuestions($guru, [
                'bank_title' => 'Tes Over Quota',
                'subject_name' => 'Bahasa Indonesia',
                'grade' => 'VII',
                'source_type' => CbtAiGenerationLog::SOURCE_TOPIC,
                'topic_prompt' => 'Teks Narasi',
                'slots' => [['type' => 'uraian']],
            ]);
        } finally {
            DB::rollBack();
        }
    }
}
