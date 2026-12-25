<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cbt_subjects', function (Blueprint $table) {
            $table->unsignedBigInteger('idp_subject_id')->nullable()->unique()->after('id');
        });

        Schema::table('cbt_students', function (Blueprint $table) {
            $table->unsignedBigInteger('idp_student_id')->nullable()->unique()->after('id');
            $table->unsignedBigInteger('idp_school_class_id')->nullable()->index()->after('idp_student_id');
            $table->string('nisn', 40)->change();
            $table->string('raw_nis_nisn', 60)->nullable()->after('nisn');
            $table->string('classroom', 60)->change();
            $table->boolean('is_active')->default(true)->after('exam_room');
            $table->timestamp('synced_at')->nullable()->after('is_active');
            $table->string('password')->nullable()->change();
        });

        Schema::table('cbt_exam_sessions', function (Blueprint $table) {
            $table->string('classroom', 60)->nullable()->change();
        });

        Schema::create('cbt_teacher_classrooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedBigInteger('idp_school_class_id');
            $table->string('grade', 20)->default('VII');
            $table->string('classroom', 60);
            $table->unsignedBigInteger('idp_subject_id')->nullable();
            $table->string('subject_name', 120)->nullable();
            $table->string('academic_year_label', 100)->nullable();
            $table->timestamp('synced_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'idp_school_class_id']);
            $table->index(['user_id', 'classroom']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cbt_teacher_classrooms');

        Schema::table('cbt_exam_sessions', function (Blueprint $table) {
            $table->string('classroom', 20)->nullable()->change();
        });

        Schema::table('cbt_students', function (Blueprint $table) {
            $table->dropUnique(['idp_student_id']);
            $table->dropIndex(['idp_school_class_id']);
            $table->dropColumn([
                'idp_student_id',
                'idp_school_class_id',
                'raw_nis_nisn',
                'is_active',
                'synced_at',
            ]);
            $table->string('nisn', 20)->change();
            $table->string('classroom', 20)->change();
            $table->string('password')->nullable(false)->change();
        });

        Schema::table('cbt_subjects', function (Blueprint $table) {
            $table->dropUnique(['idp_subject_id']);
            $table->dropColumn('idp_subject_id');
        });
    }
};
