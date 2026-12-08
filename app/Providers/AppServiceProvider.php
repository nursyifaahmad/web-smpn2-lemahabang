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
        Str::macro('cleanExcerpt', function (?string $html, int $limit = 130): string {
            return \App\Support\TextHelper::excerpt($html, $limit);
        });

        FilamentView::registerRenderHook(
            PanelsRenderHook::AUTH_LOGIN_FORM_BEFORE,
            fn (): string => view('filament.auth.sso-button', [
                'panel' => Filament::getCurrentPanel()?->getId() === 'admin' ? 'admin' : 'guru',
            ])->render(),
        );

        Event::listen(Logout::class, function (): void {
            if (request()->hasSession()) {
                Context::add('sso_was_authenticated_via_sso', (bool) request()->session()->get('auth_via_sso', false));
            }
        });
    }
}
