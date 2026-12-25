<?php

namespace App\Filament\Pages\Auth;

use App\Services\CbtRosterSyncService;
use App\Services\SsoSignatureService;
use App\Services\SsoUserSyncService;
use DanHarrin\LivewireRateLimiting\Exceptions\TooManyRequestsException;
use Filament\Auth\Http\Responses\Contracts\LoginResponse;
use Filament\Auth\Pages\Login;
use Filament\Facades\Filament;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class GuruSsoLogin extends Login
{
    public function authenticate(): ?LoginResponse
    {
        if (! $this->isSsoReady()) {
            return parent::authenticate();
        }

        try {
            $this->rateLimit(5);
        } catch (TooManyRequestsException $exception) {
            $this->getRateLimitedNotification($exception)?->send();

            return null;
        }

        $data = $this->form->getState();
        $identifier = trim((string) ($data['email'] ?? ''));
        $password = (string) ($data['password'] ?? '');
        $remember = (bool) ($data['remember'] ?? false);

        $payload = [
            'client_id' => (string) config('sso.client_id'),
            'login' => $identifier,
            'password' => $password,
            'client_ip' => (string) request()->ip(),
        ];

        $rawBody = json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
        $timestamp = time();
        $signature = app(SsoSignatureService::class)->sign(
            $rawBody,
            $timestamp,
            (string) config('sso.shared_secret')
        );

        try {
            $response = Http::timeout((int) config('sso.timeout', 10))
                ->withOptions(['verify' => (bool) config('sso.verify_ssl', true)])
                ->withHeaders([
                    'Accept' => 'application/json',
                    'X-SSO-Timestamp' => (string) $timestamp,
                    'X-SSO-Signature' => $signature,
                ])
                ->withBody($rawBody, 'application/json')
                ->post(config('sso.idp_url') . '/sso/verify-credentials');
        } catch (Throwable $e) {
            report($e);

            throw ValidationException::withMessages([
                'data.email' => 'Gagal terhubung ke server Web Administrasi Guru. Silakan coba beberapa saat lagi.',
            ]);
        }

        if (! $response->successful()) {
            $errorCode = (string) ($response->json('error') ?? '');
            $retryAfter = max(1, (int) ($response->json('retry_after') ?? 60));

            $message = match ($errorCode) {
                'invalid_credentials' => 'Email / NIP atau kata sandi tidak sesuai.',
                'role_not_allowed' => 'Portal Guru hanya untuk akun Guru. Akun Administrator login secara terpisah melalui Portal Admin.',
                'user_inactive' => 'Akun Anda sedang dinonaktifkan di Web Administrasi Guru. Hubungi Administrator.',
                'rate_limited' => "Terlalu banyak percobaan login gagal. Silakan coba lagi dalam {$retryAfter} detik.",
                'invalid_signature', 'invalid_client' => 'Konfigurasi kunci SSO antar server tidak cocok. Hubungi Administrator.',
                default => 'Verifikasi login ditolak oleh server Web Administrasi Guru.',
            };

            throw ValidationException::withMessages([
                'data.email' => $message,
            ]);
        }

        $idpUser = $response->json('user');
        if (! is_array($idpUser)) {
            throw ValidationException::withMessages([
                'data.email' => 'Respons data pengguna dari Web Administrasi Guru tidak valid.',
            ]);
        }

        try {
            $user = app(SsoUserSyncService::class)->syncFromIdp($idpUser);
        } catch (RuntimeException $e) {
            throw ValidationException::withMessages([
                'data.email' => $e->getMessage(),
            ]);
        }

        if (! $this->isUserAllowedToAccessPanel($user)) {
            throw ValidationException::withMessages([
                'data.email' => 'Akun Anda tidak memiliki akses ke Portal Guru.',
            ]);
        }

        Filament::auth()->login($user, $remember);
        session()->regenerate();
        session()->put('auth_via_sso', true);
        session()->put('sso_idp_session_active', false);

        app(CbtRosterSyncService::class)->syncForTeacherSafely($user);

        return app(LoginResponse::class);
    }

    protected function getEmailFormComponent(): Component
    {
        if (! $this->isSsoReady()) {
            return parent::getEmailFormComponent();
        }

        return TextInput::make('email')
            ->label('Email atau NIP')
            ->placeholder('contoh: guru@sekolah.sch.id atau NIP')
            ->required()
            ->autocomplete('username')
            ->autofocus();
    }

    protected function getPasswordFormComponent(): Component
    {
        if (! $this->isSsoReady()) {
            return parent::getPasswordFormComponent();
        }

        return TextInput::make('password')
            ->label(__('filament-panels::auth/pages/login.form.password.label'))
            ->password()
            ->revealable(filament()->arePasswordsRevealable())
            ->autocomplete('current-password')
            ->required();
    }

    private function isSsoReady(): bool
    {
        return (bool) config('sso.enabled')
            && trim((string) config('sso.idp_url')) !== ''
            && trim((string) config('sso.shared_secret')) !== '';
    }
}
