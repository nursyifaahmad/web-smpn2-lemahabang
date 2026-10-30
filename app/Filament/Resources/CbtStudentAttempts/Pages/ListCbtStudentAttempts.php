<?php

namespace App\Filament\Resources\CbtStudentAttempts\Pages;

use App\Filament\Resources\CbtStudentAttempts\CbtStudentAttemptResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCbtStudentAttempts extends ListRecords
{
    protected static string $resource = CbtStudentAttemptResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
