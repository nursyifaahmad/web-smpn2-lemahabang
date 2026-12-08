<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\Login;
use Filament\Schemas\Components\Component;

class GuruSsoLogin extends Login
{
    public function getFormContentComponent(): Component
    {
        return parent::getFormContentComponent()
            ->visible(fn (): bool => ! $this->isSsoReady() && blank($this->userUndertakingMultiFactorAuthentication));
    }

    private function isSsoReady(): bool
    {
        return (bool) config('sso.enabled')
            && trim((string) config('sso.idp_url')) !== ''
            && trim((string) config('sso.shared_secret')) !== '';
    }
}
