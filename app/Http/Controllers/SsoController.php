<?php

namespace App\Http\Controllers;

use App\Services\SsoSignatureService;
use App\Services\SsoUserSyncService;
use Filament\Notifications\Notification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class SsoController extends Controller
{
    public function __construct(
        private readonly SsoSignatureService $signatures,
        private readonly SsoUserSyncService $userSync
    ) {}

    public function login(Request $request): RedirectResponse
    {
        $panel = $this->normalizePanel((string) $request->query('panel', 'guru'));

        if (! $this->isSsoConfigured()) {
            return $this->redirectWithError(
                $panel,
                'Fitur SSO Administrasi Guru belum diaktifkan atau konfigurasi server belum lengkap.'
            );
        }

        if (Auth::check()) {
            $user = Auth::user();
            if ($panel === 'admin' && $user?->isAdmin()) {
                return redirect('/admin');
            }
            if ($panel === 'guru' && $user && in_array($user->role, ['guru', 'admin'], true)) {
                return redirect('/guru');
            }
        }

        $state = Str::random(40);
        $request->session()->put('sso_auth', [
            'state' => $state,
            'panel' => $panel,
            'created_at' => time(),
        ]);

        $authorizeUrl = config('sso.idp_url').'/sso/authorize?'.http_build_query([
            'client_id' => config('sso.client_id'),
            'redirect_uri' => route('sso.callback'),
            'state' => $state,
            'panel' => $panel,
        ]);

        return redirect()
            ->away($authorizeUrl)
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, private');
    }

    public function callback(Request $request): RedirectResponse
    {
        $ssoAuth = $request->session()->pull('sso_auth');
        $panel = is_array($ssoAuth) ? $this->normalizePanel((string) ($ssoAuth['panel'] ?? 'guru')) : 'guru';

        if (! $this->isSsoConfigured()) {
            return $this->redirectWithError($panel, 'SSO Administrasi Guru tidak aktif.');
        }

        $code = trim((string) $request->query('code', ''));
        $state = trim((string) $request->query('state', ''));

        if (
            ! is_array($ssoAuth)
            || $code === ''
            || $state === ''
            || ! hash_equals((string) ($ssoAuth['state'] ?? ''), $state)
            || (time() - (int) ($ssoAuth['created_at'] ?? 0)) > 300
        ) {
            return $this->redirectWithError(
                $panel,
                'Sesi autentikasi SSO tidak valid atau sudah kedaluwarsa. Silakan coba masuk kembali.'
            );
        }

        $payload = [
            'client_id' => (string) config('sso.client_id'),
            'code' => $code,
            'redirect_uri' => route('sso.callback'),
        ];

        $rawBody = json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
        $timestamp = time();
        $signature = $this->signatures->sign($rawBody, $timestamp, (string) config('sso.shared_secret'));

        try {
            $response = Http::timeout((int) config('sso.timeout', 10))
                ->withOptions(['verify' => (bool) config('sso.verify_ssl', true)])
                ->withHeaders([
                    'Accept' => 'application/json',
                    'X-SSO-Timestamp' => (string) $timestamp,
                    'X-SSO-Signature' => $signature,
                ])
                ->withBody($rawBody, 'application/json')
                ->post(config('sso.idp_url').'/sso/exchange');
        } catch (Throwable $e) {
            report($e);

            $hint = $panel === 'admin'
                ? ' Admin tetap dapat menggunakan form Login Lokal Darurat di bawah.'
                : '';

            return $this->redirectWithError(
                $panel,
                'Gagal terhubung ke server Administrasi Guru.'.$hint
            );
        }

        if (! $response->successful()) {
            $errorCode = (string) ($response->json('error') ?? '');
            $message = match ($errorCode) {
                'user_inactive' => 'Akun Anda sedang dinonaktifkan di Administrasi Guru. Hubungi Administrator.',
                'code_expired', 'code_already_used' => 'Kode login SSO telah kedaluwarsa atau sudah digunakan. Silakan coba masuk kembali.',
                'invalid_signature', 'invalid_client' => 'Konfigurasi kunci SSO antar server tidak cocok. Hubungi Administrator.',
                default => 'Verifikasi login SSO ditolak oleh server Administrasi Guru.',
            };

            return $this->redirectWithError($panel, $message);
        }

        $idpUser = $response->json('user');
        if (! is_array($idpUser)) {
            return $this->redirectWithError($panel, 'Respons data pengguna dari Administrasi Guru tidak valid.');
        }

        try {
            $user = $this->userSync->syncFromIdp($idpUser);
        } catch (RuntimeException $e) {
            return $this->redirectWithError($panel, $e->getMessage());
        }

        Auth::login($user, true);
        $request->session()->regenerate();
        $request->session()->put('auth_via_sso', true);

        if ($panel === 'admin') {
            if ($user->isAdmin()) {
                return redirect('/admin');
            }

            Notification::make()
                ->info()
                ->title('Dialihkan ke Portal Guru')
                ->body('Akun Anda terdaftar dengan peran Guru sehingga langsung diarahkan ke Portal Guru.')
                ->send();

            return redirect('/guru');
        }

        return redirect('/guru');
    }

    public function logout(Request $request): RedirectResponse
    {
        if (! $this->isSsoConfigured()) {
            abort(404);
        }

        $clientId = trim((string) $request->query('client_id', ''));
        $postLogoutRedirectUri = trim((string) $request->query('post_logout_redirect_uri', ''));
        $timestamp = $request->query('ts');
        $signature = is_string($request->query('sig')) ? $request->query('sig') : null;

        if ($clientId !== (string) config('sso.client_id')) {
            abort(403, 'Client SSO tidak valid.');
        }

        if (! $this->isAllowedIdpReturnUri($postLogoutRedirectUri)) {
            abort(403, 'URL tujuan setelah logout SSO tidak diizinkan.');
        }

        $ttl = (int) config('sso.signature_ttl_seconds', 60);
        if (! $this->signatures->verifySignedLogout(
            $clientId,
            $postLogoutRedirectUri,
            $timestamp,
            $signature,
            (string) config('sso.shared_secret'),
            $ttl
        )) {
            abort(403, 'Tanda tangan logout SSO tidak valid atau kedaluwarsa.');
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->away($postLogoutRedirectUri)
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, private');
    }

    private function isSsoConfigured(): bool
    {
        return (bool) config('sso.enabled')
            && trim((string) config('sso.idp_url')) !== ''
            && trim((string) config('sso.shared_secret')) !== '';
    }

    private function normalizePanel(string $panel): string
    {
        return $panel === 'admin' ? 'admin' : 'guru';
    }

    private function redirectWithError(string $panel, string $message): RedirectResponse
    {
        $loginPath = $panel === 'admin' ? '/admin/login' : '/guru/login';

        return redirect($loginPath)->with('sso_error', $message);
    }

    private function isAllowedIdpReturnUri(string $uri): bool
    {
        $idpBase = rtrim((string) config('sso.idp_url', ''), '/');
        if ($idpBase === '' || $uri === '') {
            return false;
        }

        return $uri === $idpBase || str_starts_with($uri, $idpBase.'/');
    }
}
