<?php

namespace App\Filament\Resources\CbtExams\Pages;

use App\Filament\Resources\CbtExams\CbtExamResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCbtExams extends ListRecords
{
    protected static string $resource = CbtExamResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
