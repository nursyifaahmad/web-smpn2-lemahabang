<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class GuidebookTest extends TestCase
{
    public function test_guidebook_documentation_files_exist(): void
    {
        $files = [
            'docs/README.md',
            'docs/GUIDEBOOK_PORTAL_ADMIN.md',
            'docs/GUIDEBOOK_PORTAL_ADMIN.html',
            'docs/GUIDEBOOK_PORTAL_GURU.md',
            'docs/GUIDEBOOK_PORTAL_GURU.html',
        ];

        foreach ($files as $file) {
            $this->assertFileExists(base_path($file));
        }
    }

    public function test_guest_is_redirected_from_guidebook_pages_and_print_routes(): void
    {
        $this->get('/admin/panduan-admin')->assertRedirect('/admin/login');
        $this->get('/guru/panduan-guru')->assertRedirect('/guru/login');
        $this->get('/panduan/admin/cetak')->assertRedirect('/admin/login');
        $this->get('/panduan/guru/cetak')->assertRedirect('/guru/login');
    }

    public function test_guru_can_read_and_print_guru_guidebook_and_is_forbidden_from_admin_guidebook(): void
    {
        $guru = User::where('role', 'guru')->first();
        $this->assertNotNull($guru);

        $versionLabel = 'v' . config('app.version');

        // 1. Halaman interaktif Panduan Guru di /guru
        $this->actingAs($guru)
            ->get('/guru/panduan-guru')
            ->assertStatus(200)
            ->assertSee('Buku Panduan Portal Guru')
            ->assertSee($versionLabel)
            ->assertSee('Materi & Modul Ajar (PDF)')
            ->assertSee('Monitoring & Nilai Siswa')
            ->assertSee('Web Administrasi Guru')
            ->assertDontSee('[URL Website]')
            ->assertDontSee('[Kontak Admin]');

        // 2. Halaman cetak PDF Panduan Guru
        $this->actingAs($guru)
            ->get('/panduan/guru/cetak')
            ->assertStatus(200)
            ->assertSee('Cetak / Simpan PDF')
            ->assertSee($versionLabel)
            ->assertDontSee('[URL Website]')
            ->assertDontSee('[Kontak Admin]');

        // 3. Guru dilarang mengakses Panduan Admin maupun cetak Panduan Admin
        $this->actingAs($guru)->get('/admin/panduan-admin')->assertStatus(403);
        $this->actingAs($guru)->get('/panduan/admin/cetak')->assertStatus(403);
    }

    public function test_admin_can_access_both_admin_and_guru_guidebooks_and_print_routes(): void
    {
        $admin = User::where('role', 'admin')->first();
        $this->assertNotNull($admin);

        $versionLabel = 'v' . config('app.version');

        // 1. Tab default Panduan Admin di /admin/panduan-admin
        $this->actingAs($admin)
            ->get('/admin/panduan-admin')
            ->assertStatus(200)
            ->assertSee('Buku Panduan Portal Admin')
            ->assertSee('Panduan Portal Admin')
            ->assertSee('Panduan Portal Guru')
            ->assertSee($versionLabel)
            ->assertSee('Maksimal 3 Akun')
            ->assertSee('Tertaut SSO')
            ->assertDontSee('[URL Website]')
            ->assertDontSee('[Kontak Admin]');

        // 2. Tab switch ke Panduan Guru dari dalam /admin/panduan-admin?tab=guru
        $this->actingAs($admin)
            ->get('/admin/panduan-admin?tab=guru')
            ->assertStatus(200)
            ->assertSee('Buku Panduan Portal Guru')
            ->assertSee('Lembar Contekan Cepat Portal Guru')
            ->assertSee($versionLabel);

        // 3. Rute cetak PDF Admin & Guru sama-sama dapat diakses oleh Admin
        $this->actingAs($admin)
            ->get('/panduan/admin/cetak')
            ->assertStatus(200)
            ->assertSee('Checklist Setup')
            ->assertSee($versionLabel)
            ->assertDontSee('[URL Website]')
            ->assertDontSee('[Kontak Admin]');

        $this->actingAs($admin)
            ->get('/panduan/guru/cetak')
            ->assertStatus(200)
            ->assertSee('Lembar Contekan Cepat Portal Guru')
            ->assertSee($versionLabel);
    }
}
