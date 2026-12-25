<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('school_profiles', function (Blueprint $table) {
            $table->string('stat_1_title', 100)->nullable()->after('hero_badge_2_subtitle');
            $table->string('stat_1_subtitle', 120)->nullable()->default('BAN-S/M Unggul')->after('stat_1_title');
            $table->string('stat_2_title', 100)->nullable()->after('stat_1_subtitle');
            $table->string('stat_2_subtitle', 120)->nullable()->default('Pendidik & Staf Ahli')->after('stat_2_title');
            $table->string('stat_3_title', 100)->nullable()->default('Adiwiyata')->after('stat_2_subtitle');
            $table->string('stat_3_subtitle', 120)->nullable()->default('Sekolah Asri & Hijau')->after('stat_3_title');
        });
    }

    public function down(): void
    {
        Schema::table('school_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'stat_1_title',
                'stat_1_subtitle',
                'stat_2_title',
                'stat_2_subtitle',
                'stat_3_title',
                'stat_3_subtitle',
            ]);
        });
    }
};
