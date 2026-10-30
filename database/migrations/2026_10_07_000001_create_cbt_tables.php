<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Mata Pelajaran CBT
        Schema::create('cbt_subjects', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code', 20)->unique();
            $table->timestamps();
        });

        // 2. Bank Soal
        Schema::create('cbt_question_banks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subject_id')->constrained('cbt_subjects')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->enum('grade', ['VII', 'VIII', 'IX', 'Semua Kelas'])->default('Semua Kelas');
            $table->text('description')->nullable();
            $table->integer('total_questions')->default(0);
            $table->timestamps();
        });

        // 3. Butir Soal
        Schema::create('cbt_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_bank_id')->constrained('cbt_question_banks')->cascadeOnDelete();
            $table->longText('question_text');
            $table->string('question_image')->nullable();
            $table->enum('type', ['pilihan_ganda', 'uraian'])->default('pilihan_ganda');
            $table->integer('score_weight')->default(1);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // 4. Opsi Pilihan Jawaban
        Schema::create('cbt_question_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_id')->constrained('cbt_questions')->cascadeOnDelete();
            $table->string('option_label', 10); // A, B, C, D, E
            $table->text('option_text');
            $table->string('option_image')->nullable();
            $table->boolean('is_correct')->default(false);
            $table->timestamps();
        });

        // 5. Paket Ujian (Exam)
        Schema::create('cbt_exams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subject_id')->constrained('cbt_subjects')->cascadeOnDelete();
            $table->foreignId('question_bank_id')->constrained('cbt_question_banks')->cascadeOnDelete();
            $table->string('title');
            $table->enum('exam_type', ['UTS', 'UAS', 'Kuis', 'TryOut'])->default('UTS');
            $table->enum('grade', ['VII', 'VIII', 'IX', 'Semua Kelas'])->default('Semua Kelas');
            $table->integer('duration_minutes')->default(90);
            $table->dateTime('start_time');
            $table->dateTime('end_time');
            $table->boolean('randomize_questions')->default(true);
            $table->boolean('randomize_options')->default(true);
            $table->integer('max_violations')->default(3);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 6. Data Master Siswa CBT
        Schema::create('cbt_students', function (Blueprint $table) {
            $table->id();
            $table->string('nisn', 20)->unique();
            $table->string('name');
            $table->enum('grade', ['VII', 'VIII', 'IX'])->default('VII');
            $table->string('classroom', 20); // 7A, 7B, 8A, dst.
            $table->string('exam_room', 50)->default('Ruang 01');
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();

            $table->index(['grade', 'classroom']);
            $table->index('exam_room');
        });

        // 7. Sesi Ujian & Token Pengawas
        Schema::create('cbt_exam_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained('cbt_exams')->cascadeOnDelete();
            $table->string('session_name', 100)->default('Sesi Utama');
            $table->string('classroom', 20)->nullable(); // Filter kelas jika ada
            $table->string('exam_room', 50)->nullable(); // Filter ruang jika ada
            $table->string('token', 10);
            $table->string('supervisor_pin', 10)->default('1234'); // PIN Pengawas untuk buka kunci siswa
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('token');
        });

        // 8. Pengerjaan Siswa (Student Attempts)
        Schema::create('cbt_student_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained('cbt_exams')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('cbt_students')->cascadeOnDelete();
            $table->foreignId('session_id')->nullable()->constrained('cbt_exam_sessions')->nullOnDelete();
            $table->dateTime('started_at')->nullable();
            $table->dateTime('submitted_at')->nullable();
            $table->integer('remaining_seconds')->nullable();
            $table->integer('violation_count')->default(0);
            $table->boolean('is_locked')->default(false);
            $table->string('lock_reason')->nullable();
            $table->decimal('score', 5, 2)->default(0);
            $table->enum('status', ['not_started', 'in_progress', 'locked', 'submitted'])->default('not_started');
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();

            $table->unique(['exam_id', 'student_id']);
            $table->index(['exam_id', 'status']);
        });

        // 9. Jawaban Siswa (Student Answers - Atomic Upsert Optimization)
        Schema::create('cbt_student_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attempt_id')->constrained('cbt_student_attempts')->cascadeOnDelete();
            $table->foreignId('question_id')->constrained('cbt_questions')->cascadeOnDelete();
            $table->foreignId('selected_option_id')->nullable()->constrained('cbt_question_options')->nullOnDelete();
            $table->text('essay_answer')->nullable();
            $table->boolean('is_correct')->default(false);
            $table->decimal('score', 5, 2)->default(0);
            $table->boolean('is_doubtful')->default(false); // Ragu-ragu
            $table->timestamps();

            // Kunci utama agar upsert cepat (< 3ms) saat 1.000 siswa klik jawaban
            $table->unique(['attempt_id', 'question_id']);
        });

        // 10. Log Pelanggaran Siswa (Audit Trail Anti-Kecurangan)
        Schema::create('cbt_violations_log', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attempt_id')->constrained('cbt_student_attempts')->cascadeOnDelete();
            $table->string('violation_type', 50); // tab_switch, window_blur, fullscreen_exit
            $table->text('description')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index('attempt_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cbt_violations_log');
        Schema::dropIfExists('cbt_student_answers');
        Schema::dropIfExists('cbt_student_attempts');
        Schema::dropIfExists('cbt_exam_sessions');
        Schema::dropIfExists('cbt_students');
        Schema::dropIfExists('cbt_exams');
        Schema::dropIfExists('cbt_question_options');
        Schema::dropIfExists('cbt_questions');
        Schema::dropIfExists('cbt_question_banks');
        Schema::dropIfExists('cbt_subjects');
    }
};
