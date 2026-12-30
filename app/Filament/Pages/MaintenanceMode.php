<?php

namespace App\Filament\Pages;

use App\Models\MaintenanceSetting;
use App\Services\TelegramNotificationService;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Carbon;
use UnitEnum;

class MaintenanceMode extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-wrench-screwdriver';

    protected static string|UnitEnum|null $navigationGroup = 'Pengaturan Sistem';

    protected static ?string $navigationLabel = 'Mode Maintenance';

    protected static ?string $title = 'Mode Maintenance Website';

    protected static ?string $slug = 'maintenance-mode';

    protected static ?int $navigationSort = 97;

    protected string $view = 'filament.pages.maintenance-mode';

    public bool $isEnabled = false;

    public string $scope = MaintenanceSetting::SCOPE_ALL;

    public string $maintenanceTitle = MaintenanceSetting::DEFAULT_TITLE;

    public string $maintenanceMessage = MaintenanceSetting::DEFAULT_MESSAGE;

    public string $estimatedEndInput = '';

    public bool $notifyTelegram = true;

    public ?string $activatedAtLabel = null;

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
        return MaintenanceSetting::isActive() ? 'AKTIF' : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public function mount(): void
    {
        abort_unless(static::canAccess(), 403);
        $this->loadState();
    }

    protected function loadState(): void
    {
        $state = MaintenanceSetting::resolvedState();

        $this->isEnabled = (bool) $state['is_enabled'];
        $this->scope = (string) $state['scope'];
        $this->maintenanceTitle = (string) $state['title'];
        $this->maintenanceMessage = (string) $state['message'];
        $this->estimatedEndInput = $state['estimated_end_at']
            ? $state['estimated_end_at']->copy()->timezone('Asia/Jakarta')->format('Y-m-d\TH:i')
            : '';
        $this->activatedAtLabel = $state['activated_at']
            ? $state['activated_at']->copy()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y, H:i') . ' WIB'
            : null;
    }

    public function saveMaintenance(): void
    {
        abort_unless(static::canAccess(), 403);

        $this->validate([
            'isEnabled' => ['boolean'],
            'scope' => ['required', 'in:all,portal_only'],
            'maintenanceTitle' => ['required', 'string', 'min:5', 'max:150'],
            'maintenanceMessage' => ['required', 'string', 'min:10', 'max:2000'],
            'estimatedEndInput' => ['nullable', 'date'],
        ], [
            'maintenanceTitle.required' => 'Judul informasi maintenance wajib diisi.',
            'maintenanceMessage.required' => 'Pesan informasi maintenance wajib diisi.',
        ]);

        $record = MaintenanceSetting::currentRecord() ?? new MaintenanceSetting();
        $wasEnabled = (bool) ($record->is_enabled ?? false);

        $estimatedEndAt = null;
        if (trim($this->estimatedEndInput) !== '') {
            $estimatedEndAt = Carbon::parse($this->estimatedEndInput, 'Asia/Jakarta')
                ->setTimezone((string) config('app.timezone', 'UTC'));
        }

        $record->is_enabled = $this->isEnabled;
        $record->scope = $this->scope;
        $record->title = trim($this->maintenanceTitle);
        $record->message = trim($this->maintenanceMessage);
        $record->estimated_end_at = $estimatedEndAt;
        if ($this->isEnabled && ! $wasEnabled) {
            $record->activated_at = Carbon::now();
        } elseif (! $this->isEnabled) {
            $record->activated_at = null;
        }
        $record->updated_by = auth()->id();
        $record->save();

        MaintenanceSetting::clearCache();
        $this->loadState();

        // Kirim notifikasi Telegram opsional jika status berubah (ON <-> OFF)
        if ($this->notifyTelegram && $wasEnabled !== $this->isEnabled) {
            $scopeLabel = MaintenanceSetting::scopeOptions()[$this->scope] ?? $this->scope;
            app(TelegramNotificationService::class)->sendMaintenanceNotification(
                enabled: $this->isEnabled,
                portalLabel: 'PORTAL WEB UTAMA',
                actorName: (string) (auth()->user()?->name ?? 'Admin'),
                estimatedEndAt: $estimatedEndAt,
                scopeLabel: $scopeLabel
            );
        }

        Notification::make()
            ->title($this->isEnabled ? '🔧 Mode Maintenance Diaktifkan' : '✅ Mode Maintenance Dinonaktifkan')
            ->body($this->isEnabled
                ? 'Akses murid & guru kini dikunci dengan halaman pemeliharaan resmi (HTTP 503). Portal Admin tetap bebas diakses.'
                : 'Seluruh layanan website, PINTAR, CBT, dan Portal Guru telah dibuka kembali secara normal.')
            ->color($this->isEnabled ? 'warning' : 'success')
            ->send();
    }
}
