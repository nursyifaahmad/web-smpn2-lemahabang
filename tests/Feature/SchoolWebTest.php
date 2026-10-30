<?php

namespace Tests\Feature;

use App\Models\AcademicMaterial;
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
        $response->assertSee('Arsip Berita Lengkap');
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
        // 1. Public page renders current headmaster and history
        $response = $this->get('/profil/kepala-sekolah');
        $response->assertStatus(200);
        $response->assertSee('Sedang Menjabat Saat Ini');
        $response->assertSee('Linimasa Kepemimpinan');
        $response->assertSee('Perintis');

        // 2. Filament admin resource can access headmasters list
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin);

        $filamentResponse = $this->get('/admin/headmasters');
        $filamentResponse->assertStatus(200);
        $filamentResponse->assertSee('Kepala Sekolah (Masa ke Masa)');
    }

    public function test_akademik_materials_and_detail(): void
    {
        $response = $this->get('/akademik');
        $response->assertStatus(200);
        $response->assertSee('Portal Akademik');

        $material = AcademicMaterial::published()->first();
        if ($material) {
            $this->get('/akademik/' . $material->slug)
                ->assertStatus(200)
                ->assertSee($material->title)
                ->assertSee('Lihat PDF')
                ->assertSee('Unduh PDF');
        }
    }

    public function test_spmb_page_renders_successfully(): void
    {
        $this->get('/spmb')
            ->assertStatus(200)
            ->assertSee('SPMB');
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
        $this->get('/kontak')->assertStatus(200)->assertSee('Kontak & Lokasi');
    }

    public function test_filament_admin_login_is_accessible(): void
    {
        $response = $this->get('/admin/login');
        $response->assertStatus(200);
    }

    public function test_academic_material_create_page_renders_tinyeditor(): void
    {
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin);

        $response = $this->get('/admin/academic-materials/create');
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

        // Guru can access /guru
        $this->get('/guru')->assertStatus(200);

        // Guru is forbidden from /admin
        $this->get('/admin')->assertStatus(403);
    }

    public function test_public_pages_hide_login_links(): void
    {
        $home = $this->get('/');
        $home->assertDontSee('/admin/login');
        $home->assertDontSee('Portal Guru & TU');

        $material = \App\Models\AcademicMaterial::published()->first();
        if ($material) {
            $show = $this->get('/akademik/' . $material->slug);
            $show->assertDontSee('/admin');
            $show->assertDontSee('Masuk Portal Guru');
        }
    }
}
