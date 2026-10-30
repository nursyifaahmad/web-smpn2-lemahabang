<?php

namespace App\Filament\Resources\CbtSubjects\Pages;

use App\Filament\Resources\CbtSubjects\CbtSubjectResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCbtSubject extends EditRecord
{
    protected static string $resource = CbtSubjectResource::class;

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
