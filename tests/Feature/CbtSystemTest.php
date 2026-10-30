<?php

namespace Tests\Feature;

use App\Models\CbtExam;
use App\Models\CbtExamSession;
use App\Models\CbtQuestion;
use App\Models\CbtStudent;
use App\Models\CbtStudentAnswer;
use App\Models\CbtStudentAttempt;
use Database\Seeders\CbtDemoSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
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
     * Test Siswa Login ke Portal CBT
     */
    public function test_student_can_login_with_valid_nisn_and_password(): void
    {
        $response = $this->post(route('cbt.login.post'), [
            'nisn' => '0081234001',
            'password' => '123456',
        ]);

        $response->assertRedirect(route('cbt.dashboard'));
        $this->assertEquals('0081234001', session('cbt_student_nisn'));
    }

    public function test_student_login_fails_with_invalid_credentials(): void
    {
        $response = $this->post(route('cbt.login.post'), [
            'nisn' => '0081234001',
            'password' => 'wrongpassword',
        ]);

        $response->assertSessionHas('error');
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

        // Jawab semua 5 soal dengan benar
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
     * Test Setiap Guru Hanya Bisa Mengakses Bank Soal Miliknya Sendiri di Panel
     */
    public function test_guru_can_only_see_their_own_question_banks_in_filament(): void
    {
        $subject = \App\Models\CbtSubject::first();

        // 1. Buat Guru A dan Guru B
        $guruA = \App\Models\User::factory()->create([
            'role' => 'guru',
            'email' => 'guruA_' . uniqid() . '@example.com',
        ]);
        $guruB = \App\Models\User::factory()->create([
            'role' => 'guru',
            'email' => 'guruB_' . uniqid() . '@example.com',
        ]);

        // 2. Buat Bank Soal A milik Guru A dan Bank Soal B milik Guru B
        $bankA = \App\Models\CbtQuestionBank::create([
            'subject_id' => $subject->id,
            'user_id' => $guruA->id,
            'title' => 'Bank Soal Guru A',
            'grade' => 'VII',
        ]);

        $bankB = \App\Models\CbtQuestionBank::create([
            'subject_id' => $subject->id,
            'user_id' => $guruB->id,
            'title' => 'Bank Soal Guru B',
            'grade' => 'VIII',
        ]);

        // 3. Login sebagai Guru A
        $this->actingAs($guruA);
        $queryGuruA = \App\Filament\Resources\CbtQuestionBanks\CbtQuestionBankResource::getEloquentQuery();
        $this->assertTrue($queryGuruA->where('id', $bankA->id)->exists());
        $this->assertFalse($queryGuruA->where('id', $bankB->id)->exists());

        // 4. Login sebagai Guru B
        $this->actingAs($guruB);
        $queryGuruB = \App\Filament\Resources\CbtQuestionBanks\CbtQuestionBankResource::getEloquentQuery();
        $this->assertTrue($queryGuruB->where('id', $bankB->id)->exists());
        $this->assertFalse($queryGuruB->where('id', $bankA->id)->exists());
    }
}

