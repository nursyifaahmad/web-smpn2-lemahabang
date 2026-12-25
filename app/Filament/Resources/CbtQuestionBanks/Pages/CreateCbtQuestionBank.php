<?php

namespace App\Filament\Resources\CbtQuestionBanks\Pages;

use App\Filament\Resources\CbtQuestionBanks\CbtQuestionBankResource;
use App\Filament\Resources\CbtQuestionBanks\Pages\Concerns\InteractsWithQuestionBankWizard;
use Filament\Actions\Action;
use Filament\Resources\Pages\Page;

class CreateCbtQuestionBank extends Page
{
    use InteractsWithQuestionBankWizard;

    protected static string $resource = CbtQuestionBankResource::class;

    protected static ?string $title = 'Buat Bank Soal Baru';

    protected string $view = 'filament.pages.cbt-question-bank-wizard';

    public function mount(): void
    {
        $this->initWizardForNewBank();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('back_to_list')
                ->label('Daftar Bank Soal Saya')
                ->icon('heroicon-o-list-bullet')
                ->color('gray')
                ->url(fn (): string => CbtQuestionBankResource::getUrl('index')),
        ];
    }
}
