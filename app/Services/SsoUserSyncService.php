<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

class SsoUserSyncService
{
    /**
     * Sinkronkan atau buat akun Guru lokal secara otomatis (JIT) mengikuti data IdP Web Administrasi Guru.
     * Akun Admin dipisahkan sepenuhnya dan tidak diperbolehkan masuk/ditautkan melalui SSO.
     *
     * @param  array<string, mixed>  $idpUser
     */
    public function syncFromIdp(array $idpUser): User
    {
        $ssoUserId = isset($idpUser['id']) && is_numeric($idpUser['id']) ? (int) $idpUser['id'] : 0;
        $email = mb_strtolower(trim((string) ($idpUser['email'] ?? '')));
        $name = trim((string) ($idpUser['name'] ?? ''));
        $isActive = (bool) ($idpUser['is_active'] ?? true);

        if ($ssoUserId <= 0 || $email === '' || $name === '') {
            throw new RuntimeException('Data profil pengguna dari Administrasi Guru tidak lengkap.');
        }

        if (! $isActive) {
            throw new RuntimeException('Akun Anda sedang dinonaktifkan di Administrasi Guru. Hubungi Administrator.');
        }

        // Lapis 3a: SSO hanya mengizinkan role 'guru'
        $rawRole = mb_strtolower(trim((string) ($idpUser['role'] ?? '')));
        if ($rawRole !== 'guru') {
            throw new RuntimeException('SSO hanya diperuntukkan bagi akun Guru. Akun Administrator login secara terpisah pada masing-masing website.');
        }

        $nip = isset($idpUser['nip']) && trim((string) $idpUser['nip']) !== ''
            ? trim((string) $idpUser['nip'])
            : null;
        $subject = isset($idpUser['subject']) && trim((string) $idpUser['subject']) !== ''
            ? trim((string) $idpUser['subject'])
            : (isset($idpUser['default_subject']) && trim((string) $idpUser['default_subject']) !== ''
                ? trim((string) $idpUser['default_subject'])
                : null);
        $phone = isset($idpUser['phone']) && trim((string) $idpUser['phone']) !== ''
            ? trim((string) $idpUser['phone'])
            : null;

        // 1. Cari berdasarkan sso_user_id
        $user = User::query()->where('sso_user_id', $ssoUserId)->first();

        // 2. Fallback berdasarkan email (case-insensitive) agar relasi materi/CBT Guru lama tetap terjaga
        if (! $user) {
            $user = User::query()->whereRaw('LOWER(email) = ?', [$email])->first();

            if ($user && $user->sso_user_id !== null && (int) $user->sso_user_id !== $ssoUserId) {
                throw new RuntimeException('Email akun ini sudah tertaut ke akun SSO lain di Website Utama. Hubungi Administrator.');
            }
        } else {
            $emailOwner = User::query()
                ->whereRaw('LOWER(email) = ?', [$email])
                ->where('id', '!=', $user->id)
                ->first();

            if ($emailOwner) {
                throw new RuntimeException('Email baru Anda bentrok dengan akun lain di Website Utama. Hubungi Administrator.');
            }
        }

        // Lapis 3b: Lindungi mutlak akun Admin lokal Website Utama agar tidak pernah ditautkan/diubah menjadi Guru via SSO
        if ($user && $user->isAdmin()) {
            throw new RuntimeException('Email ini terdaftar sebagai akun Admin lokal Website Utama dan tidak dapat ditautkan dengan SSO Guru.');
        }

        if ($user) {
            $user->forceFill([
                'sso_user_id' => $ssoUserId,
                'name' => $name,
                'email' => $email,
                'role' => 'guru',
                'nip' => $nip ?? $user->nip,
                'subject' => $subject ?? $user->subject,
                'phone' => $phone ?? $user->phone,
                'sso_synced_at' => now(),
            ])->save();

            return $user;
        }

        // 3. JIT Provisioning: buat akun Guru baru secara otomatis
        return User::query()->create([
            'sso_user_id' => $ssoUserId,
            'name' => $name,
            'email' => $email,
            'password' => Hash::make(Str::random(64)),
            'role' => 'guru',
            'nip' => $nip,
            'subject' => $subject,
            'phone' => $phone,
            'sso_synced_at' => now(),
        ]);
    }
}
