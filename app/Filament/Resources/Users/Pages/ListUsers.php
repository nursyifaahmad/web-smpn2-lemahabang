<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use App\Models\User;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;

    public function getSubheading(): ?string
    {
        $used = User::adminCount();
        $max = User::MAX_ADMIN_ACCOUNTS;
        $remaining = User::remainingAdminSlots();

        if ($remaining > 0) {
            return "Kuota Admin Utama Website: {$used} / {$max} akun (tersisa {$remaining} slot). Akun Guru dibuat dan dikelola terpusat di Portal Administrasi Guru.";
        }

        return "Kuota Admin Utama Website penuh ({$used} / {$max} akun). Akun tertaut SSO tidak dapat dihapus dari Website Utama dan dikelola terpusat di Portal Administrasi Guru.";
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Buat Akun Admin'),
        ];
    }
}
