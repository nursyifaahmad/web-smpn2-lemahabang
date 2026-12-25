<?php

namespace App\Http\Responses;

use App\Services\SsoSignatureService;
use Filament\Auth\Http\Responses\Contracts\LogoutResponse as LogoutResponseContract;
use Filament\Facades\Filament;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Context;
use Livewire\Features\SupportRedirects\Redirector;

class SsoLogoutResponse implements LogoutResponseContract
{
    public function toResponse($request): RedirectResponse|Redirector
    {
        $panelLoginUrl = Filament::hasLogin() ? Filament::getLoginUrl() : Filament::getUrl();
        $isGuruPanel = Filament::getCurrentPanel()?->getId() === 'guru';
        $wasSsoSession = (bool) Context::get('sso_was_authenticated_via_sso', false);
        $hasIdpBrowserSession = (bool) Context::get('sso_idp_session_active', false);

        if (
            $isGuruPanel
            && $wasSsoSession
            && $hasIdpBrowserSession
            && config('sso.enabled')
            && config('sso.single_logout')
            && trim((string) config('sso.idp_url')) !== ''
            && trim((string) config('sso.shared_secret')) !== ''
        ) {
            $signedLogoutUrl = app(SsoSignatureService::class)->buildSignedLogoutUrl(
                rtrim((string) config('sso.idp_url'), '/').'/sso/logout',
                (string) config('sso.client_id', 'web_utama'),
                $panelLoginUrl,
                (string) config('sso.shared_secret')
            );

            return redirect()
                ->away($signedLogoutUrl)
                ->header('Cache-Control', 'no-store, no-cache, must-revalidate, private');
        }

        return redirect()->to($panelLoginUrl);
    }
}
