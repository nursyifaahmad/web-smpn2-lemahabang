<?php

namespace App\Filament\Resources\CbtStudentAttempts\Pages;

use App\Filament\Resources\CbtStudentAttempts\CbtStudentAttemptResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCbtStudentAttempt extends CreateRecord
{
    protected static string $resource = CbtStudentAttemptResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
