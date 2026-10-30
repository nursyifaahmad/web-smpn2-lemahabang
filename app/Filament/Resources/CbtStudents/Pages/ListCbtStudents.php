<?php

namespace App\Filament\Resources\CbtStudents\Pages;

use App\Filament\Resources\CbtStudents\CbtStudentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCbtStudents extends ListRecords
{
    protected static string $resource = CbtStudentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
