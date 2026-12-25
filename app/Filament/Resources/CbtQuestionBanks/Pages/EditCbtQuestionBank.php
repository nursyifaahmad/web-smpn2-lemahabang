<?php

namespace App\Filament\Resources\CbtQuestionBanks\Pages;

use App\Filament\Resources\CbtQuestionBanks\CbtQuestionBankResource;
use App\Filament\Resources\CbtQuestionBanks\Pages\Concerns\InteractsWithQuestionBankWizard;
use App\Models\CbtQuestionBank;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;

class EditCbtQuestionBank extends Page
{
    use InteractsWithQuestionBankWizard;
    use InteractsWithRecord;

    protected static string $resource = CbtQuestionBankResource::class;

    protected static ?string $title = 'Kelola Bank & Butir Soal';

    protected string $view = 'filament.pages.cbt-question-bank-wizard';

    public function mount(int|string $record): void
    {
        $this->record = $this->resolveRecord($record);

        /** @var CbtQuestionBank $bank */
        $bank = $this->getRecord();
        $this->initWizardForExistingBank($bank);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('back_to_list')
                ->label('Daftar Bank Soal Saya')
                ->icon('heroicon-o-list-bullet')
                ->color('gray')
                ->url(fn (): string => CbtQuestionBankResource::getUrl('index')),
            Action::make('delete_bank')
                ->label('Hapus Bank Soal')
                ->icon('heroicon-o-trash')
                ->color('danger')
                ->requiresConfirmation()
                ->modalHeading('Hapus Bank Soal Ini?')
                ->modalDescription('Seluruh butir soal dan opsi jawaban di dalam paket Bank Soal ini akan dihapus permanen.')
                ->action(function (): void {
                    $bank = $this->resolveOwnedBank();
                    if ($bank) {
                        $bank->delete();
                    }

                    Notification::make()
                        ->title('Bank Soal Berhasil Dihapus')
                        ->success()
                        ->send();

                    $this->redirect(CbtQuestionBankResource::getUrl('index'));
                }),
        ];
    }
}
