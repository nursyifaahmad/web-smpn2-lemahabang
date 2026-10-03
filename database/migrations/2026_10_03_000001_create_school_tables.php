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
        // 1. Profil & Pengaturan Sekolah
        Schema::create('school_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('school_name')->default('SMP Negeri 2 Lemahabang');
            $table->string('npsn')->default('20214811');
            $table->string('accreditation')->default('A');
            $table->string('welcome_title')->default('Selamat Datang di Official Website SMPN 2 Lemahabang');
            $table->text('welcome_message')->nullable();
            $table->string('headmaster_name')->default('Teti Kusmiyati, S.Pd., M.M.');
            $table->string('headmaster_photo')->nullable();
            $table->longText('headmaster_bio')->nullable();
            $table->text('vision')->nullable();
            $table->longText('mission')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->text('maps_embed')->nullable();
            $table->string('facebook_url')->nullable();
            $table->string('instagram_url')->nullable();
            $table->string('youtube_url')->nullable();
            $table->timestamps();
        });

        // 2. Data Guru & Staf TU
        Schema::create('teachers_and_staff', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('nip_nuptk')->nullable();
            $table->enum('type', ['guru', 'staf_tu'])->default('guru');
            $table->string('role_title')->default('Guru');
            $table->string('subject')->nullable();
            $table->string('photo')->nullable();
            $table->string('facebook')->nullable();
            $table->string('instagram')->nullable();
            $table->string('whatsapp')->nullable();
            $table->string('tiktok')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // 3. Berita & Pengumuman
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->enum('category', ['berita', 'pengumuman', 'artikel'])->default('berita');
            $table->longText('content');
            $table->string('thumbnail')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        // 4. Portal Akademik (Materi Ajar & Unduh PDF)
        Schema::create('academic_materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('subject');
            $table->enum('grade', ['VII', 'VIII', 'IX', 'Semua Kelas'])->default('Semua Kelas');
            $table->longText('description')->nullable();
            $table->string('pdf_file')->nullable();
            $table->integer('download_count')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        // 5. Prestasi
        Schema::create('achievements', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('winner_name');
            $table->enum('level', ['Kecamatan', 'Kabupaten', 'Provinsi', 'Nasional', 'Internasional'])->default('Kabupaten');
            $table->string('year', 4);
            $table->string('photo')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // 6. Fasilitas
        Schema::create('facilities', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description');
            $table->string('photo')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // 7. Ekstrakurikuler
        Schema::create('extracurriculars', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description');
            $table->string('logo')->nullable();
            $table->string('photo')->nullable();
            $table->timestamps();
        });

        // 8. Galeri Foto & Video
        Schema::create('galleries', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->enum('type', ['foto', 'video'])->default('foto');
            $table->string('media_file_or_url');
            $table->date('event_date')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // 9. Informasi SPMB / PPDB
        Schema::create('spmb_infos', function (Blueprint $table) {
            $table->id();
            $table->string('academic_year')->default('2025/2026');
            $table->string('title')->default('Penerimaan Murid Baru (SPMB) SMPN 2 Lemahabang');
            $table->longText('requirements')->nullable();
            $table->longText('schedule_timeline')->nullable();
            $table->longText('registration_flow')->nullable();
            $table->string('brochure_file')->nullable();
            $table->string('contact_person')->nullable();
            $table->string('external_registration_url')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('spmb_infos');
        Schema::dropIfExists('galleries');
        Schema::dropIfExists('extracurriculars');
        Schema::dropIfExists('facilities');
        Schema::dropIfExists('achievements');
        Schema::dropIfExists('academic_materials');
        Schema::dropIfExists('posts');
        Schema::dropIfExists('teachers_and_staff');
        Schema::dropIfExists('school_profiles');
    }
};
