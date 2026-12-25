<?php

namespace App\Filament\Pages;

use App\Services\GuidebookService;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Pages\Page;
use UnitEnum;

class GuidebookGuru extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-book-open';

    protected static string|UnitEnum|null $navigationGroup = 'Bantuan & Panduan';

    protected static ?string $navigationLabel = 'Panduan Guru';

    protected static ?string $title = 'Buku Panduan Portal Guru';

    protected static ?string $slug = 'panduan-guru';

    protected static ?int $navigationSort = 100;

    protected string $view = 'filament.pages.guidebook';

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user !== null && ($user->isGuru() || $user->isAdmin());
    }

    public static function shouldRegisterNavigation(): bool
    {
        return static::canAccess() && Filament::getCurrentPanel()?->getId() === 'guru';
    }

    protected function getViewData(): array
    {
        $service = app(GuidebookService::class);
        $fullHtml = $service->loadHydratedHtml(request(), 'guru');

        return [
            'isAdminGuide' => false,
            'allowSwitch' => false,
            'adminTabUrl' => null,
            'guruTabUrl' => null,
            'printUrl' => route('guide.guru.print'),
            'appVersion' => (string) config('app.version', '1.2.0'),
            'guideContentHtml' => $service->extractInnerContent($fullHtml),
        ];
    }
}
