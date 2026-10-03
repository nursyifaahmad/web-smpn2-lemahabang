<!-- Footer Start -->
<div class="container-fluid bg-dark text-light footer pt-5 wow fadeIn" data-wow-delay="0.1s" style="background-color: #0b132b !important;">
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-lg-4 col-md-6">
                <div class="d-flex align-items-center mb-3">
                    <img src="{{ asset('assets/img/logo-xpendala.png') }}" alt="Logo" class="me-2" style="height: 50px;">
                    <div>
                        <h4 class="text-white m-0 fw-bold">SMPN 2 LEMAHABANG</h4>
                        <small class="text-white-50">Kabupaten Cirebon - Akreditasi A</small>
                    </div>
                </div>
                <p class="text-white-50 text-justify mb-4">
                    Gotong Royong, Inovatif, Aktif, Taqwa (GIAT), dan Berwawasan Lingkungan. Mewujudkan insan pelajar yang cerdas, berkarakter mulia, dan berdaya saing global.
                </p>
                <div class="d-flex pt-2">
                    @if(!empty($profile->facebook_url))
                        <a class="btn btn-outline-light btn-social me-2 rounded-circle" href="{{ $profile->facebook_url }}" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    @endif
                    @if(!empty($profile->instagram_url))
                        <a class="btn btn-outline-light btn-social me-2 rounded-circle" href="{{ $profile->instagram_url }}" target="_blank"><i class="fab fa-instagram"></i></a>
                    @endif
                    @if(!empty($profile->youtube_url))
                        <a class="btn btn-outline-light btn-social me-2 rounded-circle" href="{{ $profile->youtube_url }}" target="_blank"><i class="fab fa-youtube"></i></a>
                    @endif
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <h5 class="text-white mb-4 border-bottom border-primary pb-2 d-inline-block">Tautan Cepat</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a class="text-white-50 text-decoration-none" href="{{ route('home') }}"><i class="fa fa-angle-right me-2 text-primary"></i>Beranda</a></li>
                    <li class="mb-2"><a class="text-white-50 text-decoration-none" href="{{ route('profil.visi-misi') }}"><i class="fa fa-angle-right me-2 text-primary"></i>Visi & Misi Sekolah</a></li>
                    <li class="mb-2"><a class="text-white-50 text-decoration-none" href="{{ route('profil.guru') }}"><i class="fa fa-angle-right me-2 text-primary"></i>Dewan Guru & Tenaga Kependidikan</a></li>
                    <li class="mb-2"><a class="text-white-50 text-decoration-none" href="{{ route('akademik.index') }}"><i class="fa fa-angle-right me-2 text-primary"></i>Portal Materi Akademik (PDF)</a></li>
                    <li class="mb-2"><a class="text-white-50 text-decoration-none" href="{{ route('spmb') }}"><i class="fa fa-angle-right me-2 text-primary"></i>Informasi SPMB / PPDB</a></li>
                    <li class="mb-2"><a class="text-white-50 text-decoration-none" href="{{ route('fasilitas') }}"><i class="fa fa-angle-right me-2 text-primary"></i>Sarana & Fasilitas</a></li>
                </ul>
            </div>

            <div class="col-lg-4 col-md-6">
                <h5 class="text-white mb-4 border-bottom border-primary pb-2 d-inline-block">Kontak Kami</h5>
                <p class="text-white-50 mb-3"><i class="fa fa-map-marker-alt me-3 text-primary"></i>{{ $profile->address ?? 'Jalan KH. Hasyim Asyari Sindanglaut, Cipeujeuh Kulon, Kec. Lemahabang, Kab Cirebon' }}</p>
                <p class="text-white-50 mb-3"><i class="fa fa-phone-alt me-3 text-primary"></i>{{ $profile->phone ?? '(0231) 8639355' }}</p>
                <p class="text-white-50 mb-3"><i class="fa fa-envelope me-3 text-primary"></i>{{ $profile->email ?? 'smpn02la@gmail.com' }}</p>
                <p class="text-white-50 mb-0"><i class="fa fa-globe me-3 text-primary"></i>smpn2lemahabang.sch.id</p>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="copyright py-4 border-top border-secondary">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    <span class="text-white-50">&copy; {{ date('Y') }} <a class="border-bottom text-white text-decoration-none" href="{{ route('home') }}">Official Web SMPN 2 Lemahabang</a>. All Rights Reserved.</span>
                </div>
                <div class="col-md-6 text-center text-md-end text-white-50">
                    NPSN: {{ $profile->npsn ?? '20214811' }} | Terakreditasi {{ $profile->accreditation ?? 'A' }}
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Footer End -->
