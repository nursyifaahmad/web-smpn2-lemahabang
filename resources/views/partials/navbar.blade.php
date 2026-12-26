<header class="site-navbar-wrapper">
    <div class="container-xl">
        <nav class="navbar navbar-expand-lg site-navbar p-0">
            <!-- Brand -->
            <a href="{{ route('home') }}" class="navbar-brand d-flex align-items-center py-2">
                <img src="{{ asset('assets/img/logo-xpendala.png') }}" alt="Logo Xpendala" class="me-2" style="height: 44px; width: auto; object-fit: contain;">
                <div>
                    <h2 class="text-primary m-0 fw-bold fs-5 text-nowrap" style="letter-spacing: -0.02em;">SMPN 2 LEMAHABANG</h2>
                    <div class="d-flex align-items-center text-muted" style="font-size: 11px; font-weight: 500;">
                        <span class="badge bg-success rounded-circle me-1" style="width: 6px; height: 6px; padding: 0;"></span>
                        <span>Xpendala &bull; Kabupaten Cirebon</span>
                    </div>
                </div>
            </a>

            <!-- Mobile Hamburger Toggle -->
            <button class="navbar-toggler border-0 p-2 text-primary" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
                <i class="fa fa-bars fs-4"></i>
            </button>

            <!-- Navbar Links -->
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-auto align-items-lg-center gap-1 py-2 py-lg-0">
                    <a href="{{ route('home') }}" class="nav-item nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                        Beranda
                    </a>
                    
                    <!-- Dropdown Profil -->
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle {{ request()->is('profil*') ? 'active' : '' }}" data-bs-toggle="dropdown">
                            Profil
                        </a>
                        <div class="dropdown-menu m-0">
                            <a href="{{ route('profil.kepala-sekolah') }}" class="dropdown-item {{ request()->routeIs('profil.kepala-sekolah') ? 'active' : '' }}">
                                <i class="fas fa-user-tie fa-fw me-2 text-primary small"></i>Kepala Sekolah
                            </a>
                            <a href="{{ route('profil.visi-misi') }}" class="dropdown-item {{ request()->routeIs('profil.visi-misi') ? 'active' : '' }}">
                                <i class="fas fa-bullseye fa-fw me-2 text-primary small"></i>Visi & Misi
                            </a>
                            <a href="{{ route('profil.guru') }}" class="dropdown-item {{ request()->routeIs('profil.guru') ? 'active' : '' }}">
                                <i class="fas fa-chalkboard-teacher fa-fw me-2 text-primary small"></i>Dewan Guru
                            </a>
                            <a href="{{ route('profil.staf-tu') }}" class="dropdown-item {{ request()->routeIs('profil.staf-tu') ? 'active' : '' }}">
                                <i class="fas fa-users-cog fa-fw me-2 text-primary small"></i>Staf Tata Usaha
                            </a>
                        </div>
                    </div>

                    <!-- Berita & Pengumuman -->
                    <a href="{{ route('berita.index') }}" class="nav-item nav-link {{ request()->is('berita*') ? 'active' : '' }}">
                        Berita
                    </a>

                    <!-- Fasilitas -->
                    <a href="{{ route('fasilitas') }}" class="nav-item nav-link {{ request()->routeIs('fasilitas') ? 'active' : '' }}">
                        Fasilitas
                    </a>

                    <!-- Kesiswaan -->
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle {{ request()->routeIs('prestasi', 'ekstrakurikuler', 'galeri') || request()->is('prestasi*', 'ekstrakurikuler*', 'galeri*') ? 'active' : '' }}" data-bs-toggle="dropdown">
                            Kesiswaan
                        </a>
                        <div class="dropdown-menu m-0">
                            <a href="{{ route('prestasi') }}" class="dropdown-item {{ request()->routeIs('prestasi') ? 'active' : '' }}">
                                <i class="fas fa-trophy fa-fw me-2 text-warning small"></i>Prestasi Siswa
                            </a>
                            <a href="{{ route('ekstrakurikuler') }}" class="dropdown-item {{ request()->routeIs('ekstrakurikuler') ? 'active' : '' }}">
                                <i class="fas fa-running fa-fw me-2 text-primary small"></i>Ekstrakurikuler
                            </a>
                            <a href="{{ route('galeri') }}" class="dropdown-item {{ request()->routeIs('galeri') ? 'active' : '' }}">
                                <i class="fas fa-images fa-fw me-2 text-primary small"></i>Galeri Kegiatan
                            </a>
                        </div>
                    </div>

                    

                    <a href="{{ route('kontak') }}" class="nav-item nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}">
                        Kontak
                    </a>

                    <!-- Direct Action CTA Buttons -->
                    <div class="ms-lg-2 mt-3 mt-lg-0 d-flex flex-wrap align-items-center gap-2">
                        <!-- Dropdown Portal (Guru & Admin Web Utama) -->
                        <div class="dropdown">
                            <button type="button"
                                    id="portalDropdownBtn"
                                    class="btn btn-sm btn-teacher-admin dropdown-toggle rounded-pill px-3 py-2 d-inline-flex align-items-center justify-content-center shadow-sm text-nowrap"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                <i class="fas fa-th-large me-1"></i>
                                <span>Portal</span>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end mt-2" aria-labelledby="portalDropdownBtn" style="min-width: 215px;">
                                <button type="button"
                                        class="dropdown-item"
                                        data-bs-toggle="modal"
                                        data-bs-target="#portalGuruModal">
                                    <i class="fas fa-chalkboard-teacher fa-fw me-2 text-success small"></i>Guru
                                </button>
                                <a href="{{ (auth()->check() && auth()->user()?->isAdmin()) ? url('/admin') : url('/admin/login') }}"
                                   class="dropdown-item">
                                    <i class="fas fa-user-shield fa-fw me-2 text-primary small"></i>Admin (Web Utama)
                                </a>
                            </div>
                        </div>

                        <!-- PINTAR (Pusat Informasi Tugas dan Materi Ajar) -->
                        <a href="{{ route('akademik.index') }}"
                           title="PINTAR — Pusat Informasi Tugas dan Materi Ajar"
                           class="btn btn-sm btn-primary rounded-pill px-3 py-2 d-inline-flex align-items-center justify-content-center shadow-sm text-nowrap">
                            <i class="fas fa-book-reader me-1"></i>
                            <span>PINTAR</span>
                        </a>

                        <!-- CBT (Ujian Berbasis Komputer) -->
                        <a href="{{ route('cbt.login') }}"
                           title="CBT — Ujian Berbasis Komputer Siswa"
                           class="btn btn-sm btn-cbt rounded-pill px-3 py-2 d-inline-flex align-items-center justify-content-center shadow-sm text-nowrap">
                            <i class="fas fa-laptop-code me-1"></i>
                            <span>CBT</span>
                        </a>
                    </div>
                </div>
            </div>
        </nav>
    </div>
</header>

