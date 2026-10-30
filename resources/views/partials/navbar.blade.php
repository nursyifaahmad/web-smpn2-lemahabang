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
                        <span>Xpendala &bull; Kab. Cirebon</span>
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

                    <!-- Sarana -->
                    <a href="{{ route('fasilitas') }}" class="nav-item nav-link {{ request()->routeIs('fasilitas') ? 'active' : '' }}">
                        Sarana Sekolah
                    </a>

                    <!-- Sarana & Kesiswaan -->
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle {{ request()->is('fasilitas', 'ekstrakurikuler', 'prestasi', 'galeri') ? 'active' : '' }}" data-bs-toggle="dropdown">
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

                    <!-- SPMB / PPDB CTA -->
                    <a href="{{ route('spmb') }}" class="nav-item nav-link {{ request()->routeIs('spmb') ? 'active' : '' }}">
                        SPMB
                    </a>

                    <a href="{{ route('kontak') }}" class="nav-item nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}">
                        Kontak
                    </a>

                    <!-- Direct Action CTA Button on Desktop -->
                    <div class="ms-lg-3 mt-3 mt-lg-0 d-flex gap-2">
                        <a href="{{ route('cbt.login') }}" class="btn btn-sm btn-danger rounded-pill px-3 py-2 d-inline-flex align-items-center shadow-sm">
                            <i class="fas fa-laptop-code me-1"></i>
                            <span>Ujian CBT</span>
                        </a>
                        <a href="{{ route('akademik.index') }}" class="btn btn-sm btn-primary rounded-pill px-3 py-2 d-inline-flex align-items-center shadow-sm">
                            <i class="fas fa-book-reader me-1"></i>
                            <span>Portal Akademik</span>
                        </a>
                    </div>
                </div>
            </div>
        </nav>
    </div>
</header>

