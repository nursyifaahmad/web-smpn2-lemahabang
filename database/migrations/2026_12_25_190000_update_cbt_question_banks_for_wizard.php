<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cbt_question_banks', function (Blueprint $table) {
            $table->string('question_mode', 20)->default('pilihan_ganda')->after('grade');
        });

        Schema::table('cbt_questions', function (Blueprint $table) {
            $table->decimal('score_weight', 6, 2)->default(2.00)->change();
        });
    }

    public function down(): void
    {
        Schema::table('cbt_questions', function (Blueprint $table) {
            $table->integer('score_weight')->default(1)->change();
        });

        Schema::table('cbt_question_banks', function (Blueprint $table) {
            $table->dropColumn('question_mode');
        });
    }
};
