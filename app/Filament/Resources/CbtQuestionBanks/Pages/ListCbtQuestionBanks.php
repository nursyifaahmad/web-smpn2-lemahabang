<?php

namespace App\Filament\Resources\CbtQuestionBanks\Pages;

use App\Filament\Resources\CbtQuestionBanks\CbtQuestionBankResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCbtQuestionBanks extends ListRecords
{
    protected static string $resource = CbtQuestionBankResource::class;

    public function mount(): void
    {
        parent::mount();

        // Opsi 1A: Jika guru belum memiliki Bank Soal sama sekali, langsung arahkan ke Langkah 1 (Identitas Bank Soal)
        if (auth()->user()?->isGuru() && CbtQuestionBankResource::getEloquentQuery()->count() === 0) {
            $this->redirect(CbtQuestionBankResource::getUrl('create'));
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Buat Bank Soal Baru'),
        ];
    }
}
