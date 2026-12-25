<?php

namespace App\Providers\Filament;

use Filament\Enums\ThemeMode;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->passwordReset()
            ->profile()
            ->spa()
            ->brandName('SMPN 2 Lemahabang')
            ->brandLogo(asset('assets/img/logo-xpendala.png'))
            ->brandLogoHeight('2.5rem')
            ->favicon(asset('favicon-32x32.png') . '?v=2')
            ->darkMode(true)
            ->defaultThemeMode(ThemeMode::Light)
            ->themeSwitcher(false)
            ->colors([
                'primary' => Color::hex('#0e7490'),
            ])
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): string => '<script src="' . asset('vendor/tinymce/tinymce.min.js') . '"></script>'
            )
            ->resources([
                \App\Filament\Resources\AcademicMaterials\AcademicMaterialResource::class,
                \App\Filament\Resources\Achievements\AchievementResource::class,
                \App\Filament\Resources\Extracurriculars\ExtracurricularResource::class,
                \App\Filament\Resources\Facilities\FacilityResource::class,
                \App\Filament\Resources\Galleries\GalleryResource::class,
                \App\Filament\Resources\Headmasters\HeadmasterResource::class,
                \App\Filament\Resources\Posts\PostResource::class,
                \App\Filament\Resources\SchoolProfiles\SchoolProfileResource::class,
                \App\Filament\Resources\SpmbInfos\SpmbInfoResource::class,
                \App\Filament\Resources\TeacherStaff\TeacherStaffResource::class,
                \App\Filament\Resources\Users\UserResource::class,
            ])
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                \App\Filament\Widgets\SchoolStatsOverview::class,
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
