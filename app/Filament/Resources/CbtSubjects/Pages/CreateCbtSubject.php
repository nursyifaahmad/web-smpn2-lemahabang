<?php

namespace App\Filament\Resources\CbtSubjects\Pages;

use App\Filament\Resources\CbtSubjects\CbtSubjectResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCbtSubject extends CreateRecord
{
    protected static string $resource = CbtSubjectResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
