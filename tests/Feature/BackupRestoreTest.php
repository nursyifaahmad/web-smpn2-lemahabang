<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\BackupService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Livewire\Livewire;
use Tests\TestCase;

class BackupRestoreTest extends TestCase
{
    protected function getAdmin(): User
    {
        return User::where('role', 'admin')->first() ?? User::factory()->create([
            'role' => 'admin',
            'email' => 'admin@smpn2lemahabang.sch.id',
        ]);
    }

    protected function getGuru(): User
    {
        return User::where('role', 'guru')->first() ?? User::factory()->create([
            'role' => 'guru',
            'email' => 'guru@smpn2lemahabang.sch.id',
        ]);
    }

    public function test_guest_cannot_access_backup_page(): void
    {
        $response = $this->get('/admin/backup-restore');
        $response->assertRedirect('/admin/login');
    }

    public function test_guru_cannot_access_backup_page(): void
    {
        $guru = $this->getGuru();
        $response = $this->actingAs($guru)->get('/admin/backup-restore');
        $response->assertStatus(403);
    }

    public function test_admin_can_access_backup_page(): void
    {
        $admin = $this->getAdmin();
        $response = $this->actingAs($admin)->get('/admin/backup-restore');
        $response->assertStatus(200);
        $response->assertSee('Backup & Restore Sistem');
    }

    public function test_backup_service_can_create_database_and_full_backup(): void
    {
        $service = app(BackupService::class);

        // 1. Test database backup (.sql)
        $dbBackup = $service->createDatabaseBackup();
        $this->assertFileExists($dbBackup['path']);
        $this->assertEquals('database', $dbBackup['type']);
        $this->assertStringEndsWith('.sql', $dbBackup['name']);

        // 2. Test full backup (.zip)
        $fullBackup = $service->createFullBackup();
        $this->assertFileExists($fullBackup['path']);
        $this->assertEquals('full', $fullBackup['type']);
        $this->assertStringEndsWith('.zip', $fullBackup['name']);

        // 3. Test list backups
        $list = $service->getBackups();
        $this->assertTrue($list->contains('name', $dbBackup['name']));
        $this->assertTrue($list->contains('name', $fullBackup['name']));

        // 4. Test delete backups
        $this->assertTrue($service->deleteBackup($dbBackup['name']));
        $this->assertFileDoesNotExist($dbBackup['path']);

        $this->assertTrue($service->deleteBackup($fullBackup['name']));
        $this->assertFileDoesNotExist($fullBackup['path']);
    }

    public function test_livewire_backup_restore_component(): void
    {
        $admin = $this->getAdmin();

        Livewire::actingAs($admin)
            ->test(\App\Filament\Pages\BackupRestore::class)
            ->assertStatus(200)
            ->call('createDatabaseBackup')
            ->assertNotified('Backup Database Berhasil');
    }
}
