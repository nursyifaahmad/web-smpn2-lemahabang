<?php

namespace Tests\Feature;

use App\Filament\Resources\CbtExams\CbtExamResource;
use App\Filament\Resources\CbtQuestionBanks\CbtQuestionBankResource;
use App\Filament\Resources\CbtStudentAttempts\CbtStudentAttemptResource;
use App\Filament\Resources\CbtStudents\CbtStudentResource;
use App\Filament\Resources\CbtSubjects\CbtSubjectResource;
use App\Models\CbtExam;
use App\Models\CbtExamSession;
use App\Models\CbtQuestion;
use App\Models\CbtQuestionBank;
use App\Models\CbtStudent;
use App\Models\CbtStudentAttempt;
use App\Models\CbtSubject;
use App\Models\CbtTeacherClassroom;
use App\Models\User;
use App\Services\CbtRosterSyncService;
use App\Services\SsoSignatureService;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\Client\Request as HttpClientRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CbtSystemTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        $studentIds = CbtStudent::whereIn('nisn', ['0081234001', '0081234002', '0081234003'])->pluck('id');
        CbtStudentAttempt::whereIn('student_id', $studentIds)->delete();
    }

    /**
     * Test Siswa Login ke Portal CBT cukup memakai NIS / NISN (Opsi B — tanpa password)
     */
    public function test_student_can_login_with_valid_nisn_without_password(): void
    {
        $this->get(route('cbt.login'))
            ->assertStatus(200)
            ->assertSee('NIS atau NISN Siswa')
            ->assertDontSee('name="password"', false);

        $response = $this->post(route('cbt.login.post'), [
            'nisn' => '0081234001',
        ]);

        $response->assertRedirect(route('cbt.dashboard'));
        $this->assertEquals('0081234001', session('cbt_student_nisn'));

        // Mendukung login memakai potongan NIS dari format gabungan "NIS / NISN" JurnalGuru
        $combinedStudent = CbtStudent::create([
            'idp_student_id' => 991001,
            'idp_school_class_id' => 9910,
            'nisn' => '0095551122',
            'raw_nis_nisn' => '262707099 / 0095551122',
            'name' => 'Siswa Format Gabungan',
            'grade' => 'VII',
            'classroom' => 'VII-A',
            'exam_room' => 'Kelas VII-A',
            'is_active' => true,
            'password' => Hash::make('unused-random'),
        ]);

        $this->get(route('cbt.logout'));
        $nisLogin = $this->post(route('cbt.login.post'), [
            'nisn' => '262707099',
        ]);
        $nisLogin->assertRedirect(route('cbt.dashboard'));
        $this->assertEquals($combinedStudent->id, session('cbt_student_id'));
    }

    public function test_student_login_fails_for_unknown_or_inactive_nisn(): void
    {
        // 1. NISN tidak terdaftar ditolak
        $response = $this->post(route('cbt.login.post'), [
            'nisn' => '9999999999',
        ]);
        $response->assertSessionHas('error');

        // 2. Siswa nonaktif (keluar/pindah dari JurnalGuru) ditolak
        $inactive = CbtStudent::create([
            'idp_student_id' => 991002,
            'nisn' => '0095559999',
            'name' => 'Siswa Nonaktif',
            'grade' => 'VII',
            'classroom' => 'VII-A',
            'exam_room' => 'Kelas VII-A',
            'is_active' => false,
            'password' => Hash::make('unused'),
        ]);

        $inactiveResponse = $this->post(route('cbt.login.post'), [
            'nisn' => $inactive->nisn,
        ]);
        $inactiveResponse->assertSessionHas('error');
    }

    /**
     * Test Validasi Token Sesi Ujian
     */
    public function test_token_verification_works_properly(): void
    {
        $student = CbtStudent::where('nisn', '0081234001')->first();
        $exam = CbtExam::first();

        // 1. Token Salah
        $responseWrong = $this->withSession(['cbt_student_id' => $student->id])
            ->postJson(route('cbt.verify-token', $exam->id), [
                'token' => 'SALAH',
            ]);
        $responseWrong->assertStatus(422)
            ->assertJson(['success' => false]);

        // 2. Token Benar (IPA7A)
        $responseValid = $this->withSession(['cbt_student_id' => $student->id])
            ->postJson(route('cbt.verify-token', $exam->id), [
                'token' => 'IPA7A',
            ]);
        $responseValid->assertStatus(200)
            ->assertJson([
                'success' => true,
                'redirect' => route('cbt.room', $exam->id),
            ]);

        $this->assertDatabaseHas('cbt_student_attempts', [
            'student_id' => $student->id,
            'exam_id' => $exam->id,
            'status' => 'in_progress',
        ]);
    }

    /**
     * Test Isolasi Jadwal Ujian Harian Tidak Serentak per Rombel / Kelas
     */
    public function test_daily_exam_session_classroom_filter_isolates_non_simultaneous_exams(): void
    {
        $subject = CbtSubject::firstOrCreate(
            ['code' => 'INF-TEST'],
            ['name' => 'Informatika Uji']
        );
        $guru = User::factory()->create([
            'role' => 'guru',
            'email' => 'guru.daily.' . uniqid() . '@example.com',
        ]);
        $bank = CbtQuestionBank::create([
            'subject_id' => $subject->id,
            'user_id' => $guru->id,
            'title' => 'Bank Soal PH Informatika',
            'grade' => 'VII',
        ]);
        $exam = CbtExam::create([
            'subject_id' => $subject->id,
            'question_bank_id' => $bank->id,
            'title' => 'PH 1 Khusus Kelas VII-A',
            'exam_type' => 'Kuis',
            'grade' => 'VII',
            'duration_minutes' => 45,
            'start_time' => now()->subMinutes(10),
            'end_time' => now()->addHour(),
            'is_active' => true,
        ]);
        CbtExamSession::create([
            'exam_id' => $exam->id,
            'session_name' => 'Sesi VII-A',
            'classroom' => 'VII-A',
            'token' => 'PH7A1',
            'supervisor_pin' => '1234',
            'is_active' => true,
        ]);

        $student7A = CbtStudent::create([
            'nisn' => '0097770001',
            'name' => 'Murid VII-A',
            'grade' => 'VII',
            'classroom' => '7A', // Uji normalisasi "7A" cocok dengan "VII-A"
            'exam_room' => 'Kelas VII-A',
            'is_active' => true,
            'password' => Hash::make('unused'),
        ]);

        $student7B = CbtStudent::create([
            'nisn' => '0097770002',
            'name' => 'Murid VII-B',
            'grade' => 'VII',
            'classroom' => 'VII-B',
            'exam_room' => 'Kelas VII-B',
            'is_active' => true,
            'password' => Hash::make('unused'),
        ]);

        // Siswa VII-A melihat ujiannya dan boleh masuk memakai token PH7A1
        $this->withSession(['cbt_student_id' => $student7A->id])
            ->get(route('cbt.dashboard'))
            ->assertStatus(200)
            ->assertSee('PH 1 Khusus Kelas VII-A');

        $this->withSession(['cbt_student_id' => $student7A->id])
            ->postJson(route('cbt.verify-token', $exam->id), ['token' => 'PH7A1'])
            ->assertStatus(200)
            ->assertJson(['success' => true]);

        // Siswa VII-B TIDAK melihat ujian VII-A dan ditolak 403 bila mencoba memasukkan token VII-A
        $this->withSession(['cbt_student_id' => $student7B->id])
            ->get(route('cbt.dashboard'))
            ->assertStatus(200)
            ->assertDontSee('PH 1 Khusus Kelas VII-A');

        $this->withSession(['cbt_student_id' => $student7B->id])
            ->postJson(route('cbt.verify-token', $exam->id), ['token' => 'PH7A1'])
            ->assertStatus(403)
            ->assertJson(['success' => false]);
    }

    /**
     * Test Simpan Jawaban Siswa (Atomic Fast Upsert)
     */
    public function test_saving_student_answer(): void
    {
        $student = CbtStudent::where('nisn', '0081234002')->first();
        $exam = CbtExam::first();

        // Masuk ujian
        $this->withSession(['cbt_student_id' => $student->id])
            ->postJson(route('cbt.verify-token', $exam->id), ['token' => 'IPA7A']);

        $question = CbtQuestion::where('question_bank_id', $exam->question_bank_id)->first();
        $correctOption = $question->options()->where('is_correct', true)->first();

        // Simpan jawaban benar
        $saveResponse = $this->withSession(['cbt_student_id' => $student->id])
            ->postJson(route('cbt.save-answer', $exam->id), [
                'question_id' => $question->id,
                'selected_option_id' => $correctOption->id,
                'is_doubtful' => false,
            ]);

        $saveResponse->assertStatus(200)->assertJson(['success' => true]);

        $this->assertDatabaseHas('cbt_student_answers', [
            'question_id' => $question->id,
            'selected_option_id' => $correctOption->id,
            'is_correct' => true,
        ]);
    }

    /**
     * Test Engine Anti-Kecurangan: Deteksi Pelanggaran & Lockdown
     */
    public function test_anti_cheat_violations_and_lockdown(): void
    {
        $student = CbtStudent::where('nisn', '0081234003')->first();
        $exam = CbtExam::first();

        $this->withSession(['cbt_student_id' => $student->id])
            ->postJson(route('cbt.verify-token', $exam->id), ['token' => 'IPA7A']);

        // Pelanggaran 1 (Ganti tab)
        $v1 = $this->withSession(['cbt_student_id' => $student->id])
            ->postJson(route('cbt.record-violation', $exam->id), [
                'type' => 'tab_switch',
                'description' => 'Membuka tab baru',
            ]);
        $v1->assertJson(['success' => true, 'violation_count' => 1, 'is_locked' => false]);

        // Pelanggaran 2
        $this->withSession(['cbt_student_id' => $student->id])
            ->postJson(route('cbt.record-violation', $exam->id), [
                'type' => 'window_blur',
                'description' => 'Fokus hilang',
            ]);

        // Pelanggaran 3 (Mencapai batas 3x -> TERKUNCI TOTAL)
        $v3 = $this->withSession(['cbt_student_id' => $student->id])
            ->postJson(route('cbt.record-violation', $exam->id), [
                'type' => 'tab_switch',
                'description' => 'Beralih aplikasi',
            ]);
        $v3->assertJson(['success' => true, 'violation_count' => 3, 'is_locked' => true]);

        $attempt = CbtStudentAttempt::where('student_id', $student->id)->where('exam_id', $exam->id)->first();
        $this->assertTrue((bool) $attempt->is_locked);

        // Uji Buka Kunci dengan PIN Pengawas
        // 1. PIN Salah
        $wrongUnlock = $this->withSession(['cbt_student_id' => $student->id])
            ->postJson(route('cbt.unlock', $exam->id), [
                'supervisor_pin' => '9999',
            ]);
        $wrongUnlock->assertStatus(422);

        // 2. PIN Benar ('2026')
        $validUnlock = $this->withSession(['cbt_student_id' => $student->id])
            ->postJson(route('cbt.unlock', $exam->id), [
                'supervisor_pin' => '2026',
            ]);
        $validUnlock->assertStatus(200)->assertJson(['success' => true]);

        $attempt->refresh();
        $this->assertFalse((bool) $attempt->is_locked);
    }

    /**
     * Test Penyelesaian Ujian dan Kalkulasi Skor Otomatis
     */
    public function test_exam_submission_and_auto_scoring(): void
    {
        $student = CbtStudent::where('nisn', '0081234001')->first();
        $exam = CbtExam::first();

        // Masuk ujian dengan verifikasi token
        $this->withSession(['cbt_student_id' => $student->id])
            ->postJson(route('cbt.verify-token', $exam->id), ['token' => 'IPA7A']);

        // Jawab semua soal dengan benar
        $questions = CbtQuestion::where('question_bank_id', $exam->question_bank_id)->get();

        foreach ($questions as $q) {
            $correctOpt = $q->options()->where('is_correct', true)->first();
            $this->withSession(['cbt_student_id' => $student->id])
                ->postJson(route('cbt.save-answer', $exam->id), [
                    'question_id' => $q->id,
                    'selected_option_id' => $correctOpt->id,
                ]);
        }

        // Selesaikan ujian
        $finishRes = $this->withSession(['cbt_student_id' => $student->id])
            ->postJson(route('cbt.finish', $exam->id));

        $finishRes->assertStatus(200)->assertJson(['success' => true]);

        $attempt = CbtStudentAttempt::where('student_id', $student->id)->where('exam_id', $exam->id)->first();
        $this->assertEquals('submitted', $attempt->status);
        $this->assertEquals(100.00, (float) $attempt->score);
    }

    /**
     * Test Portal Admin Tidak Memiliki Menu CBT, dan Portal Guru Mengelola CBT Mandiri
     */
    public function test_admin_panel_excludes_all_cbt_resources_and_guru_panel_owns_cbt(): void
    {
        $adminPanel = Filament::getPanel('admin');
        $adminResources = $adminPanel->getResources();

        $this->assertNotContains(CbtExamResource::class, $adminResources);
        $this->assertNotContains(CbtQuestionBankResource::class, $adminResources);
        $this->assertNotContains(CbtStudentAttemptResource::class, $adminResources);
        $this->assertNotContains(CbtStudentResource::class, $adminResources);
        $this->assertNotContains(CbtSubjectResource::class, $adminResources);

        $guruPanel = Filament::getPanel('guru');
        $guruResources = $guruPanel->getResources();

        $this->assertContains(CbtExamResource::class, $guruResources);
        $this->assertContains(CbtQuestionBankResource::class, $guruResources);
        $this->assertContains(CbtStudentAttemptResource::class, $guruResources);
        $this->assertContains(CbtStudentResource::class, $guruResources);
        $this->assertNotContains(CbtSubjectResource::class, $guruResources);

        // Admin tidak melihat grup menu CBT pada dasbor /admin
        $admin = User::where('role', 'admin')->first();
        $this->assertNotNull($admin);

        $this->actingAs($admin)
            ->get('/admin')
            ->assertStatus(200)
            ->assertDontSee('CBT &amp; Evaluasi Siswa', false)
            ->assertDontSee('Mata Pelajaran CBT')
            ->assertDontSee('Data Siswa CBT');
    }

    /**
     * Test Sinkronisasi Roster (Kelas, Mapel, Siswa) dari Web Administrasi Guru & Isolasi per Guru
     */
    public function test_roster_sync_from_idp_populates_and_isolates_students_per_teacher(): void
    {
        $secret = 'cbt-roster-sync-secret-testing-key-smpn2-lemahabang-64chars';
        config([
            'sso.enabled' => true,
            'sso.idp_url' => 'https://jurnalguru.an.my.id',
            'sso.client_id' => 'web_utama',
            'sso.shared_secret' => $secret,
            'sso.verify_ssl' => false,
        ]);

        $signatures = app(SsoSignatureService::class);

        $guruA = User::factory()->create([
            'role' => 'guru',
            'sso_user_id' => 501,
            'email' => 'guruA.sync.' . uniqid() . '@example.com',
        ]);

        $guruB = User::factory()->create([
            'role' => 'guru',
            'sso_user_id' => 502,
            'email' => 'guruB.sync.' . uniqid() . '@example.com',
        ]);

        Http::fake([
            'https://jurnalguru.an.my.id/sso/teacher-roster' => function (HttpClientRequest $request) use ($signatures, $secret) {
                $ts = $request->header('X-SSO-Timestamp')[0] ?? null;
                $sig = $request->header('X-SSO-Signature')[0] ?? null;
                $raw = $request->body();

                if (! $signatures->verify($raw, $ts, $sig, $secret, 60)) {
                    return Http::response(['error' => 'invalid_signature'], 401);
                }

                $decoded = json_decode($raw, true);
                if (($decoded['sso_user_id'] ?? 0) === 501) {
                    return Http::response([
                        'academic_year' => ['id' => 1, 'label' => 'TA 2026/2027 - Semester Ganjil'],
                        'subjects' => [
                            ['idp_subject_id' => 8801, 'code' => 'INF-JG', 'name' => 'Informatika JurnalGuru'],
                        ],
                        'classrooms' => [
                            ['idp_school_class_id' => 701, 'grade' => 'VII', 'classroom' => 'VII-A', 'idp_subject_id' => 8801, 'subject_name' => 'Informatika JurnalGuru'],
                        ],
                        'students' => [
                            ['idp_student_id' => 9101, 'idp_school_class_id' => 701, 'nis_nisn' => '262707101 / 0099101001', 'full_name' => 'Ahmad Siswa 7A', 'grade' => 'VII', 'classroom' => 'VII-A', 'order_number' => 1, 'gender' => 'L'],
                            ['idp_student_id' => 9102, 'idp_school_class_id' => 701, 'nis_nisn' => '', 'full_name' => 'Siswa Tanpa NISN', 'grade' => 'VII', 'classroom' => 'VII-A', 'order_number' => 2, 'gender' => 'P'],
                        ],
                    ], 200);
                }

                return Http::response([
                    'academic_year' => ['id' => 1, 'label' => 'TA 2026/2027 - Semester Ganjil'],
                    'subjects' => [
                        ['idp_subject_id' => 8802, 'code' => 'IPS-JG', 'name' => 'IPS JurnalGuru'],
                    ],
                    'classrooms' => [
                        ['idp_school_class_id' => 702, 'grade' => 'VIII', 'classroom' => 'VIII-C', 'idp_subject_id' => 8802, 'subject_name' => 'IPS JurnalGuru'],
                    ],
                    'students' => [
                        ['idp_student_id' => 9201, 'idp_school_class_id' => 702, 'nis_nisn' => '0089201001', 'full_name' => 'Siti Siswa 8C', 'grade' => 'VIII', 'classroom' => 'VIII-C', 'order_number' => 1, 'gender' => 'P'],
                    ],
                ], 200);
            },
        ]);

        $syncService = app(CbtRosterSyncService::class);
        $summaryA = $syncService->syncForTeacher($guruA);
        $summaryB = $syncService->syncForTeacher($guruB);

        $this->assertSame(1, $summaryA['subjects_synced']);
        $this->assertSame(1, $summaryA['classrooms_synced']);
        $this->assertSame(1, $summaryA['students_synced']);
        $this->assertSame(1, $summaryA['skipped_without_nisn']);
        $this->assertSame(1, $summaryB['students_synced']);

        $this->assertDatabaseHas('cbt_subjects', [
            'idp_subject_id' => 8801,
            'name' => 'Informatika JurnalGuru',
        ]);
        $this->assertDatabaseHas('cbt_students', [
            'idp_student_id' => 9101,
            'nisn' => '0099101001',
            'raw_nis_nisn' => '262707101 / 0099101001',
            'classroom' => 'VII-A',
            'is_active' => true,
        ]);

        // Guru A di /guru/cbt-students hanya melihat siswa VII-A (bukan siswa VIII-C milik Guru B)
        Filament::setCurrentPanel(Filament::getPanel('guru'));
        $this->actingAs($guruA);

        $guruAStudents = CbtStudentResource::getEloquentQuery()->pluck('idp_student_id')->all();
        $this->assertContains(9101, $guruAStudents);
        $this->assertNotContains(9201, $guruAStudents);

        $this->get('/guru/cbt-students')
            ->assertStatus(200)
            ->assertSee('Data Siswa Kelas Saya')
            ->assertSee('Sinkron dari Administrasi Guru')
            ->assertSee('Ahmad Siswa 7A')
            ->assertDontSee('Siti Siswa 8C');

        // Read-only: Guru tidak bisa create/edit/delete manual data siswa CBT
        $studentA = CbtStudent::where('idp_student_id', 9101)->first();
        $this->assertFalse(CbtStudentResource::canCreate());
        $this->assertFalse(CbtStudentResource::canEdit($studentA));
        $this->assertFalse(CbtStudentResource::canDelete($studentA));
    }

    /**
     * Test Setiap Guru Hanya Bisa Mengakses Bank Soal Miliknya Sendiri di Panel
     */
    public function test_guru_can_only_see_their_own_question_banks_in_filament(): void
    {
        $subject = CbtSubject::first();

        // 1. Buat Guru A dan Guru B
        $guruA = User::factory()->create([
            'role' => 'guru',
            'email' => 'guruA_' . uniqid() . '@example.com',
        ]);
        $guruB = User::factory()->create([
            'role' => 'guru',
            'email' => 'guruB_' . uniqid() . '@example.com',
        ]);

        // 2. Buat Bank Soal A milik Guru A dan Bank Soal B milik Guru B
        $bankA = CbtQuestionBank::create([
            'subject_id' => $subject->id,
            'user_id' => $guruA->id,
            'title' => 'Bank Soal Guru A',
            'grade' => 'VII',
        ]);

        $bankB = CbtQuestionBank::create([
            'subject_id' => $subject->id,
            'user_id' => $guruB->id,
            'title' => 'Bank Soal Guru B',
            'grade' => 'VIII',
        ]);

        // 3. Login sebagai Guru A
        $this->actingAs($guruA);
        $queryGuruA = CbtQuestionBankResource::getEloquentQuery();
        $this->assertTrue($queryGuruA->where('id', $bankA->id)->exists());
        $this->assertFalse($queryGuruA->where('id', $bankB->id)->exists());

        // 4. Login sebagai Guru B
        $this->actingAs($guruB);
        $queryGuruB = CbtQuestionBankResource::getEloquentQuery();
        $this->assertTrue($queryGuruB->where('id', $bankB->id)->exists());
        $this->assertFalse($queryGuruB->where('id', $bankA->id)->exists());
    }

    /**
     * Test Wizard 3 Langkah Bank & Butir Soal (Identitas -> Jumlah/Jenis/Bobot -> Peta Tombol Angka + Auto-Save)
     */
    public function test_question_bank_three_step_wizard_and_auto_save_navigation(): void
    {
        $subject = CbtSubject::firstOrCreate(
            ['code' => 'WIZ-INF'],
            ['name' => 'Informatika Wizard']
        );

        $guruA = User::factory()->create([
            'role' => 'guru',
            'email' => 'guru.wizard.a.' . uniqid() . '@example.com',
        ]);
        $guruB = User::factory()->create([
            'role' => 'guru',
            'email' => 'guru.wizard.b.' . uniqid() . '@example.com',
        ]);

        Filament::setCurrentPanel(Filament::getPanel('guru'));
        $this->actingAs($guruA);

        // 1. Opsi 1A: Guru yang belum memiliki Bank Soal langsung diarahkan ke Langkah 1 (/create)
        $this->get('/guru/cbt-question-banks')
            ->assertRedirect(CbtQuestionBankResource::getUrl('create'));

        // 2. Jalankan Wizard 3 Langkah via Livewire CreateCbtQuestionBank
        $component = \Livewire\Livewire::test(\App\Filament\Resources\CbtQuestionBanks\Pages\CreateCbtQuestionBank::class)
            ->assertSet('currentStep', 1)
            ->assertSee('1. Tentukan Identitas')
            ->set('bankTitle', 'Penilaian Harian Bab 1 - Wizard')
            ->set('subjectId', $subject->id)
            ->set('grade', 'VII')
            ->set('description', 'Kisi-kisi perangkat keras dan lunak')
            ->call('goToStep2')
            ->assertSet('currentStep', 2)
            ->assertSee('2. Tentukan Jumlah Soal, Jenis Soal')
            ->call('setQuestionMode', CbtQuestionBank::MODE_KOMBINASI)
            ->set('pgCount', 2)
            ->set('pgWeight', 2.5)
            ->set('essayCount', 1)
            ->set('essayWeight', 5)
            ->call('initializeQuestionsAndGoToStep3')
            ->assertSet('currentStep', 3)
            ->assertCount('questionMap', 3)
            ->assertSet('activeQuestionIndex', 0)
            ->assertSet('activeQuestionType', 'pilihan_ganda');

        $bankId = $component->get('bankId');
        $this->assertNotNull($bankId);

        // 3. Isi Soal No. 1 (ubah bobot per soal dari 2.5 -> 3.5, pilih kunci B), lalu Simpan & Lanjut ke No. 2
        $component
            ->set('activeScoreWeight', 3.5)
            ->set('activeQuestionText', 'Apa kepanjangan dari CPU?')
            ->set('activeOptions.0.text', 'Central Power Unit')
            ->set('activeOptions.1.text', 'Central Processing Unit')
            ->set('activeOptions.2.text', 'Computer Personal Unit')
            ->set('activeOptions.3.text', 'Core Program Unit')
            ->call('setCorrectOption', 1)
            ->call('saveAndNextQuestion')
            ->assertSet('activeQuestionIndex', 1);

        // Pastikan Soal No. 1 tersimpan otomatis dengan bobot custom 3.5 dan kunci B
        $q1 = CbtQuestion::where('question_bank_id', $bankId)->where('sort_order', 1)->with('options')->first();
        $this->assertNotNull($q1);
        $this->assertEquals(3.5, (float) $q1->score_weight);
        $this->assertSame('Apa kepanjangan dari CPU?', $q1->question_text);
        $this->assertSame('B', $q1->options->firstWhere('is_correct', true)?->option_label);

        // 4. Klik tombol angka No. 3 (index 2 — Esai) untuk melompat langsung & simpan Esai
        $component
            ->call('selectQuestion', 2)
            ->assertSet('activeQuestionIndex', 2)
            ->assertSet('activeQuestionType', 'uraian')
            ->set('activeQuestionText', 'Jelaskan perbedaan RAM dan ROM!')
            ->call('saveCurrentQuestion');

        $questionMap = $component->get('questionMap');
        $this->assertSame('complete', $questionMap[0]['status']);
        $this->assertSame('empty', $questionMap[1]['status']);
        $this->assertSame('complete', $questionMap[2]['status']);

        // 5. Uji Edit Bank Soal eksisting: Guru A dapat membuka, Guru B ditolak 404
        $this->get('/guru/cbt-question-banks/' . $bankId . '/edit')
            ->assertStatus(200)
            ->assertSee('Peta Nomor Soal')
            ->assertSee('Penilaian Harian Bab 1 - Wizard');

        $this->actingAs($guruB)
            ->get('/guru/cbt-question-banks/' . $bankId . '/edit')
            ->assertStatus(404);
    }

    /**
     * Test Penilaian Bobot Desimal (mis. 2.5) & Abaikan Slot Draft Kosong di Ujian CBT
     */
    public function test_decimal_weight_scoring_and_ignoring_blank_draft_questions(): void
    {
        $subject = CbtSubject::firstOrCreate(
            ['code' => 'DEC-TEST'],
            ['name' => 'Matematika Desimal']
        );
        $guru = User::factory()->create([
            'role' => 'guru',
            'email' => 'guru.dec.' . uniqid() . '@example.com',
        ]);

        $bank = CbtQuestionBank::create([
            'subject_id' => $subject->id,
            'user_id' => $guru->id,
            'title' => 'Bank Bobot Desimal & Draft',
            'grade' => 'VII',
            'question_mode' => CbtQuestionBank::MODE_PILIHAN_GANDA,
            'total_questions' => 3,
        ]);

        // 2 soal terisi dengan bobot 2.5 + 1 slot draft kosong (bobot 2.5 yang harus diabaikan)
        $q1 = CbtQuestion::create([
            'question_bank_id' => $bank->id,
            'question_text' => '2 + 2 = ?',
            'type' => 'pilihan_ganda',
            'score_weight' => 2.5,
            'sort_order' => 1,
        ]);
        $q1Correct = $q1->options()->create(['option_label' => 'A', 'option_text' => '4', 'is_correct' => true]);
        $q1->options()->create(['option_label' => 'B', 'option_text' => '5', 'is_correct' => false]);

        $q2 = CbtQuestion::create([
            'question_bank_id' => $bank->id,
            'question_text' => '3 + 3 = ?',
            'type' => 'pilihan_ganda',
            'score_weight' => 2.5,
            'sort_order' => 2,
        ]);
        $q2Correct = $q2->options()->create(['option_label' => 'A', 'option_text' => '6', 'is_correct' => true]);
        $q2->options()->create(['option_label' => 'B', 'option_text' => '7', 'is_correct' => false]);

        // Slot draft kosong
        CbtQuestion::create([
            'question_bank_id' => $bank->id,
            'question_text' => '',
            'type' => 'pilihan_ganda',
            'score_weight' => 2.5,
            'sort_order' => 3,
        ]);

        $exam = CbtExam::create([
            'subject_id' => $subject->id,
            'question_bank_id' => $bank->id,
            'title' => 'Ujian Bobot Desimal',
            'exam_type' => 'Kuis',
            'grade' => 'VII',
            'duration_minutes' => 30,
            'start_time' => now()->subMinutes(5),
            'end_time' => now()->addHour(),
            'is_active' => true,
        ]);
        CbtExamSession::create([
            'exam_id' => $exam->id,
            'session_name' => 'Sesi Utama',
            'token' => 'DEC99',
            'supervisor_pin' => '1234',
            'is_active' => true,
        ]);

        $student = CbtStudent::create([
            'nisn' => '0098887766',
            'name' => 'Siswa Bobot Desimal',
            'grade' => 'VII',
            'classroom' => 'VII-A',
            'exam_room' => 'Kelas VII-A',
            'is_active' => true,
            'password' => Hash::make('unused'),
        ]);

        $this->withSession(['cbt_student_id' => $student->id])
            ->postJson(route('cbt.verify-token', $exam->id), ['token' => 'DEC99'])
            ->assertStatus(200);

        $this->withSession(['cbt_student_id' => $student->id])
            ->postJson(route('cbt.save-answer', $exam->id), [
                'question_id' => $q1->id,
                'selected_option_id' => $q1Correct->id,
            ])->assertStatus(200);

        $this->withSession(['cbt_student_id' => $student->id])
            ->postJson(route('cbt.save-answer', $exam->id), [
                'question_id' => $q2->id,
                'selected_option_id' => $q2Correct->id,
            ])->assertStatus(200);

        $this->withSession(['cbt_student_id' => $student->id])
            ->postJson(route('cbt.finish', $exam->id))
            ->assertStatus(200);

        $attempt = CbtStudentAttempt::where('student_id', $student->id)->where('exam_id', $exam->id)->first();
        $this->assertEquals('submitted', $attempt->status);
        $this->assertEquals(100.00, (float) $attempt->score);
    }

    /**
     * Test Sanitasi Rich Text (MS Word HTML), Deteksi Draft <p><br></p>, Opsi Gambar, dan Integrasi TinyMCE
     */
    public function test_rich_text_word_editor_sanitization_and_wizard_integration(): void
    {
        // 1. Unit check RichTextSanitizer: pertahankan format Word, hapus XSS, deteksi kosong & gambar
        $dirty = '<p>Hitung <strong>2<sup>3</sup></strong> + H<sub>2</sub>O</p><script>alert("xss")</script><img src="/storage/materials/editor-images/chart.png" onerror="alert(1)">';
        $clean = \App\Support\RichTextSanitizer::clean($dirty);

        $this->assertStringContainsString('<strong>2<sup>3</sup></strong>', $clean);
        $this->assertStringContainsString('H<sub>2</sub>O', $clean);
        $this->assertStringContainsString('chart.png', $clean);
        $this->assertStringNotContainsString('<script', $clean);
        $this->assertStringNotContainsString('onerror', $clean);

        $this->assertSame('', \App\Support\RichTextSanitizer::clean('<p><br></p>'));
        $this->assertSame('', \App\Support\RichTextSanitizer::clean('<p>&nbsp;   </p>'));
        $this->assertFalse(\App\Support\RichTextSanitizer::hasMeaningfulContent('<p><br></p>'));
        $this->assertTrue(\App\Support\RichTextSanitizer::hasMeaningfulContent('<p><img src="/storage/a.png"></p>'));

        // 2. Uji Wizard Langkah 3 dengan HTML berformat Word & opsi berisi gambar saja
        $subject = CbtSubject::firstOrCreate(
            ['code' => 'WORD-INF'],
            ['name' => 'IPA Editor Word']
        );
        $guru = User::factory()->create([
            'role' => 'guru',
            'email' => 'guru.word.' . uniqid() . '@example.com',
        ]);

        Filament::setCurrentPanel(Filament::getPanel('guru'));
        $this->actingAs($guru);

        $component = \Livewire\Livewire::test(\App\Filament\Resources\CbtQuestionBanks\Pages\CreateCbtQuestionBank::class)
            ->set('bankTitle', 'Bank Soal Editor MS Word')
            ->set('subjectId', $subject->id)
            ->set('grade', 'VIII')
            ->call('goToStep2')
            ->set('pgCount', 2)
            ->set('pgWeight', 5)
            ->call('initializeQuestionsAndGoToStep3')
            ->assertSee('window.CbtTiny', false)
            ->assertSee('superscript subscript', false)
            ->assertDontSee('Gambar / Bagan Soal (Opsional)');

        $bankId = $component->get('bankId');

        // Isi Soal No. 1 dengan format Word + tag script (harus dibersihkan) dan Opsi B berisi gambar saja
        $component
            ->set('activeQuestionText', '<p>Rumus air adalah <strong>H<sub>2</sub>O</strong><script>evil()</script></p>')
            ->set('activeOptions.0.text', '<p>CO<sub>2</sub></p>')
            ->set('activeOptions.1.text', '<p><img src="/storage/materials/editor-images/opsi-b.png" alt="Opsi B"></p>')
            ->call('setCorrectOption', 1)
            ->call('saveAndNextQuestion')
            ->assertSet('activeQuestionIndex', 1);

        // Isi Soal No. 2 dengan HTML kosong TinyMCE (<p><br></p>) -> harus dianggap kosong ('empty')
        $component
            ->set('activeQuestionText', '<p><br></p>')
            ->call('saveCurrentQuestion');

        $q1 = CbtQuestion::where('question_bank_id', $bankId)->where('sort_order', 1)->with('options')->first();
        $q2 = CbtQuestion::where('question_bank_id', $bankId)->where('sort_order', 2)->with('options')->first();

        $this->assertNotNull($q1);
        $this->assertStringContainsString('<strong>H<sub>2</sub>O</strong>', $q1->question_text);
        $this->assertStringNotContainsString('<script', $q1->question_text);
        $this->assertSame('complete', $q1->completionStatus());

        $this->assertNotNull($q2);
        $this->assertSame('', $q2->question_text);
        $this->assertSame('empty', $q2->completionStatus());
    }

    /**
     * Test penghapusan tombol/rute Buat & Edit Pengerjaan Ujian serta kehadiran tombol Export Excel & PDF
     */
    public function test_cbt_student_attempt_create_and_edit_are_disabled_and_export_buttons_visible(): void
    {
        $subject = CbtSubject::firstOrCreate(
            ['code' => 'MON-EXP'],
            ['name' => 'Informatika Monitoring']
        );
        $guru = User::factory()->create([
            'role' => 'guru',
            'email' => 'guru.monitor.' . uniqid() . '@example.com',
        ]);

        $bank = CbtQuestionBank::create([
            'subject_id' => $subject->id,
            'user_id' => $guru->id,
            'title' => 'Bank Monitoring Export',
            'grade' => 'VII',
        ]);

        $exam = CbtExam::create([
            'subject_id' => $subject->id,
            'question_bank_id' => $bank->id,
            'title' => 'Ujian Monitoring 1',
            'exam_type' => 'Kuis',
            'grade' => 'VII',
            'duration_minutes' => 45,
            'start_time' => now()->subHour(),
            'end_time' => now()->addHour(),
            'is_active' => true,
        ]);

        $student = CbtStudent::create([
            'nisn' => '9981' . random_int(100000, 999999),
            'name' => 'Siswa Monitoring Test',
            'grade' => 'VII',
            'classroom' => 'VII-A',
            'is_active' => true,
            'password' => \Illuminate\Support\Facades\Hash::make('test'),
        ]);

        $attempt = CbtStudentAttempt::create([
            'exam_id' => $exam->id,
            'student_id' => $student->id,
            'started_at' => now()->subMinutes(20),
            'submitted_at' => now()->subMinutes(5),
            'status' => 'submitted',
            'violation_count' => 1,
            'score' => 88.0,
        ]);

        Filament::setCurrentPanel(Filament::getPanel('guru'));
        $this->actingAs($guru);

        $this->assertFalse(\App\Filament\Resources\CbtStudentAttempts\CbtStudentAttemptResource::canCreate());
        $this->assertFalse(\App\Filament\Resources\CbtStudentAttempts\CbtStudentAttemptResource::canEdit($attempt));

        // Rute /create tidak lagi tersedia (404/403)
        $createResponse = $this->get('/guru/cbt-student-attempts/create');
        $this->assertContains($createResponse->getStatusCode(), [403, 404]);

        // Halaman daftar Monitoring & Nilai CBT menampilkan tombol Export Excel & Export PDF, bukan Buat Pengerjaan Ujian
        $component = \Livewire\Livewire::test(\App\Filament\Resources\CbtStudentAttempts\Pages\ListCbtStudentAttempts::class)
            ->assertDontSee('Buat Pengerjaan Ujian')
            ->assertActionExists('exportExcel')
            ->assertActionExists('exportPdf');

        $component->callAction('exportExcel', data: [
            'exam_id' => $exam->id,
            'classroom' => 'VII-A',
            'status' => 'all',
            'include_unstarted' => true,
            'sort' => 'name_asc',
        ])->assertRedirect(route('guru.cbt-export.excel', [
            'status' => 'all',
            'sort' => 'name_asc',
            'include_unstarted' => 1,
            'exam_id' => $exam->id,
            'classroom' => 'VII-A',
        ]));
    }

    /**
     * Test Export Nilai CBT Excel (.xlsx), PDF (.pdf), opsi belum mengerjakan, sanitasi formula, dan isolasi keamanan guru
     */
    public function test_cbt_score_export_excel_and_pdf_with_stats_unstarted_and_security_isolation(): void
    {
        $subject = CbtSubject::firstOrCreate(
            ['code' => 'EXP-VAL'],
            ['name' => 'Matematika Export']
        );

        $guruA = User::factory()->create([
            'role' => 'guru',
            'name' => 'Ahmad Nursyifa, S.Kom.',
            'nip' => '199101012022011001',
            'email' => 'guru.export.a.' . uniqid() . '@example.com',
        ]);
        $guruB = User::factory()->create([
            'role' => 'guru',
            'email' => 'guru.export.b.' . uniqid() . '@example.com',
        ]);
        $admin = User::factory()->create([
            'role' => 'admin',
            'email' => 'admin.export.' . uniqid() . '@example.com',
        ]);

        $uniqueClass = 'VII-EXP' . random_int(10, 99);

        \App\Models\CbtTeacherClassroom::create([
            'user_id' => $guruA->id,
            'idp_school_class_id' => random_int(10000, 99999),
            'grade' => 'VII',
            'classroom' => $uniqueClass,
            'subject_name' => 'Matematika Export',
            'academic_year_label' => 'TA 2026/2027',
            'synced_at' => now(),
        ]);

        $bankA = CbtQuestionBank::create([
            'subject_id' => $subject->id,
            'user_id' => $guruA->id,
            'title' => 'Bank Soal Export A',
            'grade' => 'VII',
        ]);

        $examA = CbtExam::create([
            'subject_id' => $subject->id,
            'question_bank_id' => $bankA->id,
            'title' => 'Ujian BAB 1 Export',
            'exam_type' => 'Kuis',
            'grade' => 'VII',
            'duration_minutes' => 60,
            'start_time' => now()->subHours(2),
            'end_time' => now()->addHours(2),
            'is_active' => true,
        ]);

        CbtExamSession::create([
            'exam_id' => $examA->id,
            'name' => 'Sesi Kelas ' . $uniqueClass,
            'classroom' => $uniqueClass,
            'token' => 'EXP' . random_int(100, 999),
            'proctor_pin' => '1234',
            'is_active' => true,
        ]);

        $studentDone1 = CbtStudent::create([
            'nisn' => '9971' . random_int(100000, 999999),
            'name' => 'AKBAR NURDAFFA PRATAMA',
            'grade' => 'VII',
            'classroom' => $uniqueClass,
            'is_active' => true,
            'password' => \Illuminate\Support\Facades\Hash::make('test'),
        ]);

        $studentFormula = CbtStudent::create([
            'nisn' => '9972' . random_int(100000, 999999),
            'name' => '=SUM(A1:A5)',
            'grade' => 'VII',
            'classroom' => $uniqueClass,
            'is_active' => true,
            'password' => \Illuminate\Support\Facades\Hash::make('test'),
        ]);

        $studentNotStarted = CbtStudent::create([
            'nisn' => '9973' . random_int(100000, 999999),
            'name' => 'CITRA BELUM MULAI',
            'grade' => 'VII',
            'classroom' => $uniqueClass,
            'is_active' => true,
            'password' => \Illuminate\Support\Facades\Hash::make('test'),
        ]);

        CbtStudentAttempt::create([
            'exam_id' => $examA->id,
            'student_id' => $studentDone1->id,
            'started_at' => now()->subMinutes(40),
            'submitted_at' => now()->subMinutes(10),
            'status' => 'submitted',
            'violation_count' => 2,
            'score' => 85.5,
        ]);

        CbtStudentAttempt::create([
            'exam_id' => $examA->id,
            'student_id' => $studentFormula->id,
            'started_at' => now()->subMinutes(35),
            'submitted_at' => now()->subMinutes(12),
            'status' => 'submitted',
            'violation_count' => 0,
            'score' => 64.5,
        ]);

        // 1. Keamanan: Tamu, Admin, dan Guru lain (Anti-IDOR) harus ditolak
        $this->get(route('guru.cbt-export.excel', ['exam_id' => $examA->id]))
            ->assertRedirect();

        $this->actingAs($admin)
            ->get(route('guru.cbt-export.excel', ['exam_id' => $examA->id]))
            ->assertStatus(403);

        $this->actingAs($admin)
            ->get(route('guru.cbt-export.pdf', ['exam_id' => $examA->id]))
            ->assertStatus(403);

        $this->actingAs($guruB)
            ->get(route('guru.cbt-export.excel', ['exam_id' => $examA->id]))
            ->assertStatus(403);

        $this->actingAs($guruB)
            ->get(route('guru.cbt-export.pdf', ['exam_id' => $examA->id]))
            ->assertStatus(403);

        // 2. Uji Export Excel (.xlsx) oleh Guru A dengan include_unstarted=1
        $excelResponse = $this->actingAs($guruA)->get(route('guru.cbt-export.excel', [
            'exam_id' => $examA->id,
            'classroom' => $uniqueClass,
            'status' => 'all',
            'include_unstarted' => 1,
            'sort' => 'name_asc',
        ]));

        $excelResponse->assertStatus(200);
        $this->assertStringContainsString(
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            (string) $excelResponse->headers->get('Content-Type')
        );
        $this->assertStringContainsString('.xlsx', (string) $excelResponse->headers->get('Content-Disposition'));

        // Verifikasi isi file .xlsx asli menggunakan OpenSpout Reader
        $binaryResponse = $excelResponse->baseResponse;
        $this->assertInstanceOf(\Symfony\Component\HttpFoundation\BinaryFileResponse::class, $binaryResponse);
        $xlsxPath = $binaryResponse->getFile()->getPathname();
        $this->assertFileExists($xlsxPath);

        $reader = new \OpenSpout\Reader\XLSX\Reader();
        $reader->open($xlsxPath);
        $allCells = [];
        foreach ($reader->getSheetIterator() as $sheet) {
            foreach ($sheet->getRowIterator() as $row) {
                $allCells[] = $row->toArray();
            }
        }
        $reader->close();
        @unlink($xlsxPath);

        $flattened = collect($allCells)->flatten()->map(fn ($v) => (string) $v)->all();
        $this->assertContains('AKBAR NURDAFFA PRATAMA', $flattened);
        $this->assertContains("'=SUM(A1:A5)", $flattened); // Terproteksi dari formula injection
        $this->assertNotContains('=SUM(A1:A5)', $flattened);
        $this->assertContains('CITRA BELUM MULAI', $flattened);
        $this->assertContains('Belum Mulai', $flattened);
        $this->assertContains('75', $flattened); // Rata-rata (85.5 + 64.5) / 2 = 75

        // 3. Uji Export PDF (.pdf) berkop resmi oleh Guru A
        $pdfResponse = $this->actingAs($guruA)->get(route('guru.cbt-export.pdf', [
            'exam_id' => $examA->id,
            'classroom' => $uniqueClass,
            'status' => 'all',
            'include_unstarted' => 1,
            'sort' => 'score_desc',
        ]));

        $pdfResponse->assertStatus(200);
        $this->assertSame('application/pdf', (string) $pdfResponse->headers->get('Content-Type'));
        $this->assertStringContainsString('.pdf', (string) $pdfResponse->headers->get('Content-Disposition'));

        $pdfBytes = (string) $pdfResponse->getContent();
        $this->assertStringStartsWith('%PDF-', $pdfBytes);
        $this->assertGreaterThan(1000, strlen($pdfBytes));
    }

    /**
     * Test perbaikan bug gambar soal/opsi tidak tampil (normalisasi URL relatif TinyMCE & root-relative /storage)
     * serta ketersediaan fitur Lightbox Perbesar Gambar & Zoom In/Out di ruang ujian siswa
     */
    public function test_cbt_uploaded_images_normalize_relative_urls_and_room_renders_zoom_lightbox(): void
    {
        // 1. Endpoint upload gambar TinyMCE wajib mengembalikan URL root-relative "/storage/..."
        \Illuminate\Support\Facades\Storage::fake('public');
        $guru = User::factory()->create([
            'role' => 'guru',
            'email' => 'guru.imgzoom.' . uniqid() . '@example.com',
        ]);

        $uploadRes = $this->actingAs($guru)->postJson('/admin/upload-editor-image', [
            'file' => \Illuminate\Http\UploadedFile::fake()->image('grafik-soal.png', 400, 300),
        ]);
        $uploadRes->assertStatus(200);
        $uploadedLocation = (string) $uploadRes->json('location');
        $this->assertStringStartsWith('/storage/materials/editor-images/', $uploadedLocation);

        // 2. RichTextSanitizer otomatis memperbaiki path relatif TinyMCE (../../storage/...) & localhost
        //    sementara tetap memblokir path traversal non-storage dan javascript:
        $cases = [
            '<p><img src="../../storage/materials/editor-images/grafik.png" alt="Grafik"></p>' => '/storage/materials/editor-images/grafik.png',
            '<p><img src="../../../storage/materials/editor-images/opsi.png" alt="Opsi"></p>' => '/storage/materials/editor-images/opsi.png',
            '<p><img src="storage/materials/editor-images/bagan.png" alt="Bagan"></p>' => '/storage/materials/editor-images/bagan.png',
            '<p><img src="http://127.0.0.1:8000/storage/materials/editor-images/local.png" alt="Lokal"></p>' => '/storage/materials/editor-images/local.png',
        ];
        foreach ($cases as $rawHtml => $expectedSrc) {
            $cleaned = \App\Support\RichTextSanitizer::clean($rawHtml);
            $this->assertStringContainsString('src="' . $expectedSrc . '"', $cleaned);
            $this->assertTrue(\App\Support\RichTextSanitizer::hasMeaningfulContent($cleaned));
        }

        $unsafePath = \App\Support\RichTextSanitizer::clean('<p>A <img src="../../etc/passwd"> <img src="javascript:alert(1)"></p>');
        $this->assertStringNotContainsString('etc/passwd', $unsafePath);
        $this->assertStringNotContainsString('javascript:', $unsafePath);

        // 3. Wizard Bank Soal mematikan relative_urls TinyMCE agar gambar tidak lagi dikonversi ke ../../storage/...
        $subject = CbtSubject::firstOrCreate(
            ['code' => 'IMG-ZOOM'],
            ['name' => 'IPA Gambar & Zoom']
        );
        Filament::setCurrentPanel(Filament::getPanel('guru'));
        \Livewire\Livewire::test(\App\Filament\Resources\CbtQuestionBanks\Pages\CreateCbtQuestionBank::class)
            ->assertSee('relative_urls: false', false)
            ->assertSee('convert_urls: false', false);

        // 4. Ruang ujian siswa (/cbt/exam/{id}/room) merender gambar soal & opsi dengan URL /storage/... yang valid
        //    serta memuat Lightbox Perbesar & Zoom In/Out
        $bank = CbtQuestionBank::create([
            'subject_id' => $subject->id,
            'user_id' => $guru->id,
            'title' => 'Bank Gambar & Zoom',
            'grade' => 'VII',
        ]);

        $question = CbtQuestion::create([
            'question_bank_id' => $bank->id,
            'sort_order' => 1,
            'type' => 'pilihan_ganda',
            'question_text' => '<p>Perhatikan gambar berikut:</p><p><img src="../../../storage/materials/editor-images/grafik-soal.png" alt="Grafik"></p>',
            'question_image' => 'cbt-soal/lampiran-lama.png',
            'score_weight' => 10,
        ]);

        \App\Models\CbtQuestionOption::create([
            'question_id' => $question->id,
            'option_label' => 'A',
            'option_text' => '<p><img src="../../storage/materials/editor-images/opsi-a.png" alt="Opsi A"></p>',
            'is_correct' => true,
        ]);

        $exam = CbtExam::create([
            'subject_id' => $subject->id,
            'question_bank_id' => $bank->id,
            'title' => 'Ujian Gambar Zoom',
            'exam_type' => 'Kuis',
            'grade' => 'VII',
            'duration_minutes' => 45,
            'start_time' => now()->subHour(),
            'end_time' => now()->addHour(),
            'is_active' => true,
        ]);

        $student = CbtStudent::create([
            'nisn' => '9961' . random_int(100000, 999999),
            'name' => 'Siswa Uji Gambar Zoom',
            'grade' => 'VII',
            'classroom' => 'VII-A',
            'is_active' => true,
            'password' => \Illuminate\Support\Facades\Hash::make('test'),
        ]);

        CbtStudentAttempt::create([
            'exam_id' => $exam->id,
            'student_id' => $student->id,
            'started_at' => now(),
            'remaining_seconds' => 2700,
            'status' => 'in_progress',
        ]);

        $roomRes = $this->withSession(['cbt_student_id' => $student->id])
            ->get(route('cbt.room', $exam->id));

        $roomRes->assertStatus(200);
        // JSON payload meng-escape '/' menjadi '\/'
        $roomRes->assertSee('\/storage\/materials\/editor-images\/grafik-soal.png', false);
        $roomRes->assertSee('\/storage\/materials\/editor-images\/opsi-a.png', false);
        $roomRes->assertSee('\/storage\/cbt-soal\/lampiran-lama.png', false);
        $roomRes->assertSee('imageLightboxModal', false);
        $roomRes->assertSee('lightboxZoomIn()', false);
        $roomRes->assertSee('lightboxZoomOut()', false);
        $roomRes->assertSee('lightboxResetZoom()', false);
        $roomRes->assertSee('enhanceZoomableImages', false);
    }
}
