<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->visible(fn (): bool => UserResource::canDelete($this->record))
                ->authorize(fn (): bool => UserResource::canDelete($this->record)),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        /** @var User $record */
        $record = $this->record;

        // Kunci peran agar tidak dapat diubah antara guru <-> admin melalui halaman edit
        $data['role'] = $record->role;

        // Lindungi kredensial & identitas SSO agar tetap sinkron dari Portal Administrasi Guru
        if ($record->isSsoLinked()) {
            unset($data['email'], $data['password'], $data['sso_user_id'], $data['sso_synced_at']);
        }

        return $data;
    }
}
