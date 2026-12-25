<?php

namespace Tests\Feature;

use App\Filament\Pages\Auth\GuruSsoLogin;
use App\Models\User;
use App\Services\SsoSignatureService;
use Filament\Facades\Filament;
use Illuminate\Http\Client\Request as HttpClientRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class SsoClientTest extends TestCase
{
    private string $secret = 'super-secret-sso-shared-key-for-testing-smpn2-lemahabang-64chars';

    private function enableSso(bool $singleLogout = true): void
    {
        config([
            'sso.enabled' => true,
            'sso.idp_url' => 'https://jurnalguru.an.my.id',
            'sso.client_id' => 'web_utama',
            'sso.shared_secret' => $this->secret,
            'sso.single_logout' => $singleLogout,
            'sso.verify_ssl' => true,
            'sso.timeout' => 10,
            'sso.signature_ttl_seconds' => 60,
        ]);
    }

    public function test_login_pages_show_sso_only_on_guru_and_keep_admin_purely_local(): void
    {
        $this->enableSso();

        // /guru/login tetap menggunakan UI Login Website Utama (form Email atau NIP + Kata Sandi) tanpa tombol redirect ke UI IdP
        $guruLogin = $this->get('/guru/login');
        $guruLogin->assertStatus(200);
        $guruLogin->assertSee('Portal Guru SMPN 2 Lemahabang');
        $guruLogin->assertSee('Email atau NIP');
        $guruLogin->assertSee('Terhubung akun');
        $guruLogin->assertSee('Web Administrasi Guru');
        $guruLogin->assertDontSee('Masuk dengan Akun Administrasi Guru (SSO)');
        $guruLogin->assertDontSee(route('sso.login'), false);

        // /admin/login murni login lokal Admin — TIDAK ada banner maupun tautan SSO sama sekali
        $adminLogin = $this->get('/admin/login');
        $adminLogin->assertStatus(200);
        $adminLogin->assertDontSee('Masuk dengan Akun Administrasi Guru (SSO)');
        $adminLogin->assertDontSee('Terhubung akun');
        $adminLogin->assertDontSee('Email atau NIP');
        $adminLogin->assertDontSee(route('sso.login'), false);
        $adminLogin->assertDontSee('Atau Login Lokal Darurat Admin');
    }

    public function test_guru_login_page_authenticates_directly_on_main_web_ui_and_blocks_admin(): void
    {
        $this->enableSso();
        $signatures = app(SsoSignatureService::class);

        DB::beginTransaction();
        Filament::setCurrentPanel(Filament::getPanel('guru'));
        try {
            $localAdmin = User::where('role', 'admin')->first();
            $this->assertNotNull($localAdmin);

            Http::fake([
                'https://jurnalguru.an.my.id/sso/verify-credentials' => Http::sequence()
                    ->push(['error' => 'invalid_credentials'], 401)
                    ->push(['error' => 'role_not_allowed'], 403)
                    ->push([
                        'user' => [
                            'id' => 9801,
                            'name' => 'Collision Admin',
                            'email' => $localAdmin->email,
                            'role' => 'guru',
                            'is_active' => true,
                        ],
                    ], 200)
                    ->push([
                        'user' => [
                            'id' => 9802,
                            'name' => 'Guru Direct UI, S.Pd.',
                            'email' => 'guru.direct.ui@smpn2lemahabang.sch.id',
                            'role' => 'guru',
                            'nip' => '199401012020011001',
                            'subject' => 'Informatika',
                            'phone' => '081299998888',
                            'is_active' => true,
                        ],
                    ], 200),
            ]);

            // 1. Kata sandi salah -> error validasi langsung di form /guru/login
            Livewire::test(GuruSsoLogin::class)
                ->set('data.email', 'guru.direct.ui@smpn2lemahabang.sch.id')
                ->set('data.password', 'salah123')
                ->call('authenticate')
                ->assertHasErrors(['data.email']);
            $this->assertGuest();

            // 2. Akun Admin IdP ditolak -> error validasi langsung di form /guru/login
            Livewire::test(GuruSsoLogin::class)
                ->set('data.email', 'admin.idp@smpn2lemahabang.sch.id')
                ->set('data.password', 'adminpass')
                ->call('authenticate')
                ->assertHasErrors(['data.email']);
            $this->assertGuest();

            // 3. Bentrok email Admin lokal Website Utama tetap ditolak oleh SP
            Livewire::test(GuruSsoLogin::class)
                ->set('data.email', $localAdmin->email)
                ->set('data.password', 'anypass')
                ->call('authenticate')
                ->assertHasErrors(['data.email']);
            $this->assertGuest();

            // 4. Login Guru valid via NIP langsung dari UI Web Utama -> masuk /guru tanpa redirect ke UI IdP
            Livewire::test(GuruSsoLogin::class)
                ->set('data.email', '199401012020011001')
                ->set('data.password', 'passwordBenar123')
                ->set('data.remember', true)
                ->call('authenticate')
                ->assertHasNoErrors()
                ->assertRedirect('/guru');

            $created = User::where('sso_user_id', 9802)->first();
            $this->assertNotNull($created);
            $this->assertAuthenticatedAs($created);
            $this->assertSame('guru', $created->role);
            $this->assertTrue((bool) session('auth_via_sso'));
            $this->assertFalse((bool) session('sso_idp_session_active'));

            Http::assertSent(function (HttpClientRequest $request) use ($signatures): bool {
                $ts = $request->header('X-SSO-Timestamp')[0] ?? null;
                $sig = $request->header('X-SSO-Signature')[0] ?? null;
                $decoded = json_decode($request->body(), true);

                return $request->url() === 'https://jurnalguru.an.my.id/sso/verify-credentials'
                    && ($decoded['login'] ?? null) === '199401012020011001'
                    && $signatures->verify($request->body(), $ts, $sig, $this->secret, 60);
            });
        } finally {
            Filament::setCurrentPanel(Filament::getPanel('admin'));
            DB::rollBack();
        }
    }

    public function test_to_idp_handoff_redirects_linked_guru_and_falls_back_safely(): void
    {
        $this->enableSso();
        $signatures = app(SsoSignatureService::class);

        DB::beginTransaction();
        try {
            $guru = User::where('role', 'guru')->first();
            $admin = User::where('role', 'admin')->first();
            $this->assertNotNull($guru);
            $this->assertNotNull($admin);

            $guru->forceFill(['sso_user_id' => 7711])->save();

            Http::fake([
                'https://jurnalguru.an.my.id/sso/handoff' => Http::response([
                    'code' => 'signed-handoff-token-123',
                    'expires_in' => 30,
                ], 200),
            ]);

            // 1. Tamu yang membuka /sso/to-idp jatuh ke fallback aman URL IdP (tidak error 500)
            $this->get('/sso/to-idp')
                ->assertRedirect('https://jurnalguru.an.my.id');

            // 2. Admin lokal tidak pernah menerbitkan handoff SSO
            $this->actingAs($admin)
                ->get('/sso/to-idp')
                ->assertRedirect('https://jurnalguru.an.my.id');
            Http::assertNothingSent();

            // 3. Guru SSO menerbitkan handoff bertanda tangan & langsung diarahkan ke /sso/handoff-login
            $res = $this->actingAs($guru)->get('/sso/to-idp');
            $res->assertRedirect('https://jurnalguru.an.my.id/sso/handoff-login?client_id=web_utama&code=signed-handoff-token-123');
            $this->assertTrue((bool) session('sso_idp_session_active'));

            Http::assertSent(function (HttpClientRequest $request) use ($signatures): bool {
                $ts = $request->header('X-SSO-Timestamp')[0] ?? null;
                $sig = $request->header('X-SSO-Signature')[0] ?? null;
                $decoded = json_decode($request->body(), true);

                return $request->url() === 'https://jurnalguru.an.my.id/sso/handoff'
                    && ($decoded['sso_user_id'] ?? null) === 7711
                    && $signatures->verify($request->body(), $ts, $sig, $this->secret, 60);
            });

            // 4. Dropdown Menu Profil Portal Guru hanya berisi SSO Administrasi Guru & Keluar (tanpa Profil/theme-switcher/sidebar Integrasi)
            $guruPanel = Filament::getPanel('guru');
            $this->assertEmpty($guruPanel->getNavigationItems());
            $this->assertFalse($guruPanel->hasThemeSwitcher());

            $guruDashboard = $this->actingAs($guru)->get('/guru');
            $guruDashboard->assertStatus(200);
            $guruDashboard->assertSee('Administrasi Guru (SSO)');
            $guruDashboard->assertSee(route('sso.to-idp'), false);
            $guruDashboard->assertDontSee('Integrasi');
            $guruDashboard->assertDontSee('fi-theme-switcher');
            $guruDashboard->assertDontSee('/guru/profile', false);
        } finally {
            DB::rollBack();
        }
    }

    public function test_sso_login_redirects_to_idp_and_callback_rejects_mismatched_state(): void
    {
        $this->enableSso();

        $loginRes = $this->get('/sso/login');
        $loginRes->assertStatus(302);

        $location = (string) $loginRes->headers->get('Location');
        $this->assertStringStartsWith('https://jurnalguru.an.my.id/sso/authorize?', $location);
        parse_str((string) parse_url($location, PHP_URL_QUERY), $query);
        $this->assertSame('web_utama', $query['client_id'] ?? null);
        $this->assertSame(route('sso.callback'), $query['redirect_uri'] ?? null);
        $this->assertNotEmpty($query['state'] ?? null);

        // Callback dengan state berbeda ditolak (proteksi CSRF)
        $badCallback = $this->get('/sso/callback?code=dummy-code&state=wrong-state-value');
        $badCallback->assertRedirect('/guru/login');
        $badCallback->assertSessionHas('sso_error');
        $this->assertGuest();
    }

    public function test_sso_rejects_admin_role_from_idp_and_protects_local_admin_accounts(): void
    {
        $this->enableSso();

        DB::beginTransaction();
        try {
            $localAdmin = User::where('role', 'admin')->first();
            $this->assertNotNull($localAdmin);
            $originalPassword = $localAdmin->password;

            // 1. Callback error=role_not_allowed dari IdP menampilkan pesan ramah di /guru/login
            $redirectRes1 = $this->get('/sso/login');
            parse_str((string) parse_url((string) $redirectRes1->headers->get('Location'), PHP_URL_QUERY), $q1);

            $this->get('/sso/callback?'.http_build_query([
                'error' => 'role_not_allowed',
                'state' => $q1['state'],
            ]))
                ->assertRedirect('/guru/login')
                ->assertSessionHas('sso_error', 'SSO hanya diperuntukkan bagi akun Guru. Akun Administrator login secara terpisah pada masing-masing website.');
            $this->assertGuest();

            // 2. Payload IdP dengan role=admin tetap ditolak di SP (defense-in-depth)
            Http::fake([
                'https://jurnalguru.an.my.id/sso/exchange' => Http::sequence()
                    ->push([
                        'user' => [
                            'id' => 9901,
                            'name' => 'Admin IdP',
                            'email' => 'admin.idp@smpn2lemahabang.sch.id',
                            'role' => 'admin',
                            'is_active' => true,
                        ],
                    ], 200)
                    ->push([
                        'user' => [
                            'id' => 9902,
                            'name' => 'Guru Email Sama Admin',
                            'email' => $localAdmin->email,
                            'role' => 'guru',
                            'is_active' => true,
                        ],
                    ], 200),
            ]);

            $redirectRes2 = $this->get('/sso/login');
            parse_str((string) parse_url((string) $redirectRes2->headers->get('Location'), PHP_URL_QUERY), $q2);

            $this->get('/sso/callback?'.http_build_query([
                'code' => 'code-admin-role',
                'state' => $q2['state'],
            ]))
                ->assertRedirect('/guru/login')
                ->assertSessionHas('sso_error');
            $this->assertGuest();
            $this->assertNull(User::where('sso_user_id', 9901)->first());

            // 3. Akun guru IdP yang memakai email sama dengan Admin lokal Website Utama ditolak agar Admin lokal tidak tertimpa/demote
            $redirectRes3 = $this->get('/sso/login');
            parse_str((string) parse_url((string) $redirectRes3->headers->get('Location'), PHP_URL_QUERY), $q3);

            $this->get('/sso/callback?'.http_build_query([
                'code' => 'code-email-collision-admin',
                'state' => $q3['state'],
            ]))
                ->assertRedirect('/guru/login')
                ->assertSessionHas('sso_error');
            $this->assertGuest();

            $localAdmin->refresh();
            $this->assertSame('admin', $localAdmin->role);
            $this->assertNull($localAdmin->sso_user_id);
            $this->assertSame($originalPassword, $localAdmin->password);

            // 4. Admin lokal yang sudah login dan mengakses /sso/login tetap dipertahankan di /admin tanpa dialihkan ke IdP
            $this->actingAs($localAdmin)
                ->get('/sso/login')
                ->assertRedirect('/admin');
            $this->assertAuthenticatedAs($localAdmin);
        } finally {
            DB::rollBack();
        }
    }

    public function test_sso_callback_links_existing_guru_and_jit_provisions_new_guru_with_email_sync(): void
    {
        $this->enableSso();
        $signatures = app(SsoSignatureService::class);

        DB::beginTransaction();
        try {
            $existingGuru = User::where('role', 'guru')->first();
            $this->assertNotNull($existingGuru);

            Http::fake([
                'https://jurnalguru.an.my.id/sso/exchange' => Http::sequence()
                    ->push([
                        'user' => [
                            'id' => 9910,
                            'name' => $existingGuru->name,
                            'email' => $existingGuru->email,
                            'role' => 'guru',
                            'nip' => '198901012015011010',
                            'subject' => 'Matematika',
                            'phone' => '081200001111',
                            'is_active' => true,
                        ],
                    ], 200)
                    ->push([
                        'user' => [
                            'id' => 9955,
                            'name' => 'Guru Baru SSO, S.Pd.',
                            'email' => 'guru.baru.sso@smpn2lemahabang.sch.id',
                            'role' => 'guru',
                            'nip' => '199505052024011005',
                            'subject' => 'Informatika',
                            'phone' => '085712345678',
                            'is_active' => true,
                        ],
                    ], 200)
                    ->push([
                        'user' => [
                            'id' => 9955,
                            'name' => 'Guru Baru SSO, M.Pd.',
                            'email' => 'guru.updated.sso@smpn2lemahabang.sch.id',
                            'role' => 'guru',
                            'nip' => '199505052024011005',
                            'subject' => 'Informatika',
                            'phone' => '085712345678',
                            'is_active' => true,
                        ],
                    ], 200),
            ]);

            // 1. Linking guru eksisting via email (tanpa duplikasi)
            $r1 = $this->get('/sso/login');
            parse_str((string) parse_url((string) $r1->headers->get('Location'), PHP_URL_QUERY), $q1);

            $this->get('/sso/callback?'.http_build_query([
                'code' => 'valid-code-existing-guru',
                'state' => $q1['state'],
            ]))->assertRedirect('/guru');

            $this->assertAuthenticatedAs($existingGuru);
            $this->assertTrue((bool) session('auth_via_sso'));
            $existingGuru->refresh();
            $this->assertSame(9910, (int) $existingGuru->sso_user_id);
            $this->assertSame('guru', $existingGuru->role);

            Http::assertSent(function (HttpClientRequest $request) use ($signatures): bool {
                $ts = $request->header('X-SSO-Timestamp')[0] ?? null;
                $sig = $request->header('X-SSO-Signature')[0] ?? null;

                return $request->url() === 'https://jurnalguru.an.my.id/sso/exchange'
                    && $signatures->verify($request->body(), $ts, $sig, $this->secret, 60);
            });

            // 2. JIT provisioning untuk guru baru
            auth()->logout();
            session()->flush();

            $r2 = $this->get('/sso/login');
            parse_str((string) parse_url((string) $r2->headers->get('Location'), PHP_URL_QUERY), $q2);

            $this->get('/sso/callback?'.http_build_query([
                'code' => 'valid-code-new-guru',
                'state' => $q2['state'],
            ]))->assertRedirect('/guru');

            $createdUser = User::where('sso_user_id', 9955)->first();
            $this->assertNotNull($createdUser);
            $this->assertSame('guru.baru.sso@smpn2lemahabang.sch.id', $createdUser->email);
            $this->assertSame('guru', $createdUser->role);

            // 3. Sinkronisasi perubahan email via sso_user_id tanpa duplikat
            auth()->logout();
            session()->flush();

            $r3 = $this->get('/sso/login');
            parse_str((string) parse_url((string) $r3->headers->get('Location'), PHP_URL_QUERY), $q3);

            $this->get('/sso/callback?'.http_build_query([
                'code' => 'valid-code-updated-guru',
                'state' => $q3['state'],
            ]))->assertRedirect('/guru');

            $this->assertSame(1, User::where('sso_user_id', 9955)->count());
            $createdUser->refresh();
            $this->assertSame('guru.updated.sso@smpn2lemahabang.sch.id', $createdUser->email);
            $this->assertSame('Guru Baru SSO, M.Pd.', $createdUser->name);
        } finally {
            DB::rollBack();
        }
    }

    public function test_single_logout_only_applies_to_guru_sso_and_never_affects_local_admin(): void
    {
        $this->enableSso(singleLogout: true);
        $signatures = app(SsoSignatureService::class);

        $admin = User::where('role', 'admin')->first();
        $guru = User::where('role', 'guru')->first();
        $this->assertNotNull($admin);
        $this->assertNotNull($guru);

        // 1a. Logout sesi Guru yang login langsung lewat UI /guru/login (tanpa sesi browser IdP) tetap lokal di /guru/login
        $directLogoutRes = $this->actingAs($guru)
            ->withSession(['auth_via_sso' => true, 'sso_idp_session_active' => false])
            ->post('/guru/logout');
        $directLogoutRes->assertRedirect('/guru/login');
        $this->assertGuest();

        // 1b. Logout sesi SSO Guru yang memiliki sesi browser IdP aktif me-redirect ke IdP /sso/logout bertanda tangan HMAC
        $ssoLogoutRes = $this->actingAs($guru)
            ->withSession(['auth_via_sso' => true, 'sso_idp_session_active' => true])
            ->post('/guru/logout');

        $ssoLogoutRes->assertStatus(302);
        $location = (string) $ssoLogoutRes->headers->get('Location');
        $this->assertStringStartsWith('https://jurnalguru.an.my.id/sso/logout?', $location);
        parse_str((string) parse_url($location, PHP_URL_QUERY), $query);
        $this->assertTrue($signatures->verifySignedLogout(
            (string) ($query['client_id'] ?? ''),
            (string) ($query['post_logout_redirect_uri'] ?? ''),
            $query['ts'] ?? null,
            $query['sig'] ?? null,
            $this->secret,
            60
        ));
        $this->assertGuest();

        // 2. Logout Admin dari /admin/logout selalu lokal di /admin/login (tidak pernah ke IdP)
        $localLogoutRes = $this->actingAs($admin)
            ->withSession(['auth_via_sso' => true])
            ->post('/admin/logout');
        $localLogoutRes->assertRedirect('/admin/login');
        $this->assertGuest();

        // 3. Front-channel logout dari IdP menolak signature palsu & redirect liar
        $this->actingAs($guru)
            ->get('/sso/logout?'.http_build_query([
                'client_id' => 'web_utama',
                'post_logout_redirect_uri' => 'https://jurnalguru.an.my.id/login',
                'ts' => time(),
                'sig' => 'tampered-signature',
            ]))
            ->assertStatus(403);

        $evilUrl = $signatures->buildSignedLogoutUrl(
            '/sso/logout',
            'web_utama',
            'https://evil.example/phish',
            $this->secret
        );
        $this->actingAs($guru)->get($evilUrl)->assertStatus(403);

        // 4. Front-channel logout valid dari IdP membersihkan sesi Guru SSO
        $validSloUrl = $signatures->buildSignedLogoutUrl(
            '/sso/logout',
            'web_utama',
            'https://jurnalguru.an.my.id/login',
            $this->secret
        );
        $this->actingAs($guru)
            ->withSession(['auth_via_sso' => true])
            ->get($validSloUrl)
            ->assertRedirect('https://jurnalguru.an.my.id/login');
        $this->assertGuest();

        // 5. Front-channel logout dari IdP TIDAK melogout sesi Admin lokal Website Utama
        $this->actingAs($admin)
            ->get($validSloUrl)
            ->assertRedirect('https://jurnalguru.an.my.id/login');
        $this->assertAuthenticatedAs($admin);
    }
}
