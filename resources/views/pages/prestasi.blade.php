@extends('layouts.app')

@section('title', 'Prestasi Siswa & Sekolah - SMPN 2 Lemahabang')

@section('content')
@include('partials.breadcrumb', ['title' => 'Prestasi Sekolah & Siswa', 'subtitle' => 'Prestasi'])

<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 700px;">
            <div class="d-inline-block rounded-pill bg-primary text-white py-1 px-3 mb-2 fw-bold">Jejak Prestasi</div>
            <h2 class="display-6 fw-bold">Prestasi Membanggakan Xpendala</h2>
            <p class="text-muted">Apresiasi atas kerja keras, dedikasi, dan prestasi putra-putri SMP Negeri 2 Lemahabang di berbagai ajang kejuaraan.</p>
        </div>

        <div class="row g-4">
            @forelse($achievements as $ach)
            <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                    <img src="{{ $ach->photo ? (file_exists(public_path('storage/' . $ach->photo)) ? asset('storage/' . $ach->photo) : asset($ach->photo)) : asset('assets/img/team-1.jpg') }}" class="card-img-top" alt="{{ $ach->title }}" style="height: 220px; object-fit: cover;">
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-warning text-dark px-3 py-1 rounded-pill fw-bold">
                                Tingkat {{ $ach->level }}
                            </span>
                            <span class="text-muted small fw-bold">Tahun {{ $ach->year }}</span>
                        </div>
                        <h5 class="fw-bold mb-2 text-dark">{{ $ach->title }}</h5>
                        <p class="text-primary fw-semibold mb-2"><i class="fas fa-medal me-1"></i> {{ $ach->winner_name }}</p>
                        @if($ach->description)
                            <p class="text-muted small text-justify mb-0 flex-grow-1">{{ $ach->description }}</p>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5 text-muted">
                <i class="fas fa-trophy fa-3x mb-3 text-warning"></i>
                <h5>Belum ada data prestasi yang dicatat.</h5>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
