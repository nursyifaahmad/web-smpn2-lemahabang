<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Auth\GuruSsoLogin;
use App\Filament\Resources\AcademicMaterials\AcademicMaterialResource;
use App\Filament\Widgets\SchoolStatsOverview;
use Filament\Widgets\AccountWidget;
use Filament\Enums\ThemeMode;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationItem;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class GuruPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('guru')
            ->path('guru')
            ->login(GuruSsoLogin::class)
            ->passwordReset()
            ->profile()
            ->spa()
            ->brandName('Portal Guru SMPN 2 Lemahabang')
            ->brandLogo(asset('assets/img/logo-xpendala.png'))
            ->brandLogoHeight('2.5rem')
            ->favicon(asset('assets/img/logo-xpendala.png'))
            ->darkMode(true)
            ->defaultThemeMode(ThemeMode::Light)
            ->colors([
                'primary' => Color::Emerald,
            ])
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): string => '<script src="' . asset('vendor/tinymce/tinymce.min.js') . '"></script>'
            )
            ->navigationItems([
                NavigationItem::make('Web Administrasi Guru')
                    ->url(fn (): string => route('sso.to-idp'), shouldOpenInNewTab: true)
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->group('Integrasi')
                    ->sort(99)
                    ->visible(fn (): bool => (bool) config('sso.enabled') && trim((string) config('sso.idp_url')) !== ''),
            ])
            ->pages([
                Dashboard::class,
                \App\Filament\Pages\GuidebookGuru::class,
            ])
            ->resources([
                AcademicMaterialResource::class,
                \App\Filament\Resources\CbtQuestionBanks\CbtQuestionBankResource::class,
                \App\Filament\Resources\CbtExams\CbtExamResource::class,
                \App\Filament\Resources\CbtStudentAttempts\CbtStudentAttemptResource::class,
            ])

            ->widgets([
                SchoolStatsOverview::class,
                AccountWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
