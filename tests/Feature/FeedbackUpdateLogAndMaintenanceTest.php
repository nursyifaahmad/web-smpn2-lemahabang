<?php

namespace Tests\Feature;

use App\Filament\Pages\MaintenanceMode;
use App\Filament\Pages\ManageTeacherFeedback;
use App\Filament\Pages\TeacherFeedback;
use App\Filament\Pages\UpdateLogs;
use App\Models\FeedbackReport;
use App\Models\MaintenanceSetting;
use App\Models\TelegramSetting;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Http\Client\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class FeedbackUpdateLogAndMaintenanceTest extends TestCase
{
    public function test_update_logs_page_parses_changelog_for_both_guru_and_admin(): void
    {
        $guru = User::where('role', 'guru')->firstOrFail();
        $this->actingAs($guru);

        $this->get('/guru/log-update')
            ->assertStatus(200)
            ->assertSee('Riwayat Pembaruan Sistem')
            ->assertSee('v1.15.0')
            ->assertSee('TERBARU');

        Filament::setCurrentPanel(Filament::getPanel('guru'));
        Livewire::test(UpdateLogs::class)
            ->call('setTypeFilter', 'patch')
            ->assertSet('typeFilter', 'patch')
            ->set('searchQuery', 'v1.13.1')
            ->assertSee('v1.13.1');

        $this->flushSession();
        $admin = User::where('role', 'admin')->firstOrFail();
        $this->actingAs($admin);

        $this->get('/admin/log-update')
            ->assertStatus(200)
            ->assertSee('v1.15.0');
    }

    public function test_teacher_feedback_sends_telegram_with_screenshot_and_admin_can_manage_and_reply(): void
    {
        DB::beginTransaction();
        $uploadedPath = null;
        try {
            $admin = User::where('role', 'admin')->firstOrFail();
            $guru = User::where('role', 'guru')->firstOrFail();

            // 1. Guru ditolak mengakses halaman pengelolaan Pengaduan & Bot Telegram Admin
            $this->actingAs($guru);
            $this->get('/admin/pengaduan-guru')->assertStatus(403);

            // 2. Admin menyimpan Bot Token terenkripsi & uji koneksi Telegram
            $this->flushSession();
            Filament::setCurrentPanel(Filament::getPanel('admin'));
            $this->actingAs($admin);

            Http::fake([
                'api.telegram.org/*' => Http::response(['ok' => true, 'result' => ['message_id' => 101]], 200),
            ]);

            Livewire::test(ManageTeacherFeedback::class)
                ->call('switchTab', 'telegram')
                ->set('tgEnabled', true)
                ->set('tgBotTokenInput', '7123456789:AAHSecretTelegramBotToken999')
                ->set('tgChatId', '-1009988776655')
                ->set('tgThreadId', '42')
                ->call('saveTelegramSettings')
                ->assertHasNoErrors()
                ->call('testTelegramConnection')
                ->assertSet('lastTelegramTest.ok', true);

            // Pastikan raw DB bot_token terenkripsi (bukan plaintext)
            $rawToken = DB::table('telegram_settings')->value('bot_token');
            $this->assertNotEmpty($rawToken);
            $this->assertNotEquals('7123456789:AAHSecretTelegramBotToken999', $rawToken);
            $this->assertStringNotContainsString('AAHSecretTelegramBotToken', (string) $rawToken);

            // 3. Guru mengirim laporan Bug lengkap dengan screenshot bukti
            $this->flushSession();
            Filament::setCurrentPanel(Filament::getPanel('guru'));
            $this->actingAs($guru);

            $fakeImg = UploadedFile::fake()->image('bug-cbt.png', 200, 120);

            Livewire::test(TeacherFeedback::class)
                ->set('category', FeedbackReport::CATEGORY_BUG)
                ->set('priority', FeedbackReport::PRIORITY_URGENT)
                ->set('moduleArea', 'CBT & Evaluasi Siswa')
                ->set('reportTitle', 'Tombol export nilai PDF tidak muncul di HP')
                ->set('description', 'Saat membuka menu Monitoring Nilai di layar HP, tombol export PDF tertutup.')
                ->set('screenshot', $fakeImg)
                ->call('submitReport')
                ->assertHasNoErrors();

            $report = FeedbackReport::query()->latest('id')->firstOrFail();
            $uploadedPath = $report->screenshot_path;

            $this->assertStringStartsWith('WU-', $report->ticket_code);
            $this->assertSame($guru->id, $report->user_id);
            $this->assertSame(FeedbackReport::STATUS_NEW, $report->status);
            $this->assertNotNull($report->telegram_sent_at);
            $this->assertNotNull($uploadedPath);
            $this->assertTrue(Storage::disk('public')->exists($uploadedPath));

            // Verifikasi Telegram menerima sendMessage ([PORTAL WEB UTAMA]) dan sendPhoto
            Http::assertSent(fn (Request $req): bool => str_contains($req->url(), '/sendMessage')
                && str_contains((string) ($req['text'] ?? ''), 'PORTAL WEB UTAMA')
                && str_contains((string) ($req['text'] ?? ''), $report->ticket_code)
                && (int) ($req['message_thread_id'] ?? 0) === 42);

            Http::assertSent(fn (Request $req): bool => str_contains($req->url(), '/sendPhoto'));

            // 4. Admin membalas laporan & mengubah status ke Selesai
            $this->flushSession();
            Filament::setCurrentPanel(Filament::getPanel('admin'));
            $this->actingAs($admin);

            Livewire::test(ManageTeacherFeedback::class)
                ->call('selectReport', $report->id)
                ->set('replyStatus', FeedbackReport::STATUS_RESOLVED)
                ->set('replyMessage', 'Terima kasih, tombol export PDF di layar HP sudah kami perbaiki pada patch terbaru.')
                ->call('saveReportReply')
                ->assertHasNoErrors();

            $report->refresh();
            $this->assertSame(FeedbackReport::STATUS_RESOLVED, $report->status);
            $this->assertSame($admin->id, $report->replied_by);
            $this->assertStringContainsString('sudah kami perbaiki', (string) $report->admin_reply);

            // Guru melihat balasan resmi Admin pada halaman Pengaduan
            $this->flushSession();
            $this->actingAs($guru);
            $this->get('/guru/pengaduan')
                ->assertStatus(200)
                ->assertSee($report->ticket_code)
                ->assertSee('sudah kami perbaiki');
        } finally {
            if ($uploadedPath && Storage::disk('public')->exists($uploadedPath)) {
                Storage::disk('public')->delete($uploadedPath);
            }
            DB::rollBack();
        }
    }

    public function test_feedback_still_saves_safely_when_telegram_api_fails(): void
    {
        DB::beginTransaction();
        try {
            $guru = User::where('role', 'guru')->firstOrFail();

            TelegramSetting::query()->delete();
            TelegramSetting::create([
                'is_enabled' => true,
                'bot_token' => '7000000000:AAHBrokenTokenSecret123',
                'chat_id' => '12345678',
                'notify_on_bug' => true,
                'notify_on_suggestion' => true,
                'notify_on_maintenance' => true,
            ]);

            Http::fake([
                'api.telegram.org/*' => Http::response(['ok' => false, 'description' => 'Unauthorized'], 401),
            ]);

            Filament::setCurrentPanel(Filament::getPanel('guru'));
            $this->actingAs($guru);

            Livewire::test(TeacherFeedback::class)
                ->set('category', FeedbackReport::CATEGORY_SUGGESTION)
                ->set('priority', FeedbackReport::PRIORITY_NORMAL)
                ->set('reportTitle', 'Usulan fitur cetak kartu peserta ujian')
                ->set('description', 'Mohon tambahkan tombol cetak kartu peserta ujian CBT massal per kelas.')
                ->call('submitReport')
                ->assertHasNoErrors();

            $report = FeedbackReport::query()->latest('id')->firstOrFail();
            $this->assertNull($report->telegram_sent_at);
            $this->assertNotNull($report->telegram_error);
            $this->assertStringNotContainsString('AAHBrokenTokenSecret123', $report->telegram_error);
        } finally {
            DB::rollBack();
        }
    }

    public function test_maintenance_mode_locks_students_and_teachers_while_keeping_admin_unlocked(): void
    {
        DB::beginTransaction();
        try {
            MaintenanceSetting::clearCache();
            $admin = User::where('role', 'admin')->firstOrFail();
            $guru = User::where('role', 'guru')->firstOrFail();

            // 1. Guru ditolak mengakses menu Mode Maintenance Admin
            $this->actingAs($guru);
            $this->get('/admin/maintenance-mode')->assertStatus(403);

            // 2. Admin mengaktifkan Mode Maintenance (cakupan: all) + notifikasi Telegram
            TelegramSetting::query()->delete();
            TelegramSetting::create([
                'is_enabled' => true,
                'bot_token' => '7999999999:AAHMaintenanceToken',
                'chat_id' => '-10011223344',
                'notify_on_maintenance' => true,
            ]);

            Http::fake([
                'api.telegram.org/*' => Http::response(['ok' => true, 'result' => ['message_id' => 202]], 200),
            ]);

            $this->flushSession();
            Filament::setCurrentPanel(Filament::getPanel('admin'));
            $this->actingAs($admin);

            Livewire::test(MaintenanceMode::class)
                ->set('isEnabled', true)
                ->set('scope', MaintenanceSetting::SCOPE_ALL)
                ->set('maintenanceTitle', 'Pemeliharaan Terjadwal Server Sekolah')
                ->set('maintenanceMessage', 'Website dan CBT sedang dilakukan pemeliharaan rutin.')
                ->set('notifyTelegram', true)
                ->call('saveMaintenance')
                ->assertHasNoErrors();

            Http::assertSent(fn (Request $req): bool => str_contains($req->url(), '/sendMessage')
                && str_contains((string) ($req['text'] ?? ''), 'MODE MAINTENANCE DIAKTIFKAN'));

            // Admin yang sedang login tetap lolos ke /admin, /admin/maintenance-mode, dan beranda /
            $this->get('/admin/maintenance-mode')->assertStatus(200)->assertSee('MODE MAINTENANCE SEDANG AKTIF');
            $this->get('/')->assertStatus(200);

            // Tamu / Murid terkunci 503 di Beranda, CBT, dan PINTAR, namun /admin/login TETAP BISA DIBUKA (anti-lockout)
            $this->flushSession();
            auth()->logout();

            $this->get('/')->assertStatus(503)->assertSee('Pemeliharaan Terjadwal Server Sekolah');
            $this->get('/cbt')->assertStatus(503)->assertSee('Pemeliharaan Terjadwal Server Sekolah');
            $this->get('/akademik')->assertStatus(503);
            $this->get('/guru/login')->assertStatus(503);
            $this->get('/admin/login')->assertStatus(200);

            // Guru yang sudah login juga terkunci 503 saat mengakses /guru
            $this->actingAs($guru);
            $this->get('/guru')->assertStatus(503)->assertSee('Pemeliharaan Terjadwal Server Sekolah');

            // 3. Uji cakupan portal_only: Beranda publik terbuka 200, tapi CBT/PINTAR/Guru tetap terkunci 503
            $this->flushSession();
            Filament::setCurrentPanel(Filament::getPanel('admin'));
            $this->actingAs($admin);

            Livewire::test(MaintenanceMode::class)
                ->set('isEnabled', true)
                ->set('scope', MaintenanceSetting::SCOPE_PORTAL_ONLY)
                ->call('saveMaintenance')
                ->assertHasNoErrors();

            $this->flushSession();
            auth()->logout();

            $this->get('/')->assertStatus(200);
            $this->get('/cbt')->assertStatus(503);
            $this->get('/akademik')->assertStatus(503);
            $this->get('/guru/login')->assertStatus(503);

            // 4. Admin menonaktifkan Mode Maintenance -> seluruh akses pulih 200 OK
            Filament::setCurrentPanel(Filament::getPanel('admin'));
            $this->actingAs($admin);

            Livewire::test(MaintenanceMode::class)
                ->set('isEnabled', false)
                ->call('saveMaintenance')
                ->assertHasNoErrors();

            $this->flushSession();
            auth()->logout();

            $this->get('/')->assertStatus(200);
            $this->get('/cbt')->assertStatus(200);
            $this->get('/guru/login')->assertStatus(200);
        } finally {
            MaintenanceSetting::clearCache();
            DB::rollBack();
        }
    }
}
