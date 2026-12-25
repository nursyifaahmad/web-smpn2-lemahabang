<?php

namespace Tests\Feature;

use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Filament\Resources\Users\UserResource;
use App\Models\User;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class UserManagementPolicyTest extends TestCase
{
    public function test_sso_linked_accounts_cannot_be_deleted_or_reset_password_by_admin(): void
    {
        DB::beginTransaction();
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        try {
            $admin = User::where('role', 'admin')->first();
            $this->assertNotNull($admin);

            $ssoGuru = User::query()->create([
                'sso_user_id' => 88101,
                'name' => 'Guru Tertaut SSO, S.Pd.',
                'email' => 'guru.terkunci.sso@smpn2lemahabang.sch.id',
                'password' => Hash::make('secret123'),
                'role' => 'guru',
                'subject' => 'Informatika',
                'sso_synced_at' => now(),
            ]);

            $otherAdmin = User::query()->create([
                'name' => 'Admin Cadangan Test',
                'email' => 'admin.cadangan.test@smpn2lemahabang.sch.id',
                'password' => Hash::make('secret123'),
                'role' => 'admin',
            ]);

            $this->actingAs($admin);

            // 1. Policy & Resource menolak penghapusan akun tertaut SSO dan diri sendiri, tetapi mengizinkan hapus Admin cadangan lain
            $this->assertFalse($admin->can('delete', $ssoGuru));
            $this->assertFalse(UserResource::canDelete($ssoGuru));
            $this->assertFalse($admin->can('delete', $admin));
            $this->assertFalse(UserResource::canDelete($admin));
            $this->assertTrue($admin->can('delete', $otherAdmin));
            $this->assertTrue(UserResource::canDelete($otherAdmin));

            // 2. Halaman Edit akun tertaut SSO menyembunyikan tombol DeleteAction
            Livewire::actingAs($admin)
                ->test(EditUser::class, ['record' => $ssoGuru->getRouteKey()])
                ->assertActionHidden(DeleteAction::class);

            // 3. Tabel Daftar Pengguna menyembunyikan Reset Password untuk akun SSO & Bulk Delete tidak menghapus akun SSO
            Livewire::actingAs($admin)
                ->test(ListUsers::class)
                ->assertTableActionHidden('resetPassword', $ssoGuru)
                ->assertTableActionVisible('resetPassword', $otherAdmin)
                ->callTableBulkAction(DeleteBulkAction::class, [$ssoGuru, $otherAdmin]);

            $this->assertDatabaseHas('users', ['id' => $ssoGuru->id, 'sso_user_id' => 88101]);
            $this->assertDatabaseMissing('users', ['id' => $otherAdmin->id]);
        } finally {
            DB::rollBack();
        }
    }

    public function test_admin_can_only_create_admin_role_and_cannot_create_guru_role(): void
    {
        DB::beginTransaction();
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        try {
            $admin = User::where('role', 'admin')->first();
            $this->assertNotNull($admin);

            // Pastikan slot admin tersedia (< 3) di dalam transaksi pengujian
            User::where('role', 'admin')->where('id', '!=', $admin->id)->delete();
            $this->assertTrue(User::canCreateMoreAdmins());

            $this->actingAs($admin);

            // Halaman create hanya menampilkan peran Admin Utama Website, bukan pilihan peran Guru
            $this->get('/admin/users/create')
                ->assertStatus(200)
                ->assertSee('Admin Utama Website (Akses Penuh)')
                ->assertDontSee('Guru (Akses Portal Materi PDF)');

            // 1. Manipulasi payload Livewire ke role='guru' ditolak keras oleh validasi form
            Livewire::actingAs($admin)
                ->test(CreateUser::class)
                ->set('data.name', 'Guru Ditolak')
                ->set('data.email', 'guru.ditolak@smpn2lemahabang.sch.id')
                ->set('data.password', 'passwordAman123')
                ->set('data.role', 'guru')
                ->call('create')
                ->assertHasErrors(['data.role']);

            $this->assertDatabaseMissing('users', ['email' => 'guru.ditolak@smpn2lemahabang.sch.id']);

            // 2. Pembuatan akun normal otomatis memakai peran Admin Utama Website (non-SSO)
            Livewire::actingAs($admin)
                ->test(CreateUser::class)
                ->set('data.name', 'Admin Kedua Website')
                ->set('data.email', 'admin2.website@smpn2lemahabang.sch.id')
                ->set('data.password', 'passwordAman123')
                ->call('create')
                ->assertHasNoErrors();

            $created = User::where('email', 'admin2.website@smpn2lemahabang.sch.id')->first();
            $this->assertNotNull($created);
            $this->assertSame('admin', $created->role);
            $this->assertNull($created->sso_user_id);
            $this->assertNull($created->subject);
        } finally {
            DB::rollBack();
        }
    }

    public function test_admin_creation_is_capped_at_maximum_three_accounts(): void
    {
        DB::beginTransaction();
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        try {
            $admin = User::where('role', 'admin')->first();
            $this->assertNotNull($admin);

            // Rapikan hingga tepat 2 admin terlebih dahulu untuk menguji skenario race condition di langkah akhir
            User::where('role', 'admin')->where('id', '!=', $admin->id)->delete();
            User::query()->create([
                'name' => 'Admin Kedua Kuota',
                'email' => 'admin2.kuota@smpn2lemahabang.sch.id',
                'password' => Hash::make('secret123'),
                'role' => 'admin',
            ]);
            $this->assertSame(2, User::adminCount());

            $this->actingAs($admin);

            // Saat 2/3: halaman create dapat diakses & form sudah terisi di tab pertama sebelum kuota penuh
            $this->get('/admin/users/create')->assertStatus(200);
            $raceComponent = Livewire::actingAs($admin)
                ->test(CreateUser::class)
                ->set('data.name', 'Admin Keempat Ditolak')
                ->set('data.email', 'admin4.ditolak@smpn2lemahabang.sch.id')
                ->set('data.password', 'passwordAman123');

            // Tambah admin ke-3 sehingga kuota penuh (3/3) sebelum tab pertama sempat submit
            User::query()->create([
                'name' => 'Admin Ketiga Kuota',
                'email' => 'admin3.kuota@smpn2lemahabang.sch.id',
                'password' => Hash::make('secret123'),
                'role' => 'admin',
            ]);
            $this->assertSame(User::MAX_ADMIN_ACCOUNTS, User::adminCount());
            $this->assertFalse(User::canCreateMoreAdmins());
            $this->assertFalse(UserResource::canCreate());

            // 1. Tab yang sudah terlanjur membuka & mengisi form sebelum kuota penuh langsung ditolak 403 saat submit
            $raceComponent
                ->call('create')
                ->assertForbidden();

            $this->assertSame(3, User::adminCount());
            $this->assertDatabaseMissing('users', ['email' => 'admin4.ditolak@smpn2lemahabang.sch.id']);

            // 2. Akses langsung /admin/users/create ditolak 403 Forbidden
            $this->get('/admin/users/create')->assertStatus(403);

            // 3. Halaman ListUsers menyembunyikan tombol CreateAction & menampilkan info kuota penuh 3 / 3
            Livewire::actingAs($admin)
                ->test(ListUsers::class)
                ->assertActionHidden(CreateAction::class)
                ->assertSee('3 / 3');
        } finally {
            DB::rollBack();
        }
    }

    public function test_edit_user_locks_role_and_protects_sso_credentials(): void
    {
        DB::beginTransaction();
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        try {
            $admin = User::where('role', 'admin')->first();
            $this->assertNotNull($admin);

            $originalPasswordHash = Hash::make('originalSsoPass');
            $ssoGuru = User::query()->create([
                'sso_user_id' => 88102,
                'name' => 'Guru Asli SSO, S.Pd.',
                'email' => 'guru.asli.sso@smpn2lemahabang.sch.id',
                'password' => $originalPasswordHash,
                'role' => 'guru',
                'subject' => 'Matematika',
                'sso_synced_at' => now(),
            ]);

            // Upaya mengubah peran akun Guru SSO menjadi admin atau mengganti email/password tetap ditolak/diabaikan
            Livewire::actingAs($admin)
                ->test(EditUser::class, ['record' => $ssoGuru->getRouteKey()])
                ->set('data.name', 'Guru Asli SSO, M.Pd.')
                ->set('data.email', 'hijacked.email@smpn2lemahabang.sch.id')
                ->set('data.password', 'hackedPassword123')
                ->set('data.role', 'admin')
                ->call('save')
                ->assertHasNoErrors();

            $ssoGuru->refresh();
            $this->assertSame('guru', $ssoGuru->role);
            $this->assertSame('guru.asli.sso@smpn2lemahabang.sch.id', $ssoGuru->email);
            $this->assertSame($originalPasswordHash, $ssoGuru->password);
            $this->assertSame(88102, (int) $ssoGuru->sso_user_id);

            // Upaya menurunkan peran akun Admin menjadi guru juga diabaikan
            Livewire::actingAs($admin)
                ->test(EditUser::class, ['record' => $admin->getRouteKey()])
                ->set('data.role', 'guru')
                ->call('save')
                ->assertHasNoErrors();

            $admin->refresh();
            $this->assertSame('admin', $admin->role);
        } finally {
            DB::rollBack();
        }
    }

    public function test_sole_admin_cannot_be_deleted(): void
    {
        DB::beginTransaction();
        try {
            $admin = User::where('role', 'admin')->first();
            $this->assertNotNull($admin);

            User::where('role', 'admin')->where('id', '!=', $admin->id)->delete();
            $this->assertSame(1, User::adminCount());

            $this->actingAs($admin);
            $this->assertFalse($admin->can('delete', $admin));
            $this->assertFalse(UserResource::canDelete($admin));
        } finally {
            DB::rollBack();
        }
    }
}
