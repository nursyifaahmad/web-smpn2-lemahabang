<?php

namespace App\Filament\Resources\AcademicMaterials\Pages;

use App\Filament\Resources\AcademicMaterials\AcademicMaterialResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAcademicMaterial extends EditRecord
{
    protected static string $resource = AcademicMaterialResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
