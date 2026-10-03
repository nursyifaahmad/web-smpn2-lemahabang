@extends('layouts.app')

@section('title', 'Beranda - Official Web SMPN 2 Lemahabang (Xpendala)')

@section('content')
<!-- Carousel Hero Start -->
<div class="header-carousel owl-carousel">
    <div class="header-carousel-item position-relative">
        <img src="{{ asset('assets/img/carousel-1.jpg') }}" class="img-fluid w-100" alt="SMPN 2 Lemahabang">
        <div class="carousel-caption d-flex align-items-center">
            <div class="container">
                <div class="row justify-content-center text-center">
                    <div class="col-xl-9 col-lg-10 animated fadeInUp px-3">
                        <div class="badge bg-primary px-3 py-2 text-uppercase mb-2 mb-md-3 rounded-pill small">Official Website</div>
                        <h1 class="text-uppercase text-white fw-bold mb-2 mb-md-3 hero-title">SMPN 2 LEMAHABANG</h1>
                        <p class="hero-desc text-light mb-3 mb-md-4">"Gotong Royong, Inovatif, Aktif, Taqwa (GIAT), dan Berwawasan Lingkungan"</p>
                        <div class="d-flex flex-column flex-sm-row justify-content-center gap-2 gap-sm-3">
                            <a class="btn btn-primary rounded-pill py-2 py-sm-3 px-4 px-md-5 fw-bold" href="{{ route('akademik.index') }}">
                                <i class="fas fa-book-open me-2"></i> Portal Materi Guru
                            </a>
                            <a class="btn btn-outline-light rounded-pill py-2 py-sm-3 px-4 px-md-5 fw-bold" href="{{ route('spmb') }}">
                                <i class="fas fa-graduation-cap me-2"></i> Info SPMB Baru
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="header-carousel-item position-relative">
        <img src="{{ asset('assets/img/carousel-2.jpg') }}" class="img-fluid w-100" alt="Prestasi SMPN 2 Lemahabang">
        <div class="carousel-caption d-flex align-items-center">
            <div class="container">
                <div class="row justify-content-center text-center">
                    <div class="col-xl-9 col-lg-10 animated fadeInUp px-3">
                        <div class="badge bg-warning text-dark px-3 py-2 text-uppercase mb-2 mb-md-3 rounded-pill small fw-bold">Sekolah Adiwiyata & Berprestasi</div>
                        <h1 class="text-uppercase text-white fw-bold mb-2 mb-md-3 hero-title">KAMPUS BERSIH & BERMUTU</h1>
                        <p class="hero-desc text-light mb-3 mb-md-4">Mempersiapkan Generasi Berakhlak Mulia, Cerdas, dan Mandiri Menuju Indonesia Emas.</p>
                        <div class="d-flex flex-column flex-sm-row justify-content-center gap-2 gap-sm-3">
                            <a class="btn btn-primary rounded-pill py-2 py-sm-3 px-4 px-md-5 fw-bold" href="{{ route('profil.visi-misi') }}">
                                <i class="fas fa-eye me-2"></i> Visi & Misi
                            </a>
                            <a class="btn btn-light rounded-pill py-2 py-sm-3 px-4 px-md-5 fw-bold text-primary" href="{{ route('profil.guru') }}">
                                <i class="fas fa-users me-2"></i> Dewan Guru ({{ $guruCount }})
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Carousel Hero End -->

<!-- Quick Stats Strip -->
<div class="container-fluid bg-primary text-white py-4 shadow-sm">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-md-3 col-6">
                <h2 class="text-white fw-bold mb-0">A</h2>
                <p class="text-white-50 mb-0">Akreditasi Sekolah</p>
            </div>
            <div class="col-md-3 col-6">
                <h2 class="text-white fw-bold mb-0">{{ $guruCount }}</h2>
                <p class="text-white-50 mb-0">Tenaga Pendidik (Guru)</p>
            </div>
            <div class="col-md-3 col-6">
                <h2 class="text-white fw-bold mb-0">{{ $staffCount }}</h2>
                <p class="text-white-50 mb-0">Staf Tata Usaha</p>
            </div>
            <div class="col-md-3 col-6">
                <h2 class="text-white fw-bold mb-0">2008</h2>
                <p class="text-white-50 mb-0">Berdiri & Beroperasi</p>
            </div>
        </div>
    </div>
</div>

<!-- Tentang Kami Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5 wow fadeInUp text-center" data-wow-delay="0.1s">
                <div class="p-4 bg-light rounded-4 shadow-sm">
                    <img class="img-fluid" src="{{ asset('assets/img/logo-xpendala.png') }}" alt="Logo Xpendala" style="max-height: 320px;">
                </div>
            </div>
            <div class="col-lg-7 wow fadeInUp" data-wow-delay="0.3s">
                <div class="d-inline-block rounded-pill bg-primary text-white py-1 px-3 mb-3 fw-bold">Tentang Kami</div>
                <h2 class="display-6 fw-bold mb-3">{{ $profile->school_name ?? 'SMP Negeri 2 Lemahabang' }}</h2>
                <div class="bg-light border-start border-5 border-primary rounded p-4 mb-4">
                    <p class="text-dark text-justify mb-0">
                        {{ $profile->welcome_message ?? 'Sekolah Menengah Pertama Negeri (SMPN) 2 Lemahabang merupakan salah satu sekolah negeri favorit di Kabupaten Cirebon yang terakreditasi A, berdiri dan beroperasi sejak 10 Maret 2008. Berkomitmen mendidik putra-putri daerah dengan nilai gotong royong, inovatif, aktif, taqwa, dan berwawasan lingkungan.' }}
                    </p>
                </div>
                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle text-primary fs-4 me-2"></i>
                            <span class="fw-semibold">Laboratorium UBK & CAT</span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle text-primary fs-4 me-2"></i>
                            <span class="fw-semibold">Kurikulum Merdeka Berkarakter</span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle text-primary fs-4 me-2"></i>
                            <span class="fw-semibold">Binaan Adiwiyata Berwawasan Hijau</span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle text-primary fs-4 me-2"></i>
                            <span class="fw-semibold">Ekstrakurikuler Aktif & Berprestasi</span>
                        </div>
                    </div>
                </div>
                <a class="btn btn-primary rounded-pill py-3 px-4" href="{{ route('profil.visi-misi') }}">
                    Baca Visi & Misi Lengkap <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>
</div>
<!-- Tentang Kami End -->

<!-- Fasilitas Singkat Start -->
<div class="container-fluid bg-light py-5">
    <div class="container py-4">
        <div class="text-center mx-auto pb-4 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 700px;">
            <div class="d-inline-block rounded-pill bg-primary text-white py-1 px-3 mb-2 fw-bold">Sarana & Prasarana</div>
            <h2 class="display-6 fw-bold">Fasilitas Penunjang Belajar</h2>
            <p class="text-muted">Fasilitas modern dan lengkap untuk menunjang kegiatan akademis dan non-akademis siswa.</p>
        </div>
        <div class="row g-4">
            @foreach($facilities as $fac)
            <div class="col-md-6 col-lg-3 wow fadeInUp" data-wow-delay="0.2s">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                    <img src="{{ asset($fac->photo ?? 'assets/img/service-1.jpg') }}" class="card-img-top" alt="{{ $fac->name }}" style="height: 180px; object-fit: cover;">
                    <div class="card-body p-4 text-center">
                        <h5 class="fw-bold mb-2">{{ $fac->name }}</h5>
                        <p class="text-muted small text-justify mb-0">{{ Str::limit($fac->description, 95) }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('fasilitas') }}" class="btn btn-outline-primary rounded-pill px-4 py-2">
                Lihat Semua Fasilitas <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</div>
<!-- Fasilitas End -->

<!-- Berita & Pengumuman Terbaru Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center mx-auto pb-4 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 700px;">
            <div class="d-inline-block rounded-pill bg-primary text-white py-1 px-3 mb-2 fw-bold">Kabar Sekolah</div>
            <h2 class="display-6 fw-bold">Berita & Informasi Terbaru</h2>
            <p class="text-muted">Dapatkan informasi terkini mengenai kegiatan, prestasi, dan agenda SMPN 2 Lemahabang.</p>
        </div>
        <div class="row g-4">
            @forelse($latestPosts as $post)
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.2s">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                    <img src="{{ $post->thumbnail ? asset('storage/' . $post->thumbnail) : asset('assets/img/carousel-1.jpg') }}" class="card-img-top" alt="{{ $post->title }}" style="height: 200px; object-fit: cover;">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge {{ $post->category === 'pengumuman' ? 'bg-danger' : 'bg-primary' }} text-capitalize">
                                {{ $post->category }}
                            </span>
                            <small class="text-muted"><i class="far fa-calendar-alt me-1"></i> {{ $post->published_at ? $post->published_at->format('d M Y') : $post->created_at->format('d M Y') }}</small>
                        </div>
                        <h5 class="fw-bold mb-3">
                            <a href="{{ route('berita.show', $post->slug) }}" class="text-dark text-decoration-none hover-primary">
                                {{ Str::limit($post->title, 60) }}
                            </a>
                        </h5>
                        <p class="text-muted small text-justify mb-3">
                            {{ Str::limit(strip_tags($post->content), 110) }}
                        </p>
                        <a href="{{ route('berita.show', $post->slug) }}" class="text-primary fw-semibold small text-decoration-none">
                            Selengkapnya <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center text-muted">Belum ada berita yang diterbitkan.</div>
            @endforelse
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('berita.index') }}" class="btn btn-outline-primary rounded-pill px-4 py-2">
                Lihat Semua Berita & Pengumuman <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</div>
<!-- Berita End -->

<!-- Cuplikan Dewan Guru Start -->
<div class="container-fluid bg-light py-5">
    <div class="container py-4">
        <div class="text-center mx-auto pb-4 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 700px;">
            <div class="d-inline-block rounded-pill bg-primary text-white py-1 px-3 mb-2 fw-bold">Tenaga Pendidik</div>
            <h2 class="display-6 fw-bold">Dewan Guru SMPN 2 Lemahabang</h2>
            <p class="text-muted">Guru-guru berdedikasi, berwawasan luas, dan berkomitmen membimbing siswa meraih prestasi terbaik.</p>
        </div>
        <div class="row g-4">
            @foreach($teachers as $guru)
            <div class="col-md-6 col-lg-3 wow fadeInUp" data-wow-delay="0.2s">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden text-center p-3 h-100">
                    <img src="{{ asset($guru->photo ?? 'assets/img/avatar-2.png') }}" class="rounded-circle mx-auto mb-3" alt="{{ $guru->name }}" style="width: 110px; height: 110px; object-fit: cover; background: #e9ecef;">
                    <h6 class="fw-bold mb-1 text-dark">{{ $guru->name }}</h6>
                    <small class="text-primary fw-medium">{{ $guru->role_title }}</small>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('profil.guru') }}" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold">
                Lihat Seluruh Dewan Guru ({{ $guruCount }}) & Staf TU <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</div>
<!-- Cuplikan Dewan Guru End -->

<!-- Sambutan Kepala Sekolah Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-primary text-white p-4 p-md-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-3 text-center">
                    <img src="{{ asset($profile->headmaster_photo ?? 'assets/img/avatar-1.png') }}" alt="Kepala Sekolah" class="img-fluid rounded-circle border border-4 border-white shadow" style="width: 170px; height: 170px; object-fit: cover; background: white;">
                    <h5 class="text-white fw-bold mt-3 mb-0">{{ $profile->headmaster_name ?? 'Teti Kusmiyati, S.Pd., M.M.' }}</h5>
                    <small class="text-white-50">Kepala Sekolah</small>
                </div>
                <div class="col-lg-9">
                    <div class="badge bg-white text-primary px-3 py-1 rounded-pill fw-bold mb-3">Kata Sambutan</div>
                    <h3 class="text-white fw-bold mb-3">Selamat Datang di Kampus Juara SMPN 2 Lemahabang</h3>
                    <p class="text-white-50 text-justify mb-4" style="line-height: 1.8;">
                        "Pendidikan adalah lentera penerang masa depan. Melalui sinergi guru, staf, orang tua, dan masyarakat, kami senantiasa berikhtiar menciptakan atmosfer pembelajaran yang religius, inovatif, dan ramah lingkungan. Mari bersama-sama kita wujudkan generasi cerdas dan berkarakter mulia."
                    </p>
                    <a href="{{ route('profil.kepala-sekolah') }}" class="btn btn-light rounded-pill px-4 py-2 text-primary fw-bold">
                        Biodata Kepala Sekolah <i class="fas fa-user ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Sambutan Kepala Sekolah End -->

<!-- Demografi & Google Maps Start -->
<div class="container-fluid pb-5">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="rounded-4 overflow-hidden shadow-sm h-100" style="min-height: 380px;">
                    <iframe src="{{ $profile->maps_embed ?? 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3961.459875434383!2d108.60447497475619!3d-6.835335693162699!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6f1b2df965f223%3A0xf590dbc715e8a3a7!2sSMP%20Negeri%202%20Lemahabang!5e0!3m2!1sid!2sid!4v1739331614667!5m2!1sid!2sid' }}" width="100%" height="380" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                <div class="p-4 p-md-5 bg-light rounded-4 shadow-sm">
                    <div class="d-inline-block rounded-pill bg-primary text-white py-1 px-3 mb-2 fw-bold">Letak Geografis</div>
                    <h3 class="fw-bold mb-3">Demografi SMPN 2 Lemahabang</h3>
                    <p class="text-muted text-justify mb-4">
                        SMPN 2 Lemahabang Kecamatan Lemahabang Kabupaten Cirebon secara geografis terletak pada 6°50'06.6"LS dan 108°36'26.1"BT, berada pada daerah dataran tinggi dengan ketinggian ±250 meter di atas permukaan laut (mdpl), memberikan suasana belajar yang sejuk, nyaman, dan kondusif.
                    </p>
                    <a class="btn btn-primary rounded-pill py-3 px-4" href="https://maps.app.goo.gl/nvdnCpaQgGR5m5wt7" target="_blank">
                        Buka di Google Maps <i class="fas fa-external-link-alt ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Demografi & Google Maps End -->
@endsection
