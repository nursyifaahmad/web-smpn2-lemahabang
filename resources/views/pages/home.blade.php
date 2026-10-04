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
                    Sekolah Menengah Pertama Negeri favorit di Cirebon Timur dengan Akreditasi A. Mengembangkan potensi peserta didik melalui Kurikulum Merdeka yang inovatif, kultur gotong royong, dan lingkungan belajar yang asri.
                </p>

                <!-- Actions -->
                <div class="d-flex flex-wrap gap-3 mb-5">
                    <a href="{{ route('profil.visi-misi') }}" class="btn btn-primary rounded-pill px-4 py-3 d-inline-flex align-items-center">
                        <span>Jelajahi Profil Sekolah</span>
                        <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                    <a href="{{ route('akademik.index') }}" class="btn btn-outline-primary rounded-pill px-4 py-3 d-inline-flex align-items-center">
                        <i class="fas fa-book-reader me-2"></i>
                        <span>Portal Materi Guru</span>
                    </a>
                    <a href="{{ route('spmb') }}" class="btn btn-light border rounded-pill px-4 py-3 d-inline-flex align-items-center text-dark">
                        <i class="fas fa-graduation-cap me-2 text-primary"></i>
                        <span>Info SPMB</span>
                    </a>
                </div>

                <!-- Floating Stats Strip -->
                <div class="row g-3">
                    <div class="col-sm-4 col-6">
                        <div class="p-3 bg-white rounded-4 border shadow-sm h-100">
                            <div class="d-flex align-items-center">
                                <div class="badge-soft-warm p-2 rounded-circle me-3">
                                    <i class="fas fa-award fs-5 text-warning"></i>
                                </div>
                                <div>
                                    <h4 class="fw-bold mb-0 text-dark">Akreditasi A</h4>
                                    <small class="text-muted">BAN-S/M Unggul</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4 col-6">
                        <div class="p-3 bg-white rounded-4 border shadow-sm h-100">
                            <div class="d-flex align-items-center">
                                <div class="badge-soft-primary p-2 rounded-circle me-3">
                                    <i class="fas fa-chalkboard-teacher fs-5 text-primary"></i>
                                </div>
                                <div>
                                    <h4 class="fw-bold mb-0 text-dark">{{ $guruCount + $staffCount }}</h4>
                                    <small class="text-muted">Guru & Staf Ahli</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4 col-12">
                        <div class="p-3 bg-white rounded-4 border shadow-sm h-100">
                            <div class="d-flex align-items-center">
                                <div class="p-2 rounded-circle me-3" style="background-color: #ecfdf5; color: #059669;">
                                    <i class="fas fa-leaf fs-5"></i>
                                </div>
                                <div>
                                    <h4 class="fw-bold mb-0 text-dark">Adiwiyata</h4>
                                    <small class="text-muted">Kampus Asri & Hijau</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Interactive Visual Collage -->
            <div class="col-lg-5">
                <div class="position-relative ps-lg-3">
                    <!-- Main Featured Photo with Modern Radius -->
                    <div class="card-modern rounded-5 overflow-hidden shadow-lg border-0 position-relative">
                        <img src="{{ asset('assets/img/carousel-1.jpg') }}" alt="Gedung SMPN 2 Lemahabang" class="img-fluid w-100" style="height: 440px; object-fit: cover;">
                        <div class="position-absolute bottom-0 start-0 end-0 p-4" style="background: linear-gradient(180deg, transparent 0%, rgba(15, 23, 42, 0.85) 100%);">
                            <span class="badge bg-warning text-dark fw-bold rounded-pill mb-1">Kampus Xpendala</span>
                            <h5 class="text-white fw-bold mb-0">SMP Negeri 2 Lemahabang</h5>
                            <small class="text-white-50">Sindanglaut, Lemahabang, Cirebon</small>
                        </div>
                    </div>

                    <!-- Floating Mini Card 1: Top Right -->
                    <div class="floating-stat-card position-absolute top-0 end-0 translate-middle-y d-none d-sm-flex align-items-center shadow-lg" style="margin-top: 30px; margin-right: -15px;">
                        <div class="p-2 bg-primary text-white rounded-3 me-3">
                            <i class="fas fa-trophy"></i>
                        </div>
                        <div>
                            <div class="fw-bold text-dark small">Prestasi Juara</div>
                            <small class="text-muted" style="font-size: 11px;">Akademik & Seni</small>
                        </div>
                    </div>

                    <!-- Floating Mini Card 2: Bottom Left -->
                    <div class="floating-stat-card position-absolute bottom-0 start-0 translate-middle-y d-none d-sm-flex align-items-center shadow-lg" style="margin-bottom: -15px; margin-left: -20px;">
                        <div class="p-2 bg-success text-white rounded-3 me-3">
                            <i class="fas fa-seedling"></i>
                        </div>
                        <div>
                            <div class="fw-bold text-dark small">Eco School</div>
                            <small class="text-muted" style="font-size: 11px;">Budaya Peduli Sampah</small>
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
                    <div class="bento-icon-wrapper">
                        <i class="fas fa-hands-helping"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Gotong Royong</h5>
                    <p class="text-muted small mb-0">Menjunjung tinggi kebersamaan, rasa kepedulian, tolong-menolong, dan toleransi antar sesama.</p>
                </div>
            </div>

            <!-- I: Inovatif -->
            <div class="col-md-6 col-lg-3">
                <div class="bento-card h-100">
                    <div class="bento-icon-wrapper" style="color: #0284c7; background: rgba(2, 132, 199, 0.1);">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Inovatif</h5>
                    <p class="text-muted small mb-0">Berpikir kreatif dan memanfaatkan teknologi digital guna menciptakan terobosan dalam pembelajaran.</p>
                </div>
            </div>

            <!-- A: Aktif -->
            <div class="col-md-6 col-lg-3">
                <div class="bento-card h-100">
                    <div class="bento-icon-wrapper" style="color: #f59e0b; background: rgba(245, 158, 11, 0.1);">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Aktif</h5>
                    <p class="text-muted small mb-0">Antusias berpartisipasi dalam dinamika akademik, ekstrakurikuler, dan kompetisi kesiswaan.</p>
                </div>
            </div>

            <!-- T: Taqwa -->
            <div class="col-md-6 col-lg-3">
                <div class="bento-card h-100">
                    <div class="bento-icon-wrapper" style="color: #059669; background: rgba(5, 150, 105, 0.1);">
                        <i class="fas fa-praying-hands"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Taqwa</h5>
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
                        <img src="{{ asset($profile->headmaster_photo ?? 'assets/img/avatar-1.png') }}" alt="Kepala Sekolah" class="img-fluid rounded-4 shadow-lg border border-3 border-white" style="width: 220px; height: 260px; object-fit: cover; background: #ffffff;">
                        <div class="position-absolute bottom-0 start-50 translate-middle-x mb-n3">
                            <span class="badge bg-warning text-dark fw-bold rounded-pill px-3 py-2 shadow-sm">
                                <i class="fas fa-check-circle me-1"></i> Kepala Sekolah
                            </span>
                        </div>
                    </div>
                    <h5 class="text-white fw-bold mt-4 mb-1">{{ $profile->headmaster_name ?? 'Teti Kusmiyati, S.Pd., M.M.' }}</h5>
                    <small class="text-white-50">NIP: {{ $profile->headmaster_nip ?? '-' }}</small>
                </div>

                <div class="col-lg-8">
                    <span class="badge bg-white text-primary rounded-pill px-3 py-1 fw-bold mb-3">
                        <i class="fas fa-quote-left me-1"></i> Kata Sambutan
                    </span>
                    <h3 class="text-white fw-bold mb-3" style="letter-spacing: -0.02em;">
                        Selamat Datang di Portal Resmi SMPN 2 Lemahabang
                    </h3>
                    <p class="text-white-50 mb-4" style="line-height: 1.8; font-size: 1.02rem;">
                        "Pendidikan adalah lentera yang menuntun generasi muda meraih masa depan gemilang. Melalui sinergi erat dewan guru, staf, komite sekolah, dan orang tua, kami berkomitmen menghadirkan atmosfer pembelajaran yang religius, merdeka, dan berwawasan lingkungan asri. Mari bersama membimbing tunas bangsa menjadi pribadi yang cerdas, berdaya saing, dan berakhlak terpuji."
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

<!-- Fasilitas Bento Grid Start -->
<section class="py-5" style="background-color: #ffffff;">
    <div class="container-xl py-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4">
            <div>
                <span class="badge-soft-primary mb-2">Sarana & Prasarana</span>
                <h2 class="fw-bold text-dark mb-0">Fasilitas Kampus Penunjang Prestasi</h2>
            </div>
            <a href="{{ route('fasilitas') }}" class="btn btn-outline-primary rounded-pill px-4 py-2 mt-3 mt-md-0">
                Lihat Seluruh Fasilitas <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            @foreach($facilities as $index => $fac)
            <div class="{{ $loop->first ? 'col-lg-6' : 'col-lg-3 col-md-6' }}">
                <div class="card-modern h-100 position-relative">
                    <div class="overflow-hidden" style="height: {{ $loop->first ? '260px' : '180px' }};">
                        <img src="{{ asset($fac->photo ?? 'assets/img/service-1.jpg') }}" class="w-100 h-100" alt="{{ $fac->name }}" style="object-fit: cover; transition: transform 0.5s ease;">
                    </div>
                    <div class="p-4">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <h5 class="fw-bold text-dark mb-0">{{ $fac->name }}</h5>
                            <span class="badge bg-light text-primary rounded-pill small">Kampus Xpendala</span>
                        </div>
                        <p class="text-muted small mb-0">{{ Str::limit($fac->description, 110) }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
<!-- Fasilitas Bento Grid End -->

<!-- Modul Akademik Terbaru Start -->
@if(isset($latestMaterials) && $latestMaterials->count() > 0)
<section class="py-5" style="background-color: #f8fafc;">
    <div class="container-xl py-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4">
            <div>
                <span class="badge-soft-primary mb-2">Portal Pembelajaran Siswa</span>
                <h2 class="fw-bold text-dark mb-0">Materi & Modul Ajar Terkini</h2>
            </div>
            <a href="{{ route('akademik.index') }}" class="btn btn-primary rounded-pill px-4 py-2 mt-3 mt-md-0">
                Semua Materi Ajar ({{ $materialsCount }}) <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            @foreach($latestMaterials as $mat)
            <div class="col-lg-4 col-md-6">
                <div class="card-modern h-100 d-flex flex-column p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="d-flex gap-2 align-items-center flex-wrap">
                            @if($mat->is_new)
                                <span class="badge-new">NEW</span>
                            @endif
                            <span class="badge {{ $mat->grade_badge_class }} rounded-pill px-3 py-1">
                                Kelas {{ $mat->grade }}
                            </span>
                            <span class="badge-soft-primary px-2 py-1 rounded-pill small">
                                {{ $mat->subject }}
                            </span>
                        </div>
                        <small class="text-muted">
                            <i class="fas fa-download me-1 text-primary"></i> {{ $mat->download_count }}x
                        </small>
                    </div>

                    <h5 class="fw-bold mb-2">
                        <a href="{{ route('akademik.show', $mat->slug) }}" class="text-dark text-decoration-none hover-primary">
                            {{ Str::limit($mat->title, 60) }}
                        </a>
                    </h5>

                    <p class="text-muted small flex-grow-1 mb-4">
                        {{ $mat->getExcerpt(100) }}
                    </p>

                    <div class="pt-3 border-top d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-user-circle text-primary me-2 fs-5"></i>
                            <small class="text-dark fw-semibold text-truncate" style="max-width: 140px;">
                                {{ $mat->user->name ?? 'Dewan Guru' }}
                            </small>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('akademik.show', $mat->slug) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                Baca
                            </a>
                            @if($mat->file_path)
                            <a href="{{ route('akademik.download', $mat->id) }}" class="btn btn-sm btn-primary rounded-pill px-3" title="Unduh PDF">
                                <i class="fas fa-file-pdf"></i>
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif
<!-- Modul Akademik Terbaru End -->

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
<!-- Banner CTA SPMB End -->

<!-- Demografi & Google Maps Start -->
<section class="py-5" style="background-color: #ffffff;">
    <div class="container-xl py-3">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6">
                <div class="card-modern overflow-hidden p-0 border-0 shadow-sm" style="min-height: 380px;">
                    <iframe src="{{ $profile->maps_embed ?? 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3961.459875434383!2d108.60447497475619!3d-6.835335693162699!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6f1b2df965f223%3A0xf590dbc715e8a3a7!2sSMP%20Negeri%202%20Lemahabang!5e0!3m2!1sid!2sid!4v1739331614667!5m2!1sid!2sid' }}" width="100%" height="380" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="ps-lg-4">
                    <span class="badge-soft-primary mb-2">Lokasi Strategis</span>
                    <h3 class="fw-bold text-dark mb-3">Demografi & Lingkungan Kampus</h3>
                    <p class="text-muted mb-4" style="line-height: 1.8;">
                        SMP Negeri 2 Lemahabang terletak di wilayah Sindanglaut, Kecamatan Lemahabang, Kabupaten Cirebon. Terletak pada ketinggian ±250 mdpl di dataran tinggi yang sejuk, jauh dari kebisingan jalan raya utama, menciptakan suasana belajar yang kondusif, tenang, dan sehat bagi putra-putri Anda.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="https://maps.app.goo.gl/nvdnCpaQgGR5m5wt7" target="_blank" class="btn btn-primary rounded-pill px-4 py-2">
                            Buka di Google Maps <i class="fas fa-external-link-alt ms-2"></i>
                        </a>
                        <a href="{{ route('kontak') }}" class="btn btn-outline-primary rounded-pill px-4 py-2">
                            Hubungi Sekretariat
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Demografi & Google Maps End -->
@endsection
