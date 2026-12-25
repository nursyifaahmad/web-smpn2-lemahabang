<?php

namespace App\Http\Controllers;

use App\Services\CbtRosterSyncService;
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
        private readonly SsoUserSyncService $userSync,
        private readonly CbtRosterSyncService $rosterSync
    ) {}

    public function login(Request $request): RedirectResponse
    {
        if (! $this->isSsoConfigured()) {
            return $this->redirectWithError(
                'Fitur SSO Administrasi Guru belum diaktifkan atau konfigurasi server belum lengkap.'
            );
        }

        if (Auth::check()) {
            $user = Auth::user();
            if ($user?->isGuru()) {
                return redirect('/guru');
            }

            if ($user?->isAdmin()) {
                Notification::make()
                    ->warning()
                    ->title('SSO Khusus Akun Guru')
                    ->body('Anda sedang masuk sebagai Admin lokal Website Utama. Keluar terlebih dahulu jika ingin masuk memakai akun Guru SSO.')
                    ->send();

                return redirect('/admin');
            }
        }

        $state = Str::random(40);
        $request->session()->put('sso_auth', [
            'state' => $state,
            'created_at' => time(),
        ]);

        $authorizeUrl = config('sso.idp_url') . '/sso/authorize?' . http_build_query([
            'client_id' => config('sso.client_id'),
            'redirect_uri' => route('sso.callback'),
            'state' => $state,
        ]);

        return redirect()
            ->away($authorizeUrl)
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, private');
    }

    public function callback(Request $request): RedirectResponse
    {
        $ssoAuth = $request->session()->pull('sso_auth');

        if (! $this->isSsoConfigured()) {
            return $this->redirectWithError('SSO Administrasi Guru tidak aktif.');
        }

        $state = trim((string) $request->query('state', ''));
        $error = trim((string) $request->query('error', ''));
        $code = trim((string) $request->query('code', ''));

        if (
            ! is_array($ssoAuth)
            || $state === ''
            || ! hash_equals((string) ($ssoAuth['state'] ?? ''), $state)
            || (time() - (int) ($ssoAuth['created_at'] ?? 0)) > 300
        ) {
            return $this->redirectWithError(
                'Sesi autentikasi SSO tidak valid atau sudah kedaluwarsa. Silakan coba masuk kembali.'
            );
        }

        if ($error !== '') {
            $message = match ($error) {
                'role_not_allowed' => 'SSO hanya diperuntukkan bagi akun Guru. Akun Administrator login secara terpisah pada masing-masing website.',
                default => 'Login SSO dibatalkan atau ditolak oleh Web Administrasi Guru.',
            };

            return $this->redirectWithError($message);
        }

        if ($code === '') {
            return $this->redirectWithError(
                'Kode otorisasi SSO tidak ditemukan. Silakan coba masuk kembali.'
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
                ->post(config('sso.idp_url') . '/sso/exchange');
        } catch (Throwable $e) {
            report($e);

            return $this->redirectWithError(
                'Gagal terhubung ke server Web Administrasi Guru. Silakan coba beberapa saat lagi.'
            );
        }

        if (! $response->successful()) {
            $errorCode = (string) ($response->json('error') ?? '');
            $message = match ($errorCode) {
                'role_not_allowed' => 'SSO hanya diperuntukkan bagi akun Guru. Akun Administrator login secara terpisah pada masing-masing website.',
                'user_inactive' => 'Akun Anda sedang dinonaktifkan di Administrasi Guru. Hubungi Administrator.',
                'code_expired', 'code_already_used' => 'Kode login SSO telah kedaluwarsa atau sudah digunakan. Silakan coba masuk kembali.',
                'invalid_signature', 'invalid_client' => 'Konfigurasi kunci SSO antar server tidak cocok. Hubungi Administrator.',
                default => 'Verifikasi login SSO ditolak oleh server Administrasi Guru.',
            };

            return $this->redirectWithError($message);
        }

        $idpUser = $response->json('user');
        if (! is_array($idpUser)) {
            return $this->redirectWithError('Respons data pengguna dari Administrasi Guru tidak valid.');
        }

        try {
            $user = $this->userSync->syncFromIdp($idpUser);
        } catch (RuntimeException $e) {
            return $this->redirectWithError($e->getMessage());
        }

        Auth::login($user, true);
        $request->session()->regenerate();
        $request->session()->put('auth_via_sso', true);
        $request->session()->put('sso_idp_session_active', true);

        $this->rosterSync->syncForTeacherSafely($user);

        return redirect('/guru');
    }

    public function toIdp(Request $request): RedirectResponse
    {
        $idpUrl = rtrim((string) config('sso.idp_url'), '/');
        if ($idpUrl === '') {
            abort(404);
        }

        $user = Auth::user();
        if (! $this->isSsoConfigured() || ! $user || ! $user->isGuru() || ! $user->isSsoLinked()) {
            return redirect()
                ->away($idpUrl)
                ->header('Cache-Control', 'no-store, no-cache, must-revalidate, private');
        }

        $payload = [
            'client_id' => (string) config('sso.client_id'),
            'sso_user_id' => (int) $user->sso_user_id,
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
                ->post($idpUrl . '/sso/handoff');
        } catch (Throwable $e) {
            report($e);

            return redirect()
                ->away($idpUrl)
                ->header('Cache-Control', 'no-store, no-cache, must-revalidate, private');
        }

        $code = $response->successful() ? trim((string) ($response->json('code') ?? '')) : '';
        if ($code === '') {
            return redirect()
                ->away($idpUrl)
                ->header('Cache-Control', 'no-store, no-cache, must-revalidate, private');
        }

        $request->session()->put('sso_idp_session_active', true);

        $handoffUrl = $idpUrl . '/sso/handoff-login?' . http_build_query([
            'client_id' => (string) config('sso.client_id'),
            'code' => $code,
        ]);

        return redirect()
            ->away($handoffUrl)
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, private');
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

        // Lindungi sesi Admin lokal Website Utama agar tidak ikut ter-logout oleh Single Logout Guru
        $isLocalAdminSession = Auth::check()
            && Auth::user()?->isAdmin()
            && ! $request->session()->get('auth_via_sso', false);

        if (! $isLocalAdminSession) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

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

    private function redirectWithError(string $message): RedirectResponse
    {
        return redirect('/guru/login')->with('sso_error', $message);
    }

    private function isAllowedIdpReturnUri(string $uri): bool
    {
        $idpBase = rtrim((string) config('sso.idp_url', ''), '/');
        if ($idpBase === '' || $uri === '') {
            return false;
        }

        return $uri === $idpBase || str_starts_with($uri, $idpBase . '/');
    }
}
