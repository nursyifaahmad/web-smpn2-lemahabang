<?php

namespace App\Filament\Pages;

use App\Services\GuidebookService;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Pages\Page;
use UnitEnum;

class GuidebookAdmin extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-book-open';

    protected static string|UnitEnum|null $navigationGroup = 'Bantuan & Panduan';

    protected static ?string $navigationLabel = 'Panduan Admin';

    protected static ?string $title = 'Buku Panduan Portal Admin';

    protected static ?string $slug = 'panduan-admin';

    protected static ?int $navigationSort = 100;

    protected string $view = 'filament.pages.guidebook';

    public string $activeTab = 'admin';

    public function mount(): void
    {
        $requested = strtolower(trim((string) request()->query('tab', 'admin')));
        $this->activeTab = $requested === 'guru' ? 'guru' : 'admin';
    }

    public static function canAccess(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public static function shouldRegisterNavigation(): bool
    {
        return static::canAccess() && Filament::getCurrentPanel()?->getId() === 'admin';
    }

    public function getTitle(): string
    {
        return $this->activeTab === 'guru'
            ? 'Buku Panduan Portal Guru'
            : 'Buku Panduan Portal Admin';
    }

    protected function getViewData(): array
    {
        $service = app(GuidebookService::class);
        $type = $this->activeTab === 'guru' ? 'guru' : 'admin';
        $fullHtml = $service->loadHydratedHtml(request(), $type);

        return [
            'isAdminGuide' => $type === 'admin',
            'allowSwitch' => true,
            'adminTabUrl' => static::getUrl(['tab' => 'admin']),
            'guruTabUrl' => static::getUrl(['tab' => 'guru']),
            'printUrl' => $type === 'admin'
                ? route('guide.admin.print')
                : route('guide.guru.print'),
            'appVersion' => (string) config('app.version', '1.2.0'),
            'guideContentHtml' => $service->extractInnerContent($fullHtml),
        ];
    }
}
