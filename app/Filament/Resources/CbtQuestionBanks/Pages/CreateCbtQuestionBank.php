<?php

namespace App\Filament\Resources\CbtQuestionBanks\Pages;

use App\Filament\Resources\CbtQuestionBanks\CbtQuestionBankResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCbtQuestionBank extends CreateRecord
{
    protected static string $resource = CbtQuestionBankResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (empty($data['user_id']) || auth()->user()?->isGuru()) {
            $data['user_id'] = auth()->id();
        }

        if (isset($data['questions']) && is_array($data['questions'])) {
            $data['total_questions'] = count($data['questions']);
        }

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
