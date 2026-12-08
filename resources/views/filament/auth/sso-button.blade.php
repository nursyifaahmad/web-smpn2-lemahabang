@php
    $panel = $panel ?? 'guru';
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
    <div style="margin-bottom: {{ $panel === 'admin' ? '1.25rem' : '0.5rem' }};">
        <a href="{{ route('sso.login', ['panel' => $panel]) }}"
           style="display: flex; align-items: center; justify-content: center; gap: 0.6rem; width: 100%; padding: 0.75rem 1.25rem; border-radius: 0.75rem; background: linear-gradient(135deg, #059669 0%, #047857 100%); color: #ffffff; font-weight: 700; font-size: 0.92rem; text-decoration: none; box-shadow: 0 4px 14px rgba(5, 150, 105, 0.28); transition: opacity 0.15s ease;">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 1.2rem; height: 1.2rem; flex-shrink: 0;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
            </svg>
            <span>Masuk dengan Akun Administrasi Guru (SSO)</span>
        </a>

        @if($panel === 'guru')
            <p style="margin-top: 0.85rem; text-align: center; font-size: 0.8rem; color: #64748b; line-height: 1.5;">
                Gunakan akun Email atau NIP yang terdaftar pada <strong>Web Administrasi Guru</strong>. Data profil dan peran Anda disinkronkan otomatis.
            </p>
        @else
            <div style="display: flex; align-items: center; gap: 0.75rem; margin-top: 1.25rem;">
                <div style="flex: 1; height: 1px; background-color: #e2e8f0;"></div>
                <span style="font-size: 0.72rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.04em; white-space: nowrap;">
                    Atau Login Lokal Darurat Admin
                </span>
                <div style="flex: 1; height: 1px; background-color: #e2e8f0;"></div>
            </div>
        @endif
    </div>
@endif
