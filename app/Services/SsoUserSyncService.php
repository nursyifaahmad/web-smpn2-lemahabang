<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

class SsoUserSyncService
{
    /**
     * Sinkronkan atau buat akun lokal secara otomatis (JIT) mengikuti data IdP Web Administrasi Guru.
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

        $rawRole = mb_strtolower(trim((string) ($idpUser['role'] ?? 'guru')));
        $role = in_array($rawRole, ['admin', 'guru'], true) ? $rawRole : 'guru';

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

        // 2. Fallback berdasarkan email (case-insensitive) agar relasi materi/berita/CBT lama tetap terjaga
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

        if ($user) {
            // Jangan menimpa password lokal akun eksisting agar Login Lokal Darurat Admin tetap aman dipakai
            $user->forceFill([
                'sso_user_id' => $ssoUserId,
                'name' => $name,
                'email' => $email,
                'role' => $role,
                'nip' => $nip ?? $user->nip,
                'subject' => $subject ?? $user->subject,
                'phone' => $phone ?? $user->phone,
                'sso_synced_at' => now(),
            ])->save();

            return $user;
        }

        // 3. JIT Provisioning: buat user baru secara otomatis
        return User::query()->create([
            'sso_user_id' => $ssoUserId,
            'name' => $name,
            'email' => $email,
            'password' => Hash::make(Str::random(64)),
            'role' => $role,
            'nip' => $nip,
            'subject' => $subject,
            'phone' => $phone,
            'sso_synced_at' => now(),
        ]);
    }
}
