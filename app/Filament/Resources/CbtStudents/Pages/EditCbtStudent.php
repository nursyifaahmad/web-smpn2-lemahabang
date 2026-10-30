<?php

namespace App\Filament\Resources\CbtStudents\Pages;

use App\Filament\Resources\CbtStudents\CbtStudentResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCbtStudent extends EditRecord
{
    protected static string $resource = CbtStudentResource::class;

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
