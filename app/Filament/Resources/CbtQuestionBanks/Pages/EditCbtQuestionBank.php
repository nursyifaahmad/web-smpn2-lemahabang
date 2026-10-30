<?php

namespace App\Filament\Resources\CbtQuestionBanks\Pages;

use App\Filament\Resources\CbtQuestionBanks\CbtQuestionBankResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCbtQuestionBank extends EditRecord
{
    protected static string $resource = CbtQuestionBankResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (isset($data['questions']) && is_array($data['questions'])) {
            $data['total_questions'] = count($data['questions']);
        }

        return $data;
    }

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
