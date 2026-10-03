<?php

namespace App\Filament\Resources\AcademicMaterials\Pages;

use App\Filament\Resources\AcademicMaterials\AcademicMaterialResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAcademicMaterials extends ListRecords
{
    protected static string $resource = AcademicMaterialResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
