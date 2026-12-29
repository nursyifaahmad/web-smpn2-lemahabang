@extends('layouts.app')

@section('title', 'SMP Negeri 2 Lemahabang (Xpendala) - Beranda Resmi')

@section('content')
<!-- Hero Section Start -->
<section class="hero-banner">
    <div class="container-xl">
        <div class="row align-items-center g-5">
            <!-- Left Headline & CTA -->
            <div class="col-lg-7">
                <div class="d-inline-flex align-items-center badge-soft-primary mb-3">
                    <i class="fas fa-sparkles text-primary me-2"></i>
                    <span>Portal Resmi SMP Negeri 2 Lemahabang</span>
                </div>
                <h1 class="hero-headline mb-3">
                    Mewujudkan Generasi Unggul, <span class="gradient-text">Berkarakter GIAT</span> & Berwawasan Lingkungan.
                </h1>
                <p class="hero-subtitle mb-4">
                    Sekolah Menengah Pertama Negeri favorit di Cirebon Timur dengan Akreditasi {{ $profile->accreditation ?: 'A' }}. Mengembangkan potensi peserta didik melalui Kurikulum Merdeka yang inovatif, kultur gotong royong, dan lingkungan belajar yang asri.
                </p>

                <!-- Actions -->
                <div class="d-flex flex-wrap gap-3 mb-4 mb-md-5">
                    <a href="{{ route('spmb') }}" class="btn btn-primary rounded-pill px-4 py-3 d-inline-flex align-items-center">
                        <i class="fas fa-graduation-cap me-2"></i>
                        <span>Info Pendaftaran Murid Baru</span>
                        <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>

                <!-- Floating Stats Strip -->
                <div class="row g-2 g-md-3">
                    <div class="col-12 col-sm-6">
                        <div class="stat-strip-card p-2 p-md-3 bg-white rounded-3 rounded-md-4 border shadow-sm h-100">
                            <div class="d-flex align-items-center">
                                <div class="stat-icon-wrapper badge-soft-warm p-2 rounded-circle me-2 me-md-3">
                                    <i class="fas fa-award text-warning"></i>
                                </div>
                                <div>
                                    <div class="stat-title text-dark">{{ $profile->resolveStat1Title() }}</div>
                                    <div class="stat-subtitle text-muted">{{ $profile->resolveStat1Subtitle() }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6">
                        <div class="stat-strip-card p-2 p-md-3 bg-white rounded-3 rounded-md-4 border shadow-sm h-100">
                            <div class="d-flex align-items-center">
                                <div class="stat-icon-wrapper badge-soft-primary p-2 rounded-circle me-2 me-md-3">
                                    <i class="fas fa-chalkboard-teacher text-primary"></i>
                                </div>
                                <div>
                                    <div class="stat-title text-dark">{{ $profile->resolveStat2Title($guruCount) }}</div>
                                    <div class="stat-subtitle text-muted">{{ $profile->resolveStat2Subtitle() }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6">
                        <div class="stat-strip-card p-2 p-md-3 bg-white rounded-3 rounded-md-4 border shadow-sm h-100">
                            <div class="d-flex align-items-center">
                                <div class="stat-icon-wrapper p-2 rounded-circle me-2 me-md-3" style="background-color: #eef2ff; color: #4f46e5;">
                                    <i class="fas fa-user-tie"></i>
                                </div>
                                <div>
                                    <div class="stat-title text-dark">{{ $profile->resolveStat4Title($staffCount) }}</div>
                                    <div class="stat-subtitle text-muted">{{ $profile->resolveStat4Subtitle() }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6">
                        <div class="stat-strip-card p-2 p-md-3 bg-white rounded-3 rounded-md-4 border shadow-sm h-100">
                            <div class="d-flex align-items-center">
                                <div class="stat-icon-wrapper p-2 rounded-circle me-2 me-md-3" style="background-color: #ecfdf5; color: #059669;">
                                    <i class="fas fa-leaf"></i>
                                </div>
                                <div>
                                    <div class="stat-title text-dark">{{ $profile->resolveStat3Title() }}</div>
                                    <div class="stat-subtitle text-muted">{{ $profile->resolveStat3Subtitle() }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Interactive Visual Collage -->
            <div class="col-lg-5">
                <div class="ps-lg-3">
                    <!-- Main Featured Photo with Modern Radius -->
                    <div class="card-modern rounded-5 overflow-hidden shadow-lg border-0 position-relative">
                        <img src="{{ $profile->hero_image_url }}"
                             alt="Gedung SMPN 2 Lemahabang"
                             class="img-fluid w-100 hero-featured-img"
                             onerror="this.onerror=null; this.src='{{ asset('assets/img/carousel-1.jpg') }}';">
                        <div class="position-absolute bottom-0 start-0 end-0 px-4 pb-4 pt-5"
                             style="background: linear-gradient(180deg, rgba(15, 23, 42, 0) 0%, rgba(15, 23, 42, 0.58) 45%, rgba(15, 23, 42, 0.92) 100%);">
                            <span class="badge bg-warning text-dark fw-bold rounded-pill mb-2">Xpendala</span>
                            <h5 class="text-white fw-bold mb-1">{{ $profile->school_name ?? 'SMP Negeri 2 Lemahabang' }}</h5>
                            <small class="text-white-50 d-block">Cipeujeuh Kulon, Lemahabang, Cirebon</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Hero Section End -->

<!-- Nilai Budaya GIAT Start -->
<section class="py-5" style="background-color: #ffffff;">
    <div class="container-xl py-3">
        <div class="text-center mx-auto mb-5" style="max-width: 680px;">
            <span class="badge-soft-primary mb-2">Filosofi & Nilai Dasar</span>
            <h2 class="fw-bold text-dark">Budaya Sekolah "GIAT"</h2>
            <p class="text-muted">Landasan karakter seluruh warga SMPN 2 Lemahabang dalam bertindak, belajar, dan mengabdi.</p>
        </div>

        <div class="row g-4">
            <!-- G: Gotong Royong -->
            <div class="col-md-6 col-lg-3">
                <div class="bento-card h-100">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="bento-icon-wrapper mb-0 flex-shrink-0">
                            <i class="fas fa-hands-helping"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-0">Gotong Royong</h5>
                    </div>
                    <p class="text-muted small mb-0">Menjunjung tinggi kebersamaan, rasa kepedulian, tolong-menolong, dan toleransi antar sesama.</p>
                </div>
            </div>

            <!-- I: Inovatif -->
            <div class="col-md-6 col-lg-3">
                <div class="bento-card h-100">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="bento-icon-wrapper mb-0 flex-shrink-0" style="color: #0284c7; background: rgba(2, 132, 199, 0.1);">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-0">Inovatif</h5>
                    </div>
                    <p class="text-muted small mb-0">Berpikir kreatif dan memanfaatkan teknologi digital guna menciptakan terobosan dalam pembelajaran.</p>
                </div>
            </div>

            <!-- A: Aktif -->
            <div class="col-md-6 col-lg-3">
                <div class="bento-card h-100">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="bento-icon-wrapper mb-0 flex-shrink-0" style="color: #f59e0b; background: rgba(245, 158, 11, 0.1);">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-0">Aktif</h5>
                    </div>
                    <p class="text-muted small mb-0">Antusias berpartisipasi dalam dinamika akademik, ekstrakurikuler, dan kompetisi kesiswaan.</p>
                </div>
            </div>

            <!-- T: Taqwa -->
            <div class="col-md-6 col-lg-3">
                <div class="bento-card h-100">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="bento-icon-wrapper mb-0 flex-shrink-0" style="color: #059669; background: rgba(5, 150, 105, 0.1);">
                            <i class="fas fa-praying-hands"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-0">Taqwa</h5>
                    </div>
                    <p class="text-muted small mb-0">Menjadikan iman dan akhlak mulia sebagai fondasi utama setiap langkah pendidikan peserta didik.</p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Nilai Budaya GIAT End -->

<!-- Sambutan Kepala Sekolah Start -->
<section class="py-5" style="background-color: #f8fafc;">
    <div class="container-xl py-3">
        <div class="card-modern border-0 p-4 p-lg-5 position-relative overflow-hidden" style="background: linear-gradient(135deg, #0e7490 0%, #155e75 60%, #164e63 100%);">
            <!-- Decorative circle glow -->
            <div class="position-absolute top-0 end-0" style="width: 380px; height: 380px; background: radial-gradient(circle, rgba(255,255,255,0.12) 0%, transparent 70%); pointer-events: none;"></div>

            <div class="row align-items-center g-4 g-lg-5 position-relative">
                <div class="col-lg-4 text-center">
                    <div class="d-inline-block position-relative">
                        <img src="{{ !empty($profile->headmaster_photo) ? $profile->headmaster_photo_url : ($currentHeadmaster?->photo_url ?? asset('assets/img/avatar-1.png')) }}" 
                             alt="{{ $currentHeadmaster?->name ?? $profile->headmaster_name ?? 'Kepala Sekolah' }}" 
                             class="img-fluid rounded-4 shadow-lg border border-3 border-white" 
                             style="width: 220px; height: 260px; object-fit: cover; object-position: top center; background: #ffffff;"
                             onerror="this.onerror=null; this.src='{{ asset('assets/img/avatar-1.png') }}';">
                        <div class="position-absolute bottom-0 start-50 translate-middle-x mb-n3">
                            <span class="badge bg-warning text-dark fw-bold rounded-pill px-3 py-2 shadow-sm">
                                <i class="fas fa-check-circle me-1"></i> Kepala Sekolah
                            </span>
                        </div>
                    </div>
                    <h5 class="text-white fw-bold mt-4 mb-1">{{ $currentHeadmaster?->name ?? $profile->headmaster_name ?? 'Teti Kusmiyati, S.Pd., M.M.' }}</h5>
                    <small class="text-white-50">NIP: {{ $currentHeadmaster?->nip ?? $profile->headmaster_nip ?? '-' }}</small>
                </div>

                <div class="col-lg-8">
                    <span class="badge bg-white text-primary rounded-pill px-3 py-1 fw-bold mb-3">
                        <i class="fas fa-quote-left me-1"></i> Kata Sambutan
                    </span>
                    <h3 class="text-white fw-bold mb-3" style="letter-spacing: -0.02em;">
                        Selamat Datang di Portal Resmi SMPN 2 Lemahabang
                    </h3>
                    <p class="text-white-50 mb-4 text-justify" style="line-height: 1.8; font-size: 1.02rem;">
                        "{{ !empty($profile->welcome_message) ? $profile->welcome_message : ($currentHeadmaster?->quote ?? 'Pendidikan adalah lentera yang menuntun generasi muda meraih masa depan gemilang. Melalui sinergi erat dewan guru, staf, komite sekolah, dan orang tua, kami berkomitmen menghadirkan atmosfer pembelajaran yang religius, merdeka, dan berwawasan lingkungan asri. Mari bersama membimbing tunas bangsa menjadi pribadi yang cerdas, berdaya saing, dan berakhlak terpuji.') }}"
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('profil.kepala-sekolah') }}" class="btn btn-light rounded-pill px-4 py-2 text-primary fw-bold">
                            Biodata & Program Kerja <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                        <a href="{{ route('profil.guru') }}" class="btn btn-outline-light rounded-pill px-4 py-2">
                            Kenali Dewan Guru ({{ $guruCount }})
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Sambutan Kepala Sekolah End -->


<!-- Berita & Informasi Start -->
<section class="py-5" style="background-color: #ffffff;">
    <div class="container-xl py-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4">
            <div>
                <span class="badge-soft-primary mb-2">Warta & Kabar Sekolah</span>
                <h2 class="fw-bold text-dark mb-0">Berita & Informasi Terbaru</h2>
            </div>
            <a href="{{ route('berita.index') }}" class="btn btn-outline-primary rounded-pill px-4 py-2 mt-3 mt-md-0">
                Arsip Berita Lengkap <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            @forelse($latestPosts as $post)
            <div class="col-lg-4 col-md-6">
                <div class="card-modern h-100 d-flex flex-column">
                    <div class="overflow-hidden" style="height: 200px;">
                        <img src="{{ $post->thumbnail ? asset('storage/' . $post->thumbnail) : asset('assets/img/carousel-1.jpg') }}" class="w-100 h-100" alt="{{ $post->title }}" style="object-fit: cover;">
                    </div>
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="d-flex align-items-center gap-2">
                                @if($post->is_new)
                                    <span class="badge-new">NEW</span>
                                @endif
                                <span class="badge {{ $post->category === 'pengumuman' ? 'bg-danger' : 'bg-primary' }} text-capitalize rounded-pill px-2 py-1" style="font-size: 11px;">
                                    {{ $post->category }}
                                </span>
                            </div>
                            <small class="text-muted">
                                <i class="far fa-calendar-alt me-1"></i> {{ $post->published_at ? $post->published_at->format('d M Y') : $post->created_at->format('d M Y') }}
                            </small>
                        </div>
                        <h5 class="fw-bold mb-2">
                            <a href="{{ route('berita.show', $post->slug) }}" class="text-dark text-decoration-none hover-primary">
                                {{ Str::limit($post->title, 65) }}
                            </a>
                        </h5>
                        <p class="text-muted small flex-grow-1 mb-3">
                            {{ $post->getExcerpt(105) }}
                        </p>
                        <a href="{{ route('berita.show', $post->slug) }}" class="text-primary fw-semibold small text-decoration-none mt-auto">
                            Baca Selengkapnya <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center text-muted py-4">Belum ada berita yang diterbitkan.</div>
            @endforelse
        </div>
    </div>
</section>
<!-- Berita & Informasi End -->

<!-- Banner CTA SPMB Start -->
 <!--
<section class="py-5" style="background-color: #f8fafc;">
    <div class="container-xl py-2">
        <div class="card-modern p-4 p-lg-5 text-white position-relative overflow-hidden" style="background: linear-gradient(135deg, #090d16 0%, #0e7490 100%);">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="badge bg-warning text-dark fw-bold rounded-pill px-3 py-1 mb-3">Penerimaan Siswa Baru (SPMB)</span>
                    <h2 class="text-white fw-bold mb-2">Bergabunglah Menjadi Bagian dari Keluarga Besar SMPN 2 Lemahabang</h2>
                    <p class="text-white-50 mb-0" style="font-size: 1.05rem;">
                        Informasi syarat pendaftaran, jalur prestasi, afirmasi, zonasi, serta panduan pendaftaran peserta didik baru tahun ajaran baru.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('spmb') }}" class="btn btn-warning text-dark fw-bold rounded-pill px-4 py-3 shadow-lg">
                        <i class="fas fa-info-circle me-2"></i> Lihat Panduan SPMB
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
-->
<!-- Banner CTA SPMB End -->


@endsection
