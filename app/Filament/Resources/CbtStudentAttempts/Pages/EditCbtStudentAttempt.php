<?php

namespace App\Filament\Resources\CbtStudentAttempts\Pages;

use App\Filament\Resources\CbtStudentAttempts\CbtStudentAttemptResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCbtStudentAttempt extends EditRecord
{
    protected static string $resource = CbtStudentAttemptResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
