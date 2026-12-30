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
            ->brandLogo('/assets/img/logo-xpendala.png')
            ->brandLogoHeight('2.5rem')
            ->favicon('/favicon-32x32.png?v=3')
            ->darkMode(true)
            ->defaultThemeMode(ThemeMode::Light)
            ->themeSwitcher(false)
            ->colors([
                'primary' => Color::hex('#0e7490'),
            ])
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): string => '<script src="/vendor/tinymce/tinymce.min.js"></script>'
            )
            ->renderHook(
                PanelsRenderHook::CONTENT_START,
                function (): string {
                    if (! \App\Models\MaintenanceSetting::isActive()) {
                        return '';
                    }

                    $url = \App\Filament\Pages\MaintenanceMode::getUrl(panel: 'admin');

                    return '<div style="margin:0 0 1rem;padding:0.75rem 1rem;border-radius:0.85rem;background:#fef2f2;border:1.5px solid #fca5a5;color:#991b1b;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:0.75rem;font-size:0.84rem;font-weight:600;">'
                        . '<span>🔧 <strong>MODE MAINTENANCE SEDANG AKTIF</strong> — Akses murid &amp; guru saat ini sedang dikunci. Hanya Administrator yang dapat mengakses panel ini.</span>'
                        . '<a href="' . e($url) . '" style="padding:0.35rem 0.85rem;border-radius:9999px;background:#dc2626;color:#ffffff;text-decoration:none;font-size:0.78rem;font-weight:700;">Kelola / Nonaktifkan &rarr;</a>'
                        . '</div>';
                }
            )
            ->resources([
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
