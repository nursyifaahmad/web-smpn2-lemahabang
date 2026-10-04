<?php

namespace App\Filament\Resources\AcademicMaterials\Pages;

use App\Filament\Resources\AcademicMaterials\AcademicMaterialResource;
use Filament\Resources\Pages\CreateRecord;

class CreateAcademicMaterial extends CreateRecord
{
    protected static string $resource = AcademicMaterialResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (auth()->user()?->isGuru()) {
            $data['user_id'] = auth()->id();
        }

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
