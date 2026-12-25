<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use App\Models\User;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Admin Website Utama hanya diperbolehkan membuat akun peran Admin Utama Website (non-SSO)
        $data['role'] = 'admin';
        $data['sso_user_id'] = null;
        $data['sso_synced_at'] = null;
        $data['subject'] = null;

        return $data;
    }

    protected function beforeCreate(): void
    {
        if (! User::canCreateMoreAdmins()) {
            Notification::make()
                ->title('Kuota Admin Penuh')
                ->body('Batas maksimal ' . User::MAX_ADMIN_ACCOUNTS . ' akun Admin Utama Website telah tercapai.')
                ->danger()
                ->send();

            $this->halt();
        }
    }

    protected function handleRecordCreation(array $data): Model
    {
        return DB::transaction(function () use ($data): Model {
            $currentAdmins = User::query()
                ->where('role', 'admin')
                ->lockForUpdate()
                ->count();

            if ($currentAdmins >= User::MAX_ADMIN_ACCOUNTS) {
                Notification::make()
                    ->title('Kuota Admin Penuh')
                    ->body('Batas maksimal ' . User::MAX_ADMIN_ACCOUNTS . ' akun Admin Utama Website telah tercapai.')
                    ->danger()
                    ->send();

                $this->halt();
            }

            $data['role'] = 'admin';
            $data['sso_user_id'] = null;
            $data['sso_synced_at'] = null;
            $data['subject'] = null;

            return parent::handleRecordCreation($data);
        });
    }
}
