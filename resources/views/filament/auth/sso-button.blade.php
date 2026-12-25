@php
    $ssoEnabled = (bool) config('sso.enabled')
        && trim((string) config('sso.idp_url')) !== ''
        && trim((string) config('sso.shared_secret')) !== '';
    $ssoError = session('sso_error');
    $ssoStatus = session('sso_status');
@endphp

@if($ssoError)
    <div style="margin-bottom: 1rem; padding: 0.85rem 1rem; border-radius: 0.75rem; background-color: #fef2f2; border: 1px solid #fecaca; color: #991b1b; font-size: 0.85rem; line-height: 1.45;">
        <strong>Login SSO Gagal:</strong> {{ $ssoError }}
    </div>
@endif

@if($ssoStatus)
    <div style="margin-bottom: 1rem; padding: 0.85rem 1rem; border-radius: 0.75rem; background-color: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; font-size: 0.85rem; line-height: 1.45;">
        {{ $ssoStatus }}
    </div>
@endif

@if($ssoEnabled)
    <div style="margin-bottom: 1rem; padding: 0.75rem 0.95rem; border-radius: 0.75rem; background-color: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; font-size: 0.82rem; line-height: 1.5; display: flex; align-items: flex-start; gap: 0.55rem;">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 1.05rem; height: 1.05rem; flex-shrink: 0; margin-top: 0.12rem; color: #059669;">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
        </svg>
        <span>
            Terhubung akun <strong>Web Administrasi Guru</strong> (khusus Guru). Masuk menggunakan <strong>Email atau NIP</strong> serta kata sandi yang sama.
        </span>
    </div>
@endif
