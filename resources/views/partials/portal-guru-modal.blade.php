@php
    $portalProfile = $profile ?? \App\Models\SchoolProfile::first();
    $ssoReady = (bool) config('sso.enabled')
        && trim((string) config('sso.idp_url')) !== ''
        && trim((string) config('sso.shared_secret')) !== '';
    $isLoggedInGuru = auth()->check() && auth()->user()?->isGuru();
    $mainPortalLoginUrl = $isLoggedInGuru ? url('/guru') : url('/guru/login');
    $adminPortalUrl = $portalProfile?->teacher_admin_link
        ?: (trim((string) config('sso.idp_url')) !== '' ? rtrim((string) config('sso.idp_url'), '/') : null);
    $adminPortalTargetUrl = ($ssoReady && $isLoggedInGuru && auth()->user()?->isSsoLinked())
        ? route('sso.to-idp')
        : $adminPortalUrl;
@endphp

<!-- Modal Pilihan Login Portal Guru -->
<div class="modal fade" id="portalGuruModal" tabindex="-1" aria-labelledby="portalGuruModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg overflow-hidden" style="border-radius: 1.5rem;">
            <div class="modal-header border-0 px-4 pt-4 pb-2 align-items-start">
                <div class="d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center justify-content-center rounded-3 text-white flex-shrink-0"
                         style="width: 46px; height: 46px; background: linear-gradient(135deg, #059669 0%, #047857 100%); box-shadow: 0 6px 16px rgba(5, 150, 105, 0.25);">
                        <i class="fas fa-chalkboard-teacher fs-5"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-dark mb-0" id="portalGuruModalLabel">Portal Guru</h5>
                        <p class="text-muted small mb-0">Pilih portal tujuan yang ingin Anda masuki:</p>
                    </div>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body px-4 pt-3 pb-4">
                <div class="d-flex flex-column gap-3">
                    <!-- Pilihan 1: Login Portal Web Utama -->
                    <a href="{{ $mainPortalLoginUrl }}" class="portal-choice-card portal-choice-primary text-decoration-none">
                        <div class="d-flex align-items-center gap-3">
                            <div class="portal-choice-icon portal-choice-icon-primary flex-shrink-0">
                                <i class="fas fa-globe"></i>
                            </div>
                            <div class="flex-grow-1 min-w-0">
                                <div class="fw-bold text-dark mb-1" style="font-size: 0.96rem;">Login Portal Web Utama</div>
                                <p class="text-muted mb-0" style="font-size: 0.8rem; line-height: 1.45;">
                                    Kelola Materi Ajar, Modul PDF, dan Bank Soal pembelajaran di Website Utama SMPN 2 Lemahabang.
                                </p>
                            </div>
                            <div class="portal-choice-arrow flex-shrink-0">
                                <i class="fas fa-arrow-right"></i>
                            </div>
                        </div>
                    </a>

                    <!-- Pilihan 2: Login Portal Web Administrasi -->
                    @if($adminPortalTargetUrl)
                        <a href="{{ $adminPortalTargetUrl }}" target="_blank" rel="noopener noreferrer" class="portal-choice-card portal-choice-emerald text-decoration-none">
                            <div class="d-flex align-items-center gap-3">
                                <div class="portal-choice-icon portal-choice-icon-emerald flex-shrink-0">
                                    <i class="fas fa-folder-open"></i>
                                </div>
                                <div class="flex-grow-1 min-w-0">
                                    <div class="fw-bold text-dark mb-1" style="font-size: 0.96rem;">Login Portal Web Administrasi</div>
                                    <p class="text-muted mb-0" style="font-size: 0.8rem; line-height: 1.45;">
                                        Kelola Jurnal Harian KBM, Absensi Siswa, Buku Nilai Dinamis, Jadwal Mengajar, dan Modul Ajar.
                                    </p>
                                </div>
                                <div class="portal-choice-arrow flex-shrink-0">
                                    <i class="fas fa-external-link-alt"></i>
                                </div>
                            </div>
                        </a>
                    @else
                        <a href="#portal-administrasi"
                           onclick="alert('Tautan Web Administrasi Guru belum diatur. Silakan isi URL pada Portal Admin \u2192 Profil Sekolah.'); return false;"
                           class="portal-choice-card portal-choice-emerald text-decoration-none">
                            <div class="d-flex align-items-center gap-3">
                                <div class="portal-choice-icon portal-choice-icon-emerald flex-shrink-0">
                                    <i class="fas fa-folder-open"></i>
                                </div>
                                <div class="flex-grow-1 min-w-0">
                                    <div class="fw-bold text-dark mb-1" style="font-size: 0.96rem;">Login Portal Web Administrasi</div>
                                    <p class="text-muted mb-0" style="font-size: 0.8rem; line-height: 1.45;">
                                        Kelola Jurnal Harian KBM, Absensi Siswa, Buku Nilai Dinamis, Jadwal Mengajar, dan Modul Ajar.
                                    </p>
                                </div>
                                <div class="portal-choice-arrow flex-shrink-0">
                                    <i class="fas fa-external-link-alt"></i>
                                </div>
                            </div>
                        </a>
                    @endif
                </div>

                @if($ssoReady)
                    <div class="mt-3 px-3 py-2 rounded-3 d-flex align-items-center gap-2"
                         style="background-color: #ecfdf5; border: 1px solid #a7f3d0; font-size: 0.78rem; color: #065f46;">
                        <i class="fas fa-shield-alt text-success flex-shrink-0"></i>
                        <span>Terhubung <strong>Single Sign-On (SSO) khusus akun Guru</strong> — cukup gunakan 1 akun Guru yang sama untuk masuk ke kedua portal.</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
