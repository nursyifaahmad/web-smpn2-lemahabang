<?php

namespace App\Filament\Pages;

use App\Models\FeedbackReport;
use App\Models\TelegramSetting;
use App\Services\TelegramNotificationService;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use UnitEnum;

class ManageTeacherFeedback extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-chat-bubble-bottom-center-text';

    protected static string|UnitEnum|null $navigationGroup = 'Pengaturan Sistem';

    protected static ?string $navigationLabel = 'Pengaduan & Bot Telegram';

    protected static ?string $title = 'Pengaduan Guru & Pengaturan Bot Telegram';

    protected static ?string $slug = 'pengaduan-guru';

    protected static ?int $navigationSort = 96;

    protected string $view = 'filament.pages.manage-teacher-feedback';

    public string $activeTab = 'reports'; // reports | telegram

    public string $statusFilter = 'all';

    public string $categoryFilter = 'all';

    // Modal / Panel Kelola 1 Tiket
    public ?int $selectedReportId = null;

    public string $replyStatus = FeedbackReport::STATUS_IN_PROGRESS;

    public string $replyMessage = '';

    // Form Pengaturan Bot Telegram
    public bool $tgEnabled = false;

    public string $tgBotTokenInput = '';

    public string $tgChatId = '';

    public string $tgThreadId = '';

    public bool $tgNotifyBug = true;

    public bool $tgNotifySuggestion = true;

    public bool $tgNotifyMaintenance = true;

    public bool $hasSavedDbToken = false;

    public string $maskedToken = '';

    public string $tokenSource = 'none';

    /**
     * @var array{ok: bool, message: string}|null
     */
    public ?array $lastTelegramTest = null;

    public static function canAccess(): bool
    {
        return auth()->check()
            && auth()->user()->isAdmin()
            && Filament::getCurrentPanel()?->getId() === 'admin';
    }

    public static function shouldRegisterNavigation(): bool
    {
        return static::canAccess();
    }

    public static function getNavigationBadge(): ?string
    {
        try {
            if (! Schema::hasTable('feedback_reports')) {
                return null;
            }
            $newCount = FeedbackReport::query()->where('status', FeedbackReport::STATUS_NEW)->count();

            return $newCount > 0 ? (string) $newCount : null;
        } catch (\Throwable) {
            return null;
        }
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public function mount(): void
    {
        abort_unless(static::canAccess(), 403);
        $this->loadTelegramConfig();
    }

    protected function loadTelegramConfig(): void
    {
        $resolved = TelegramSetting::resolvedConfig();
        $record = TelegramSetting::currentRecord();

        $this->tgEnabled = (bool) $resolved['enabled'];
        $this->tgChatId = (string) $resolved['chat_id'];
        $this->tgThreadId = (string) $resolved['thread_id'];
        $this->tgNotifyBug = (bool) $resolved['notify_on_bug'];
        $this->tgNotifySuggestion = (bool) $resolved['notify_on_suggestion'];
        $this->tgNotifyMaintenance = (bool) $resolved['notify_on_maintenance'];
        $this->hasSavedDbToken = $record !== null && $record->safeDecryptedBotToken() !== '';
        $this->maskedToken = (string) $resolved['masked_token'];
        $this->tokenSource = (string) $resolved['token_source'];
        $this->tgBotTokenInput = '';
    }

    public function switchTab(string $tab): void
    {
        if (in_array($tab, ['reports', 'telegram'], true)) {
            $this->activeTab = $tab;
        }
    }

    public function selectReport(int $reportId): void
    {
        $report = FeedbackReport::query()->find($reportId);
        if (! $report) {
            return;
        }

        $this->selectedReportId = (int) $report->id;
        $this->replyStatus = (string) $report->status;
        $this->replyMessage = (string) ($report->admin_reply ?? '');
    }

    public function closeReportModal(): void
    {
        $this->selectedReportId = null;
        $this->replyMessage = '';
    }

    public function saveReportReply(): void
    {
        abort_unless(static::canAccess(), 403);

        $this->validate([
            'selectedReportId' => ['required', 'integer', 'exists:feedback_reports,id'],
            'replyStatus' => ['required', 'in:new,in_progress,resolved,rejected'],
            'replyMessage' => ['nullable', 'string', 'max:3000'],
        ]);

        $report = FeedbackReport::query()->findOrFail($this->selectedReportId);
        $trimmedReply = trim($this->replyMessage);

        $report->update([
            'status' => $this->replyStatus,
            'admin_reply' => $trimmedReply !== '' ? $trimmedReply : null,
            'replied_by' => auth()->id(),
            'replied_at' => Carbon::now(),
        ]);

        $this->selectedReportId = null;

        Notification::make()
            ->title("Tiket {$report->ticket_code} Diperbarui")
            ->body('Status dan tanggapan Admin telah disimpan dan dapat langsung dibaca oleh Guru pelapor.')
            ->success()
            ->send();
    }

    public function resendTelegram(int $reportId): void
    {
        abort_unless(static::canAccess(), 403);

        $report = FeedbackReport::query()->find($reportId);
        if (! $report) {
            return;
        }

        $result = app(TelegramNotificationService::class)->sendFeedbackNotification(
            report: $report,
            portalLabel: 'PORTAL WEB UTAMA',
            manageUrl: url('/admin/pengaduan-guru'),
            force: true
        );

        $notif = Notification::make()
            ->title($result['ok'] ? 'Terkirim ke Bot Telegram' : 'Gagal Mengirim ke Telegram')
            ->body($result['message']);

        if ($result['ok']) {
            $notif->success()->send();
        } else {
            $notif->danger()->send();
        }
    }

    public function saveTelegramSettings(): void
    {
        abort_unless(static::canAccess(), 403);

        $this->validate([
            'tgEnabled' => ['boolean'],
            'tgBotTokenInput' => ['nullable', 'string', 'max:300'],
            'tgChatId' => ['nullable', 'string', 'max:100'],
            'tgThreadId' => ['nullable', 'numeric'],
            'tgNotifyBug' => ['boolean'],
            'tgNotifySuggestion' => ['boolean'],
            'tgNotifyMaintenance' => ['boolean'],
        ], [
            'tgThreadId.numeric' => 'Topic / Thread ID harus berupa angka.',
        ]);

        $record = TelegramSetting::currentRecord() ?? new TelegramSetting();
        $record->is_enabled = $this->tgEnabled;
        $record->chat_id = trim($this->tgChatId) !== '' ? trim($this->tgChatId) : null;
        $record->thread_id = trim($this->tgThreadId) !== '' ? trim($this->tgThreadId) : null;
        $record->notify_on_bug = $this->tgNotifyBug;
        $record->notify_on_suggestion = $this->tgNotifySuggestion;
        $record->notify_on_maintenance = $this->tgNotifyMaintenance;
        $record->updated_by = auth()->id();

        if (trim($this->tgBotTokenInput) !== '') {
            $record->bot_token = trim($this->tgBotTokenInput);
        }

        $record->save();
        $this->loadTelegramConfig();

        Notification::make()
            ->title('Pengaturan Bot Telegram Tersimpan')
            ->body('Konfigurasi Bot Token (terenkripsi) dan Chat ID tujuan telah diperbarui.')
            ->success()
            ->send();
    }

    public function clearSavedTelegramToken(): void
    {
        abort_unless(static::canAccess(), 403);

        $record = TelegramSetting::currentRecord();
        if ($record) {
            $record->bot_token = null;
            $record->updated_by = auth()->id();
            $record->save();
        }

        $this->lastTelegramTest = null;
        $this->loadTelegramConfig();

        Notification::make()
            ->title('Bot Token Tersimpan Dihapus')
            ->warning()
            ->send();
    }

    public function testTelegramConnection(): void
    {
        abort_unless(static::canAccess(), 403);

        $result = app(TelegramNotificationService::class)->testConnection([
            'bot_token' => trim($this->tgBotTokenInput),
            'chat_id' => trim($this->tgChatId),
            'thread_id' => trim($this->tgThreadId),
        ], 'PORTAL WEB UTAMA');

        $this->lastTelegramTest = $result;

        $notif = Notification::make()
            ->title($result['ok'] ? 'Pesan Uji Telegram Terkirim' : 'Uji Koneksi Telegram Gagal')
            ->body($result['message']);

        if ($result['ok']) {
            $notif->success()->send();
        } else {
            $notif->danger()->send();
        }
    }

    /**
     * @return array{total: int, new: int, in_progress: int, resolved: int}
     */
    public function getSummaryCounts(): array
    {
        return [
            'total' => FeedbackReport::query()->count(),
            'new' => FeedbackReport::query()->where('status', FeedbackReport::STATUS_NEW)->count(),
            'in_progress' => FeedbackReport::query()->where('status', FeedbackReport::STATUS_IN_PROGRESS)->count(),
            'resolved' => FeedbackReport::query()->where('status', FeedbackReport::STATUS_RESOLVED)->count(),
        ];
    }

    /**
     * @return Collection<int, FeedbackReport>
     */
    public function getFilteredReports(): Collection
    {
        $query = FeedbackReport::query()
            ->with(['user:id,name,email', 'replier:id,name'])
            ->latest('id');

        if ($this->statusFilter !== 'all') {
            $query->where('status', $this->statusFilter);
        }

        if ($this->categoryFilter !== 'all') {
            $query->where('category', $this->categoryFilter);
        }

        return $query->limit(60)->get();
    }

    public function getSelectedReport(): ?FeedbackReport
    {
        if (! $this->selectedReportId) {
            return null;
        }

        return FeedbackReport::query()
            ->with(['user:id,name,email', 'replier:id,name'])
            ->find($this->selectedReportId);
    }
}
