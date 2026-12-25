<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, User $record): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() && User::canCreateMoreAdmins();
    }

    public function update(User $user, User $record): bool
    {
        if (! $user->isAdmin()) {
            return false;
        }

        // Akun tertaut SSO bersifat Hanya Lihat (Read-Only) di Website Utama; perubahan dikelola terpusat di Portal Administrasi Guru
        if ($record->isSsoLinked()) {
            return false;
        }

        return true;
    }

    public function delete(User $user, User $record): bool
    {
        if (! $user->isAdmin()) {
            return false;
        }

        // Akun tertaut SSO dikelola terpusat di Portal Administrasi Guru dan tidak boleh dihapus dari Website Utama
        if ($record->isSsoLinked()) {
            return false;
        }

        // Mencegah Admin menghapus akunnya sendiri yang sedang aktif login
        if ($user->getKey() === $record->getKey()) {
            return false;
        }

        // Mencegah menghapus satu-satunya akun Admin yang tersisa
        if ($record->isAdmin() && User::adminCount() <= 1) {
            return false;
        }

        return true;
    }

    public function deleteAny(User $user): bool
    {
        return $user->isAdmin();
    }
}
