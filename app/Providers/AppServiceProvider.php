<?php

namespace App\Providers;

use App\Http\Responses\SsoLogoutResponse;
use Filament\Auth\Http\Responses\Contracts\LogoutResponse as LogoutResponseContract;
use Filament\Facades\Filament;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Context;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(LogoutResponseContract::class, SsoLogoutResponse::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (request()->header('X-Forwarded-Proto') === 'https') {
            URL::forceScheme('https');
        }

        Str::macro('cleanExcerpt', function (?string $html, int $limit = 130): string {
            return \App\Support\TextHelper::excerpt($html, $limit);
        });

        FilamentView::registerRenderHook(
            PanelsRenderHook::AUTH_LOGIN_FORM_BEFORE,
            fn (): string => Filament::getCurrentPanel()?->getId() === 'guru'
                ? view('filament.auth.sso-button')->render()
                : '',
        );

        FilamentView::registerRenderHook(
            PanelsRenderHook::HEAD_START,
            fn (): string => "<script>try{if(!localStorage.getItem('smpn2_default_light_v1')){localStorage.setItem('theme','light');localStorage.setItem('smpn2_default_light_v1','1');}}catch(e){}</script>",
        );

        FilamentView::registerRenderHook(
            PanelsRenderHook::HEAD_END,
            fn (): string => implode("\n", [
                '<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png?v=3">',
                '<link rel="icon" type="image/png" sizes="192x192" href="/favicon-192x192.png?v=3">',
                '<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png?v=3">',
                '<link rel="shortcut icon" href="/favicon.ico?v=3">',
                view('filament.components.sidebar-styles')->render(),
            ]),
        );

        FilamentView::registerRenderHook(
            PanelsRenderHook::USER_MENU_BEFORE,
            fn (): string => view('filament.components.theme-toggle')->render(),
        );

        FilamentView::registerRenderHook(
            PanelsRenderHook::FOOTER,
            fn (): string => view('filament.components.footer')->render(),
        );

        Event::listen(Logout::class, function (): void {
            if (request()->hasSession()) {
                Context::add('sso_was_authenticated_via_sso', (bool) request()->session()->get('auth_via_sso', false));
                Context::add('sso_idp_session_active', (bool) request()->session()->get('sso_idp_session_active', false));
            }
        });
    }
}
