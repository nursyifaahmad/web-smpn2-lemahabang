<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('school_profiles', function (Blueprint $table) {
            $table->string('hero_image')->nullable()->after('accreditation');
            $table->string('hero_badge_1_title')->nullable()->default('Prestasi Juara')->after('hero_image');
            $table->string('hero_badge_1_subtitle')->nullable()->default('Akademik & Seni')->after('hero_badge_1_title');
            $table->string('hero_badge_2_title')->nullable()->default('Eco School')->after('hero_badge_1_subtitle');
            $table->string('hero_badge_2_subtitle')->nullable()->default('Budaya Peduli Sampah')->after('hero_badge_2_title');
        });
    }

    public function down(): void
    {
        Schema::table('school_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'hero_image',
                'hero_badge_1_title',
                'hero_badge_1_subtitle',
                'hero_badge_2_title',
                'hero_badge_2_subtitle',
            ]);
        });
    }
};
