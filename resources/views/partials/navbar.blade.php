<div class="container-fluid position-relative p-0">
    <nav class="navbar navbar-expand-lg navbar-light px-4 px-lg-5 py-3 py-lg-0">
        <a href="{{ route('home') }}" class="navbar-brand p-0 d-flex align-items-center">
            <img src="{{ asset('assets/img/logo-xpendala.png') }}" alt="Logo Xpendala" class="me-2" style="height: 42px;">
            <div>
                <h2 class="text-primary m-0 fw-bold fs-5 fs-sm-4 text-nowrap">SMPN 2 LEMAHABANG</h2>
                <small class="text-muted d-none d-sm-block" style="font-size: 10px; letter-spacing: 1px;">KABUPATEN CIREBON</small>
            </div>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="fa fa-bars"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto py-0 align-items-center">
                <a href="{{ route('home') }}" class="nav-item nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
                
                <!-- Dropdown Profil -->
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle {{ request()->is('profil*') ? 'active' : '' }}" data-bs-toggle="dropdown">Profil</a>
                    <div class="dropdown-menu m-0 rounded-3 shadow-sm border-0">
                        <a href="{{ route('profil.kepala-sekolah') }}" class="dropdown-item py-2">Kepala Sekolah</a>
                        <a href="{{ route('profil.visi-misi') }}" class="dropdown-item py-2">Visi & Misi</a>
                        <a href="{{ route('profil.guru') }}" class="dropdown-item py-2">Tenaga Pendidik (Guru)</a>
                        <a href="{{ route('profil.staf-tu') }}" class="dropdown-item py-2">Staf Tata Usaha</a>
                    </div>
                </div>

                <!-- Portal Akademik -->
                <a href="{{ route('akademik.index') }}" class="nav-item nav-link {{ request()->is('akademik*') ? 'active' : '' }}">
                    <i class="fas fa-book-reader me-1 text-primary"></i> Portal Akademik
                </a>

                <!-- SPMB / PPDB -->
                <a href="{{ route('spmb') }}" class="nav-item nav-link {{ request()->routeIs('spmb') ? 'active' : '' }}">
                    <span class="badge bg-danger rounded-pill me-1" style="font-size: 10px;">Info</span> SPMB
                </a>

                <!-- Berita & Pengumuman -->
                <a href="{{ route('berita.index') }}" class="nav-item nav-link {{ request()->is('berita*') ? 'active' : '' }}">Berita</a>

                <!-- Sarana & Kesiswaan -->
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle {{ request()->is('fasilitas', 'ekstrakurikuler', 'prestasi', 'galeri') ? 'active' : '' }}" data-bs-toggle="dropdown">Kesiswaan & Sarana</a>
                    <div class="dropdown-menu m-0 rounded-3 shadow-sm border-0">
                        <a href="{{ route('fasilitas') }}" class="dropdown-item py-2">Fasilitas Sekolah</a>
                        <a href="{{ route('ekstrakurikuler') }}" class="dropdown-item py-2">Ekstrakurikuler</a>
                        <a href="{{ route('prestasi') }}" class="dropdown-item py-2">Prestasi Sekolah & Siswa</a>
                        <a href="{{ route('galeri') }}" class="dropdown-item py-2">Galeri Foto & Video</a>
                    </div>
                </div>

                <a href="{{ route('kontak') }}" class="nav-item nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}">Kontak</a>
            </div>
        </div>
    </nav>
</div>
