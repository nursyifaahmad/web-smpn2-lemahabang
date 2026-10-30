<?php

namespace App\Filament\Resources\CbtStudents\Pages;

use App\Filament\Resources\CbtStudents\CbtStudentResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCbtStudent extends CreateRecord
{
    protected static string $resource = CbtStudentResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
