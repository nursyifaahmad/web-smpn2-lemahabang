<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_enabled')->default(false);
            $table->string('provider', 40)->default('gemini');
            $table->string('model', 100)->default('gemini-2.5-flash');
            $table->text('api_key')->nullable();
            $table->string('base_url', 255)->nullable();
            $table->unsignedInteger('daily_quota_per_teacher')->default(15);
            $table->unsignedInteger('max_questions_per_request')->default(40);
            $table->unsignedInteger('timeout_seconds')->default(90);
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('cbt_ai_generation_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('question_bank_id')->nullable()->constrained('cbt_question_banks')->nullOnDelete();
            $table->string('provider', 40)->default('gemini');
            $table->string('model', 100)->nullable();
            $table->string('source_type', 30)->default('topic');
            $table->string('mode', 30)->default('generate_bank');
            $table->unsignedSmallInteger('requested_count')->default(0);
            $table->unsignedSmallInteger('generated_count')->default(0);
            $table->string('status', 20)->default('success');
            $table->text('error_message')->nullable();
            $table->unsignedInteger('duration_ms')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status', 'created_at'], 'idx_cbt_ai_logs_user_status_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cbt_ai_generation_logs');
        Schema::dropIfExists('ai_settings');
    }
};
