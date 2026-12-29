<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('school_profiles', function (Blueprint $table) {
            $table->string('stat_4_title', 100)->nullable()->after('stat_3_subtitle');
            $table->string('stat_4_subtitle', 120)->nullable()->default('Tenaga Kependidikan')->after('stat_4_title');
        });

        DB::table('school_profiles')
            ->where('stat_2_subtitle', 'Pendidik & Staf Ahli')
            ->update(['stat_2_subtitle' => 'Tenaga Pendidik']);

        DB::table('school_profiles')
            ->whereNull('stat_4_subtitle')
            ->update(['stat_4_subtitle' => 'Tenaga Kependidikan']);
    }

    public function down(): void
    {
        DB::table('school_profiles')
            ->where('stat_2_subtitle', 'Tenaga Pendidik')
            ->update(['stat_2_subtitle' => 'Pendidik & Staf Ahli']);

        Schema::table('school_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'stat_4_title',
                'stat_4_subtitle',
            ]);
        });
    }
};
