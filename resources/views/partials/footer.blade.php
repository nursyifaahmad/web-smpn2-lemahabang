<!-- Modern Footer Start -->
<footer class="text-light pt-5" style="background-color: #090d16; border-top: 1px solid rgba(255, 255, 255, 0.06);">
    <div class="container-xl py-5">
        <div class="row g-4 g-lg-5">
            <!-- Brand & Identity -->
            <div class="col-lg-4 col-md-6">
                <div class="d-flex align-items-center mb-3">
                    <img src="{{ asset('assets/img/logo-xpendala.png') }}" alt="Logo Xpendala" class="me-3" style="height: 52px; width: auto;">
                    <div>
                        <h5 class="text-white m-0 fw-bold" style="letter-spacing: -0.02em;">SMPN 2 LEMAHABANG</h5>
                        <div class="d-flex align-items-center mt-1">
                            <span class="badge bg-warning text-dark fw-bold rounded-pill px-2 py-1" style="font-size: 11px;">Akreditasi {{ trim((string) ($profile->accreditation ?? '')) !== '' ? trim((string) $profile->accreditation) : 'A' }}</span>
                            <span class="text-white-50 ms-2 small">NPSN: {{ $profile->npsn ?? '20214811' }}</span>
                        </div>
                    </div>
                </div>
                <p class="text-white-50 small mb-4" style="line-height: 1.7;">
                    "Gotong Royong, Inovatif, Aktif, Taqwa (GIAT), dan Berwawasan Lingkungan." Berkomitmen membina generasi pembelajar yang berakhlak mulia, berprestasi, dan siap menghadapi masa depan.
                </p>
                <div class="d-flex gap-2">
                    @if(!empty($profile->facebook_url))
                        <a class="btn btn-sm btn-outline-light rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;" href="{{ $profile->facebook_url }}" target="_blank" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    @endif
                    @if(!empty($profile->instagram_url))
                        <a class="btn btn-sm btn-outline-light rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;" href="{{ $profile->instagram_url }}" target="_blank" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    @endif
                    @if(!empty($profile->youtube_url))
                        <a class="btn btn-sm btn-outline-light rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;" href="{{ $profile->youtube_url }}" target="_blank" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    @endif
                </div>
            </div>

            <!-- Quick Navigation -->
            <div class="col-lg-2 col-md-6 col-6">
                <h6 class="text-white fw-bold mb-3" style="letter-spacing: 0.05em; font-size: 0.85rem; text-transform: uppercase;">Profil & Visi</h6>
                <ul class="list-unstyled small mb-0 d-flex flex-column gap-2">
                    <li><a class="text-white-50 text-decoration-none hover-white" href="{{ route('profil.kepala-sekolah') }}">Kepala Sekolah</a></li>
                    <li><a class="text-white-50 text-decoration-none hover-white" href="{{ route('profil.visi-misi') }}">Visi & Misi</a></li>
                    <li><a class="text-white-50 text-decoration-none hover-white" href="{{ route('profil.guru') }}">Dewan Guru</a></li>
                    <li><a class="text-white-50 text-decoration-none hover-white" href="{{ route('profil.staf-tu') }}">Staf Tata Usaha</a></li>
                    <li><a class="text-white-50 text-decoration-none hover-white" href="{{ route('fasilitas') }}">Fasilitas Kampus</a></li>
                </ul>
            </div>

            <!-- Layanan & Belajar -->
            <div class="col-lg-2 col-md-6 col-6">
                <h6 class="text-white fw-bold mb-3" style="letter-spacing: 0.05em; font-size: 0.85rem; text-transform: uppercase;">Layanan & Siswa</h6>
                <ul class="list-unstyled small mb-0 d-flex flex-column gap-2">
                    <li><a class="text-white-50 text-decoration-none hover-white" href="{{ route('akademik.index') }}">PINTAR (Materi Ajar)</a></li>
                    <li><a class="text-white-50 text-decoration-none hover-white" href="{{ route('cbt.login') }}">Ujian CBT Siswa</a></li>
                    <li><a class="text-white-50 text-decoration-none hover-white" href="{{ route('spmb') }}">Informasi SPMB</a></li>
                    <li><a class="text-white-50 text-decoration-none hover-white" href="{{ route('berita.index') }}">Berita Sekolah</a></li>
                    <li><a class="text-white-50 text-decoration-none hover-white" href="{{ route('prestasi') }}">Prestasi Siswa</a></li>
                    <li><a class="text-white-50 text-decoration-none hover-white" href="{{ route('galeri') }}">Galeri Foto</a></li>
                </ul>
            </div>

            <!-- Hubungi Kami -->
            <div class="col-lg-4 col-md-6">
                <h6 class="text-white fw-bold mb-3" style="letter-spacing: 0.05em; font-size: 0.85rem; text-transform: uppercase;">Sekretariat Sekolah</h6>
                <div class="d-flex flex-column gap-3 small text-white-50">
                    <div class="d-flex align-items-start">
                        <i class="fa fa-map-marker-alt text-primary mt-1 me-3 fs-6"></i>
                        <span>{{ $profile->address ?? 'Jalan KH. Hasyim Asyari Sindanglaut, Cipeujeuh Kulon, Kec. Lemahabang, Kab. Cirebon' }}</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="fa fa-phone-alt text-primary me-3 fs-6"></i>
                        <span>{{ $profile->phone ?? '(0231) 8639355' }}</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="fa fa-envelope text-primary me-3 fs-6"></i>
                        <span>{{ $profile->email ?: 'info@smpn2lemahabang.sch.id' }}</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="fa fa-globe text-primary me-3 fs-6"></i>
                        <span>smpn2lemahabang.sch.id</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Copyright Sub-footer -->
    <div style="background-color: #060910; border-top: 1px solid rgba(255, 255, 255, 0.04);">
        <div class="container-xl py-3">
            <div class="row align-items-center small text-white-50">
                <div class="col-md-6 text-center text-md-start mb-2 mb-md-0 d-flex flex-wrap align-items-center justify-content-center justify-content-md-start gap-2">
                    <span>&copy; {{ date('Y') }} <span class="text-white fw-semibold">SMP Negeri 2 Lemahabang</span>. All rights reserved.</span>
                    <span class="px-2 rounded-2 fw-bold font-monospace"
                          style="background-color: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.14); color: #38bdf8; font-size: 11px; line-height: 1.55;"
                          title="Versi Website (Semantic Versioning)">v{{ config('app.version', '1.0.0') }}</span>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <span>GIAT (Gotong Royong &bull; Inovatif &bull; Aktif &bull; Taqwa) &bull; Adiwiyata</span>
                </div>
            </div>
        </div>
    </div>
</footer>
<!-- Modern Footer End -->
