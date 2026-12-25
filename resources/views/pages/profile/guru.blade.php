@extends('layouts.app')

@section('title', 'Dewan Guru (Tenaga Pendidik) - SMPN 2 Lemahabang')

@section('content')
@include('partials.breadcrumb', ['title' => 'Dewan Guru (Tenaga Pendidik)', 'subtitle' => 'Tenaga Pendidik'])

<div class="container-xxl py-5">
    <div class="container">
        <!-- Search & Filter Bar -->
        <div class="row justify-content-between align-items-center mb-5 g-3">
            <div class="col-md-6">
                <h3 class="fw-bold mb-1">Tenaga Pendidik</h3>
                <p class="text-muted mb-0">Total 33 Guru berpengalaman dan berdedikasi tinggi di SMPN 2 Lemahabang.</p>
            </div>
            <div class="col-md-5">
                <form action="{{ route('profil.guru') }}" method="GET" class="d-flex gap-2">
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control rounded-pill px-3" placeholder="Cari nama guru atau mata pelajaran...">
                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                        <i class="fas fa-search"></i>
                    </button>
                    @if(request('q'))
                        <a href="{{ route('profil.guru') }}" class="btn btn-outline-secondary rounded-pill px-3">Reset</a>
                    @endif
                </form>
            </div>
        </div>

        <!-- Teachers Grid -->
        <div class="row g-4 mb-5">
            @forelse($teachers as $guru)
            <div class="col-md-6 col-lg-4 col-xl-3 wow fadeInUp" data-wow-delay="0.1s">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden text-center p-3">
                    <div class="position-relative mx-auto mb-3">
                        <img src="{{ $guru->photo_url }}" class="rounded-circle shadow-sm" alt="{{ $guru->name }}" style="width: 130px; height: 130px; object-fit: cover; background: #eef2f6;" onerror="this.onerror=null; this.src='{{ asset('assets/img/avatar-2.png') }}';">
                    </div>
                    <h6 class="fw-bold text-dark mb-1">{{ $guru->name }}</h6>
                    <p class="badge bg-light text-primary border border-primary-subtle rounded-pill py-2 px-3 mb-2 small">
                        {{ $guru->role_title }}
                    </p>
                    @if($guru->nip_nuptk)
                        <small class="text-muted mb-2 d-block">NIP: {{ $guru->nip_nuptk }}</small>
                    @endif
                    <div class="mt-auto pt-2">
                        <div class="d-flex justify-content-center gap-2">
                            @if(!empty($guru->whatsapp))
                                <a class="btn btn-sm btn-outline-success rounded-circle" href="https://wa.me/{{ $guru->whatsapp }}" target="_blank"><i class="fab fa-whatsapp"></i></a>
                            @endif
                            @if(!empty($guru->instagram))
                                <a class="btn btn-sm btn-outline-danger rounded-circle" href="https://instagram.com/{{ ltrim($guru->instagram, '@') }}" target="_blank"><i class="fab fa-instagram"></i></a>
                            @endif
                            @if(!empty($guru->facebook))
                                <a class="btn btn-sm btn-outline-primary rounded-circle" href="{{ $guru->facebook }}" target="_blank"><i class="fab fa-facebook-f"></i></a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5 text-muted">
                <i class="fas fa-search fa-3x mb-3 text-secondary"></i>
                <h5>Tidak ada data guru yang cocok dengan pencarian "{{ request('q') }}".</h5>
                <a href="{{ route('profil.guru') }}" class="btn btn-primary rounded-pill mt-2">Lihat Semua Guru</a>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center">
            {{ $teachers->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
