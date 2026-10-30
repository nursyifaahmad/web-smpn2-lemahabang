<?php

namespace App\Filament\Resources\CbtExams\Pages;

use App\Filament\Resources\CbtExams\CbtExamResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCbtExam extends CreateRecord
{
    protected static string $resource = CbtExamResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
