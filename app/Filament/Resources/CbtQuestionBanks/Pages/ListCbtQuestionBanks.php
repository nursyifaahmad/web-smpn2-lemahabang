<?php

namespace App\Filament\Resources\CbtQuestionBanks\Pages;

use App\Filament\Resources\CbtQuestionBanks\CbtQuestionBankResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCbtQuestionBanks extends ListRecords
{
    protected static string $resource = CbtQuestionBankResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
