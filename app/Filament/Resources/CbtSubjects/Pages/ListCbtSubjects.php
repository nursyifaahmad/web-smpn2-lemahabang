<?php

namespace App\Filament\Resources\CbtSubjects\Pages;

use App\Filament\Resources\CbtSubjects\CbtSubjectResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCbtSubjects extends ListRecords
{
    protected static string $resource = CbtSubjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
