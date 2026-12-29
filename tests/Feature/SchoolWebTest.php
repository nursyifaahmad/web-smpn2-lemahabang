<?php

namespace Tests\Feature;

use App\Models\AcademicMaterial;
use App\Models\Headmaster;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchoolWebTest extends TestCase
{
    public function test_home_page_renders_successfully(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('SMPN 2 LEMAHABANG');
        $response->assertSee('SMP Negeri 2 Lemahabang');
        $response->assertSee('Cipeujeuh Kulon, Lemahabang, Cirebon');
        $response->assertDontSee('Sindanglaut, Lemahabang, Cirebon');
        $response->assertDontSee('Prestasi Juara');
        $response->assertDontSee('Eco School');
        $response->assertDontSee('hero-highlight-card');
        $response->assertDontSee('bottom-0 start-0 translate-middle-y');
        $response->assertSee('Arsip Berita Lengkap');
        $response->assertSee('>Portal<', false);
        $response->assertSee('Admin (Web Utama)');
        $response->assertSee('>PINTAR<', false);
        $response->assertSee('>CBT<', false);
        $response->assertDontSee('Portal Akademik');
        $response->assertSee('portalGuruModal');
        $response->assertSee('Login Portal Web Utama');
        $response->assertSee('href="' . url('/guru/login') . '"', false);
        $response->assertSee('Login Portal Web Administrasi');
    }

    public function test_profile_subpages_render_successfully(): void
    {
        $this->get('/profil/kepala-sekolah')
            ->assertStatus(200)
            ->assertSee('Kepala Sekolah SMPN 2 Lemahabang');

        $this->get('/profil/visi-misi')
            ->assertStatus(200)
            ->assertSee('VISI SEKOLAH');

        $this->get('/profil/guru')
            ->assertStatus(200)
            ->assertSee('Tenaga Pendidik');

        $this->get('/profil/staf-tu')
            ->assertStatus(200)
            ->assertSee('Staf Tata Usaha');
    }

    public function test_headmaster_history_and_filament_management(): void
    {
        // 1. Public page renders current headmaster and history with aligned biodata and quote
        $response = $this->get('/profil/kepala-sekolah');
        $response->assertStatus(200);
        $response->assertSee('Sedang Menjabat Saat Ini');
        $response->assertSee('Linimasa Kepemimpinan');
        $response->assertSee('Perintis');
        $response->assertSee('biodata-table');
        $response->assertSee('Pesan & Visi Kepemimpinan', false);

        // 2. Filament admin resource can access headmasters list and edit form
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin);

        $filamentResponse = $this->get('/admin/headmasters');
        $filamentResponse->assertStatus(200);
        $filamentResponse->assertSee('Kepala Sekolah (Masa ke Masa)');

        $currentHeadmaster = Headmaster::current()->first();
        if ($currentHeadmaster) {
            $editResponse = $this->get("/admin/headmasters/{$currentHeadmaster->id}/edit");
            $editResponse->assertStatus(200);
            $editResponse->assertSee('Identitas & Biodata Resmi Kepala Sekolah');
            $editResponse->assertSee('Quotes & Pesan Inspiratif Kepala Sekolah');
        }
    }

    public function test_akademik_materials_and_detail(): void
    {
        $response = $this->get('/akademik');
        $response->assertStatus(200);
        $response->assertSee('PINTAR');
        $response->assertSee('Pusat Informasi Tugas dan Materi Ajar');

        $material = AcademicMaterial::published()->first();
        if ($material) {
            $this->get('/akademik/' . $material->slug)
                ->assertStatus(200)
                ->assertSee($material->title)
                ->assertSee('Lihat PDF')
                ->assertSee('Unduh PDF')
                ->assertSee('.btn.btn-light.text-primary:hover', false)
                ->assertDontSee('btn-lg rounded-pill px-4 fw-bold text-nowrap');
        }
    }

    public function test_spmb_page_renders_successfully(): void
    {
        $this->get('/spmb')
            ->assertStatus(200)
            ->assertSee('SPMB')
            ->assertSee('<span class="text-nowrap">(SPMB/PPDB)</span>', false);
    }

    public function test_berita_and_post_detail(): void
    {
        $this->get('/berita')
            ->assertStatus(200)
            ->assertSee('Berita & Pengumuman Sekolah');

        $post = Post::published()->first();
        if ($post) {
            $this->get('/berita/' . $post->slug)
                ->assertStatus(200)
                ->assertSee($post->title);
        }
    }

    public function test_facilities_extracurriculars_achievements_gallery_contact(): void
    {
        $this->get('/fasilitas')->assertStatus(200)->assertSee('Fasilitas Sekolah');
        $this->get('/ekstrakurikuler')->assertStatus(200)->assertSee('Ekstrakurikuler');
        $this->get('/prestasi')->assertStatus(200)->assertSee('Prestasi');
        $this->get('/galeri')->assertStatus(200)->assertSee('Galeri');
        $this->get('/kontak')
            ->assertStatus(200)
            ->assertSee('Kontak & Lokasi')
            ->assertSee('info@smpn2lemahabang.sch.id')
            ->assertDontSee('smpn02la@gmail.com');
    }

    public function test_filament_admin_login_is_accessible(): void
    {
        $adminPanel = \Filament\Facades\Filament::getPanel('admin');
        $guruPanel = \Filament\Facades\Filament::getPanel('guru');

        $this->assertSame(\Filament\Enums\ThemeMode::Light, $adminPanel->getDefaultThemeMode());
        $this->assertTrue($adminPanel->hasDarkMode());
        $this->assertSame(\Filament\Enums\ThemeMode::Light, $guruPanel->getDefaultThemeMode());
        $this->assertTrue($guruPanel->hasDarkMode());

        $response = $this->get('/admin/login');
        $response->assertStatus(200);
        $response->assertSee('--default-theme-mode: light;', false);
        $response->assertSee('smpn2_default_light_v1', false);

        $admin = User::where('role', 'admin')->first();
        if ($admin) {
            $this->actingAs($admin)
                ->get('/admin')
                ->assertStatus(200)
                ->assertSee('Aktifkan Tema Terang')
                ->assertSee('Aktifkan Tema Gelap');
        }
    }

    public function test_academic_material_create_page_renders_tinyeditor(): void
    {
        // Portal Admin tidak lagi memiliki menu Akademik & Pembelajaran maupun rute /admin/academic-materials*
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin);

        $this->get('/admin')
            ->assertStatus(200)
            ->assertDontSee('Akademik &amp; Pembelajaran', false)
            ->assertDontSee('Akademik & Pembelajaran')
            ->assertDontSee('Materi &amp; Modul Ajar (PDF)', false);

        $this->get('/admin/academic-materials')->assertStatus(404);
        $this->get('/admin/academic-materials/create')->assertStatus(404);

        // Pengelolaan Materi & Modul Ajar (PINTAR) tetap berjalan penuh di Portal Guru (/guru)
        $this->flushSession();
        $guru = User::where('role', 'guru')->first();
        $this->actingAs($guru);

        $this->get('/guru/academic-materials')->assertStatus(200);
        $response = $this->get('/guru/academic-materials/create');
        $response->assertStatus(200);
        $response->assertSee('tinymce.min.js');
        $response->assertSee('tinyeditor');
    }

    public function test_school_profile_edit_page_renders_successfully(): void
    {
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin);

        $profile = \App\Models\SchoolProfile::first();
        if ($profile) {
            $response = $this->get('/admin/school-profiles/' . $profile->id . '/edit');
            $response->assertStatus(200);
            $response->assertSee('Identitas Utama Sekolah');
            $response->assertSee('Foto Utama Beranda (Hero Banner)');
            $response->assertSee('Foto Background Header Halaman (Banner)');
            $response->assertSee('Kartu Statistik Beranda (4 Kartu Highlight)');
            $response->assertSee('Kartu 1 — Judul (Akreditasi)');
            $response->assertSee('Kartu 2 — Judul (Dewan Guru)');
            $response->assertSee('Kartu 3 — Judul (Staf TU)');
            $response->assertSee('Kartu 4 — Judul (Highlight Keempat)');
            $response->assertDontSee('Judul Kartu Highlight 1 (Kiri)');
            $response->assertDontSee('Judul Kartu Highlight 2 (Kanan)');
            $response->assertSee('Tombol Administrasi Guru (Menu Atas)');
            $response->assertSee('URL / Tautan Administrasi Guru');
        }
    }

    public function test_home_stat_cards_are_configurable_from_school_profile(): void
    {
        \Illuminate\Support\Facades\DB::beginTransaction();
        try {
            $profile = \App\Models\SchoolProfile::first();
            $this->assertNotNull($profile);

            // 1. Default / smart fallback behavior (Guru dan Staf TU terpisah)
            $profile->update([
                'accreditation' => 'A',
                'stat_1_title' => null,
                'stat_1_subtitle' => null,
                'stat_2_title' => null,
                'stat_2_subtitle' => null,
                'stat_3_title' => null,
                'stat_3_subtitle' => null,
                'stat_4_title' => null,
                'stat_4_subtitle' => null,
            ]);

            $guruCount = \App\Models\TeacherStaff::guru()->count();
            $staffCount = \App\Models\TeacherStaff::stafTu()->count();
            $combinedTotal = $guruCount + $staffCount;

            $defaultHome = $this->get('/');
            $defaultHome->assertStatus(200);
            $defaultHome->assertSee('align-items-lg-stretch', false);
            $defaultHome->assertSee('hero-photo-card', false);
            $defaultHome->assertSee('col-12 col-sm-6 col-lg-3', false);
            $defaultHome->assertSee('Akreditasi A');
            $defaultHome->assertSee('BAN-S/M Unggul');
            $defaultHome->assertSee($guruCount . ' Guru');
            $defaultHome->assertSee('Tenaga Pendidik');
            $defaultHome->assertSee($staffCount . ' Staf TU');
            $defaultHome->assertSee('Tenaga Kependidikan');
            $defaultHome->assertDontSee($combinedTotal . ' Guru &amp; Staf', false);
            $defaultHome->assertDontSee($combinedTotal . ' Guru & Staf');
            $defaultHome->assertSee('Adiwiyata');
            $defaultHome->assertSee('Sekolah Asri & Hijau');

            // 2. Custom admin configuration (including {guru} & {staf} placeholders)
            $profile->update([
                'accreditation' => 'A Unggul',
                'stat_1_title' => 'Terakreditasi A+',
                'stat_1_subtitle' => 'BAN-PDM Terbaru',
                'stat_2_title' => '{guru} Pendidik Hebat',
                'stat_2_subtitle' => 'Berpengalaman & Profesional',
                'stat_4_title' => '{staf} Tenaga TU',
                'stat_4_subtitle' => 'Pelayanan Prima',
                'stat_3_title' => 'Sekolah Ramah Anak',
                'stat_3_subtitle' => 'Adiwiyata Nasional',
            ]);

            $customHome = $this->get('/');
            $customHome->assertStatus(200);
            $customHome->assertSee('>Akreditasi A Unggul<', false);
            $customHome->assertDontSee('>Akreditasi A<', false);
            $customHome->assertSee('Terakreditasi A+');
            $customHome->assertSee('BAN-PDM Terbaru');
            $customHome->assertSee($guruCount . ' Pendidik Hebat');
            $customHome->assertSee('Berpengalaman & Profesional');
            $customHome->assertSee($staffCount . ' Tenaga TU');
            $customHome->assertSee('Pelayanan Prima');
            $customHome->assertSee('Sekolah Ramah Anak');
            $customHome->assertSee('Adiwiyata Nasional');
        } finally {
            \Illuminate\Support\Facades\DB::rollBack();
        }
    }

    public function test_page_banner_background_is_configurable_with_default_fallback(): void
    {
        \Illuminate\Support\Facades\DB::beginTransaction();
        try {
            $profile = \App\Models\SchoolProfile::first();
            $this->assertNotNull($profile);

            // 1. Default fallback when empty
            $profile->update(['page_banner_image' => null]);

            $defaultBerita = $this->get('/berita');
            $defaultBerita->assertStatus(200);
            $defaultBerita->assertSee('assets/img/carousel-1.jpg', false);

            // 2. Custom uploaded banner image applies across public subpages
            $profile->update(['page_banner_image' => 'profiles/banner-header-sekolah.jpg']);

            $customBerita = $this->get('/berita');
            $customBerita->assertStatus(200);
            $customBerita->assertSee('storage/profiles/banner-header-sekolah.jpg', false);

            $customFasilitas = $this->get('/fasilitas');
            $customFasilitas->assertStatus(200);
            $customFasilitas->assertSee('storage/profiles/banner-header-sekolah.jpg', false);
        } finally {
            \Illuminate\Support\Facades\DB::rollBack();
        }
    }

    public function test_editor_image_upload(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin);

        $file = \Illuminate\Http\UploadedFile::fake()->image('diagram-materi.png', 600, 400);

        $response = $this->postJson('/admin/upload-editor-image', [
            'file' => $file,
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure(['location']);
    }

    public function test_filament_guru_panel_is_accessible(): void
    {
        $response = $this->get('/guru/login');
        $response->assertStatus(200);
        $response->assertSee('Portal Guru SMPN 2 Lemahabang');
    }

    public function test_guru_role_access_separation(): void
    {
        $guru = User::where('role', 'guru')->first();
        $this->actingAs($guru);

        // Guru can access /guru and receives sidebar theme differentiation styles
        $this->get('/guru')
            ->assertStatus(200)
            ->assertSee('id="smpn2-sidebar-theme"', false);

        // Guru is forbidden from /admin
        $this->get('/admin')->assertStatus(403);

        // Admin can access /admin and receives sidebar theme differentiation styles
        $this->flushSession();
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin)
            ->get('/admin')
            ->assertStatus(200)
            ->assertSee('id="smpn2-sidebar-theme"', false);
    }

    public function test_administrasi_guru_external_link_in_navbar(): void
    {
        // Unit check for URL normalization on model accessor
        $draft = new \App\Models\SchoolProfile(['teacher_admin_url' => 'drive.google.com/drive/folders/test123']);
        $this->assertSame('https://drive.google.com/drive/folders/test123', $draft->teacher_admin_link);

        $empty = new \App\Models\SchoolProfile(['teacher_admin_url' => '   ']);
        $this->assertNull($empty->teacher_admin_link);

        // Integration check on rendered navbar inside a rolled-back transaction
        \Illuminate\Support\Facades\DB::beginTransaction();
        try {
            $profile = \App\Models\SchoolProfile::first();
            $this->assertNotNull($profile);

            $externalUrl = 'https://drive.google.com/drive/folders/smpn2-admin-guru';
            $profile->update(['teacher_admin_url' => $externalUrl]);

            $response = $this->get('/');
            $response->assertStatus(200);
            $response->assertSee('id="portalDropdownBtn"', false);
            $response->assertSee('>Portal<', false);
            $response->assertSee('Admin (Web Utama)');
            $response->assertSee('data-bs-target="#portalGuruModal"', false);
            $response->assertSee('Login Portal Web Utama');
            $response->assertSee('Login Portal Web Administrasi');
            $response->assertSee($externalUrl, false);
            $response->assertSee('target="_blank"', false);
            $response->assertSee('>PINTAR<', false);
            $response->assertSee('Pusat Informasi Tugas dan Materi Ajar');
            $response->assertSee('>CBT<', false);
            $response->assertDontSee('Portal Akademik');
        } finally {
            \Illuminate\Support\Facades\DB::rollBack();
        }

        // Direct /cbt and /akademik (PINTAR) routes remain accessible
        $this->get('/cbt')->assertStatus(200);
        $this->get('/akademik')
            ->assertStatus(200)
            ->assertSee('PINTAR')
            ->assertSee('Pusat Informasi Tugas dan Materi Ajar');
    }

    public function test_public_navbar_exposes_portal_dropdown_pintar_and_cbt(): void
    {
        $home = $this->get('/');
        $home->assertStatus(200);
        $home->assertSee('id="portalDropdownBtn"', false);
        $home->assertSee('/admin/login', false);
        $home->assertSee('Admin (Web Utama)');
        $home->assertSee(route('akademik.index'), false);
        $home->assertSee(route('cbt.login'), false);
        $home->assertDontSee('Portal Guru & TU');

        $material = \App\Models\AcademicMaterial::published()->first();
        if ($material) {
            $show = $this->get('/akademik/' . $material->slug);
            $show->assertStatus(200);
            $show->assertSee('PINTAR');
            $show->assertDontSee('Masuk Portal Guru');
        }
    }

    public function test_application_version_and_copyright_are_displayed_consistently(): void
    {
        $version = (string) config('app.version');
        $this->assertMatchesRegularExpression('/^\d+\.\d+\.\d+$/', $version);

        $versionLabel = 'v' . $version;

        // 1. Halaman Publik
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('SMP Negeri 2 Lemahabang')
            ->assertSee('All rights reserved.')
            ->assertSee($versionLabel);

        // 2. Portal CBT
        $this->get('/cbt')
            ->assertStatus(200)
            ->assertSee('SMP Negeri 2 Lemahabang')
            ->assertSee($versionLabel);

        // 3. Portal Guru Login & Portal Admin Login (Filament Render Hook Footer)
        $this->get('/guru/login')
            ->assertStatus(200)
            ->assertSee('SMP Negeri 2 Lemahabang')
            ->assertSee($versionLabel);

        $this->get('/admin/login')
            ->assertStatus(200)
            ->assertSee('SMP Negeri 2 Lemahabang')
            ->assertSee($versionLabel);
    }

    public function test_square_favicons_exist_and_are_referenced_across_portals(): void
    {
        $png32 = getimagesize(public_path('favicon-32x32.png'));
        $this->assertNotFalse($png32);
        $this->assertSame(32, $png32[0]);
        $this->assertSame(32, $png32[1]);

        $png192 = getimagesize(public_path('favicon-192x192.png'));
        $this->assertNotFalse($png192);
        $this->assertSame(192, $png192[0]);
        $this->assertSame(192, $png192[1]);

        $apple = getimagesize(public_path('apple-touch-icon.png'));
        $this->assertNotFalse($apple);
        $this->assertSame(180, $apple[0]);
        $this->assertSame(180, $apple[1]);

        $this->assertFileExists(public_path('favicon.ico'));
        $this->assertGreaterThan(500, filesize(public_path('favicon.ico')));

        $this->get('/')->assertStatus(200)->assertSee('href="/favicon-32x32.png?v=3"', false);
        $this->get('/cbt')->assertStatus(200)->assertSee('href="/favicon-32x32.png?v=3"', false);

        // Pastikan Portal Admin & Guru merender favicon & brand logo root-relative (aman di balik reverse proxy HTTPS)
        foreach (['/admin/login', '/guru/login'] as $portalLoginUrl) {
            $res = $this->withHeaders(['X-Forwarded-Proto' => 'https'])->get($portalLoginUrl);
            $res->assertStatus(200)
                ->assertSee('href="/favicon-32x32.png?v=3"', false)
                ->assertSee('href="/favicon-192x192.png?v=3"', false)
                ->assertSee('href="/apple-touch-icon.png?v=3"', false)
                ->assertSee('href="/favicon.ico?v=3"', false)
                ->assertSee('src="/assets/img/logo-xpendala.png"', false)
                ->assertDontSee('href="http://', false);
        }
    }

    public function test_teacher_staff_table_uses_alphabetical_order_and_row_number_column(): void
    {
        \Illuminate\Support\Facades\DB::beginTransaction();
        try {
            \App\Models\TeacherStaff::create([
                'name' => 'Zzz Test Guru',
                'type' => 'guru',
                'role_title' => 'Guru Uji',
                'sort_order' => 1,
            ]);
            \App\Models\TeacherStaff::create([
                'name' => 'Aaa Test Guru',
                'type' => 'guru',
                'role_title' => 'Guru Uji',
                'sort_order' => 99,
            ]);

            $orderedNames = \App\Models\TeacherStaff::guru()
                ->whereIn('name', ['Zzz Test Guru', 'Aaa Test Guru'])
                ->pluck('name')
                ->all();
            $this->assertSame(['Aaa Test Guru', 'Zzz Test Guru'], $orderedNames);

            $admin = User::where('role', 'admin')->first();
            \Filament\Facades\Filament::setCurrentPanel(\Filament\Facades\Filament::getPanel('admin'));
            $this->actingAs($admin);

            $component = \Livewire\Livewire::test(\App\Filament\Resources\TeacherStaff\Pages\ListTeacherStaff::class);
            $component
                ->assertTableColumnExists('row_number')
                ->assertTableColumnExists('photo_url')
                ->assertTableColumnDoesNotExist('sort_order')
                ->assertSee('Aaa Test Guru');

            $columnNames = array_keys($component->instance()->getTable()->getColumns());
            $this->assertSame('row_number', $columnNames[0]);
            $this->assertSame('photo_url', $columnNames[1]);
        } finally {
            \Illuminate\Support\Facades\DB::rollBack();
        }
    }
}
