<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\SsoSignatureService;
use Illuminate\Http\Client\Request as HttpClientRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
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

    public function test_login_pages_show_sso_button_and_preserve_admin_emergency_local_login(): void
    {
        $this->enableSso();

        // /guru/login menampilkan tombol SSO khusus Administrasi Guru tanpa form lokal darurat
        $guruLogin = $this->get('/guru/login');
        $guruLogin->assertStatus(200);
        $guruLogin->assertSee('Masuk dengan Akun Administrasi Guru (SSO)');
        $guruLogin->assertSee(route('sso.login', ['panel' => 'guru']), false);
        $guruLogin->assertDontSee('Atau Login Lokal Darurat Admin');

        // /admin/login menampilkan tombol SSO sekaligus form Login Lokal Darurat Admin
        $adminLogin = $this->get('/admin/login');
        $adminLogin->assertStatus(200);
        $adminLogin->assertSee('Masuk dengan Akun Administrasi Guru (SSO)');
        $adminLogin->assertSee(route('sso.login', ['panel' => 'admin']), false);
        $adminLogin->assertSee('Atau Login Lokal Darurat Admin');

        // Jika SSO aktif tetapi shared_secret kosong, /guru/login fallback ke form lokal agar tidak blank
        config(['sso.shared_secret' => '']);
        $fallbackGuruLogin = $this->get('/guru/login');
        $fallbackGuruLogin->assertStatus(200);
        $fallbackGuruLogin->assertDontSee('Masuk dengan Akun Administrasi Guru (SSO)');
        $fallbackGuruLogin->assertSee('type="email"', false);
    }

    public function test_sso_login_redirects_to_idp_and_callback_rejects_mismatched_state(): void
    {
        $this->enableSso();

        $loginRes = $this->get('/sso/login?panel=guru');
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

    public function test_sso_callback_links_existing_admin_without_overwriting_local_password(): void
    {
        $this->enableSso();
        $signatures = app(SsoSignatureService::class);

        DB::beginTransaction();
        try {
            $existingAdmin = User::where('role', 'admin')->first();
            $this->assertNotNull($existingAdmin);
            $originalPasswordHash = $existingAdmin->password;

            Http::fake([
                'https://jurnalguru.an.my.id/sso/exchange' => Http::response([
                    'user' => [
                        'id' => 9901,
                        'name' => 'Admin Terpadu SSO',
                        'email' => $existingAdmin->email,
                        'role' => 'admin',
                        'nip' => '198001012005011001',
                        'subject' => null,
                        'phone' => '081200001111',
                        'is_active' => true,
                    ],
                ], 200),
            ]);

            $redirectRes = $this->get('/sso/login?panel=admin');
            parse_str((string) parse_url((string) $redirectRes->headers->get('Location'), PHP_URL_QUERY), $query);

            $callbackRes = $this->get('/sso/callback?'.http_build_query([
                'code' => 'valid-auth-code-admin',
                'state' => $query['state'],
            ]));

            $callbackRes->assertRedirect('/admin');
            $this->assertAuthenticatedAs($existingAdmin);
            $this->assertTrue((bool) session('auth_via_sso'));

            $existingAdmin->refresh();
            $this->assertSame(9901, (int) $existingAdmin->sso_user_id);
            $this->assertSame('Admin Terpadu SSO', $existingAdmin->name);
            // Password lokal darurat tidak boleh tertimpa oleh sinkronisasi SSO
            $this->assertSame($originalPasswordHash, $existingAdmin->password);

            Http::assertSent(function (HttpClientRequest $request) use ($signatures): bool {
                $ts = $request->header('X-SSO-Timestamp')[0] ?? null;
                $sig = $request->header('X-SSO-Signature')[0] ?? null;

                return $request->url() === 'https://jurnalguru.an.my.id/sso/exchange'
                    && $signatures->verify($request->body(), $ts, $sig, $this->secret, 60);
            });
        } finally {
            DB::rollBack();
        }
    }

    public function test_sso_callback_jit_provisions_new_guru_syncs_email_change_and_redirects_guru_safely(): void
    {
        $this->enableSso();

        DB::beginTransaction();
        try {
            Http::fake([
                'https://jurnalguru.an.my.id/sso/exchange' => Http::sequence()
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

            // 1. Login pertama kali untuk guru baru (JIT Provisioning) via /sso/login?panel=admin
            $redirectRes = $this->get('/sso/login?panel=admin');
            parse_str((string) parse_url((string) $redirectRes->headers->get('Location'), PHP_URL_QUERY), $query);

            $callbackRes = $this->get('/sso/callback?'.http_build_query([
                'code' => 'valid-code-new-guru',
                'state' => $query['state'],
            ]));

            // Guru yang mencoba masuk lewat panel admin diarahkan aman ke /guru (bukan 403)
            $callbackRes->assertRedirect('/guru');

            $createdUser = User::where('sso_user_id', 9955)->first();
            $this->assertNotNull($createdUser);
            $this->assertSame('guru.baru.sso@smpn2lemahabang.sch.id', $createdUser->email);
            $this->assertSame('guru', $createdUser->role);
            $this->assertSame('Informatika', $createdUser->subject);

            // 2. Guru mengganti email di Jurnal Guru -> login ulang menyinkronkan baris yang sama (tanpa duplikat)
            auth()->logout();
            session()->flush();

            $redirectRes2 = $this->get('/sso/login?panel=guru');
            parse_str((string) parse_url((string) $redirectRes2->headers->get('Location'), PHP_URL_QUERY), $query2);

            $this->get('/sso/callback?'.http_build_query([
                'code' => 'valid-code-updated-guru',
                'state' => $query2['state'],
            ]))->assertRedirect('/guru');

            $this->assertSame(1, User::where('sso_user_id', 9955)->count());
            $createdUser->refresh();
            $this->assertSame('guru.updated.sso@smpn2lemahabang.sch.id', $createdUser->email);
            $this->assertSame('Guru Baru SSO, M.Pd.', $createdUser->name);
        } finally {
            DB::rollBack();
        }
    }

    public function test_single_logout_both_directions_and_local_admin_logout_stays_local(): void
    {
        $this->enableSso(singleLogout: true);
        $signatures = app(SsoSignatureService::class);

        $admin = User::where('role', 'admin')->first();
        $guru = User::where('role', 'guru')->first();
        $this->assertNotNull($admin);
        $this->assertNotNull($guru);

        // 1. Logout sesi SSO dari /guru/logout me-redirect ke IdP /sso/logout bertanda tangan HMAC
        $ssoLogoutRes = $this->actingAs($guru)
            ->withSession(['auth_via_sso' => true])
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

        // 2. Logout sesi lokal darurat Admin (tanpa auth_via_sso) tetap lokal di /admin/login
        $localLogoutRes = $this->actingAs($admin)->post('/admin/logout');
        $localLogoutRes->assertRedirect('/admin/login');
        $this->assertGuest();

        // 3. Front-channel logout dari IdP menolak signature palsu & redirect eksternal liar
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

        // 4. Front-channel logout valid dari IdP membersihkan sesi lokal & kembali ke IdP /login
        $validSloUrl = $signatures->buildSignedLogoutUrl(
            '/sso/logout',
            'web_utama',
            'https://jurnalguru.an.my.id/login',
            $this->secret
        );
        $this->actingAs($guru)
            ->get($validSloUrl)
            ->assertRedirect('https://jurnalguru.an.my.id/login');
        $this->assertGuest();
    }
}
