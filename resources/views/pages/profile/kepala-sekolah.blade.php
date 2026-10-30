@extends('layouts.app')

@section('title', 'Kepemimpinan Dari Masa ke Masa - SMPN 2 Lemahabang')

@push('styles')
<style>
    /* Hero Spotlight Styling */
    .spotlight-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 1.5rem;
        box-shadow: 0 10px 30px -5px rgba(14, 116, 144, 0.08), 0 4px 6px -2px rgba(14, 116, 144, 0.04);
        position: relative;
        overflow: hidden;
    }
    .spotlight-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 6px;
        background: linear-gradient(90deg, #0e7490 0%, #06b6d4 100%);
    }
    .spotlight-avatar-wrapper {
        position: relative;
        display: inline-block;
    }
    .spotlight-badge-pulse {
        animation: pulse-ring 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }
    @keyframes pulse-ring {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.7; transform: scale(1.08); }
    }

    /* Timeline & History Cards */
    .timeline-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 1.25rem;
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        height: 100%;
        display: flex;
        flex-direction: column;
        position: relative;
        overflow: hidden;
    }
    .timeline-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 25px -5px rgba(15, 23, 42, 0.08), 0 8px 10px -6px rgba(15, 23, 42, 0.04);
        border-color: #0e7490;
    }
    .timeline-card.is-current-card {
        border: 2px solid #0e7490;
        background: linear-gradient(180deg, #f0fdfa 0%, #ffffff 25%);
    }
    .timeline-order-badge {
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        padding: 0.35rem 0.75rem;
        border-radius: 9999px;
    }
    .timeline-photo {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #ffffff;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        background-color: #f1f5f9;
    }
    .timeline-card.is-current-card .timeline-photo {
        border-color: #0e7490;
    }
    .quote-box {
        background: #f8fafc;
        border-left: 4px solid #0e7490;
        border-radius: 0.75rem;
        padding: 1.25rem;
        font-style: italic;
        color: #334155;
        line-height: 1.7;
    }
</style>
@endpush

@section('content')
@include('partials.breadcrumb', ['title' => 'Kepemimpinan Dari Masa ke Masa', 'subtitle' => 'Profil Kepala Sekolah'])

<div class="container-xxl py-5">
    <div class="container">
        
        <!-- Intro Header Section -->
        <div class="text-center mx-auto mb-5" style="max-width: 800px;">
            <span class="badge-soft-primary px-3 py-2 rounded-pill fw-semibold mb-2">
                <i class="fas fa-landmark me-1"></i> Rekam Jejak Kepemimpinan
            </span>
            <h1 class="display-6 fw-bold text-dark mt-2 mb-3">Kepala Sekolah SMPN 2 Lemahabang</h1>
            <p class="text-muted fs-6">
                Sejak awal berdirinya hingga saat ini, SMPN 2 Lemahabang telah dipimpin oleh tokoh-tokoh pendidikan visioner yang meletakkan fondasi kemajuan, membina karakter peserta didik melalui budaya <strong>GIAT (Gotong Royong, Inovatif, Aktif, Taqwa)</strong>, dan menorehkan prestasi gemilang dari generasi ke generasi.
            </p>
        </div>

        @if($currentHeadmaster)
        <!-- SECTION 1: HERO SPOTLIGHT (Kepala Sekolah Aktif Saat Ini) -->
        <div class="spotlight-card p-4 p-md-5 mb-5 wow fadeInUp" data-wow-delay="0.1s">
            <div class="row g-5 align-items-center">
                <!-- Foto & Status -->
                <div class="col-lg-5 text-center">
                    <div class="spotlight-avatar-wrapper mb-3">
                        <img src="{{ $currentHeadmaster->photo_url }}" 
                             class="img-fluid rounded-4 shadow" 
                             alt="{{ $currentHeadmaster->name }}" 
                             style="max-height: 400px; width: 100%; object-fit: cover;">
                    </div>
                    <div>
                        <span class="badge bg-success rounded-pill px-3 py-2 shadow-sm d-inline-flex align-items-center gap-2 spotlight-badge-pulse">
                            <i class="fas fa-circle text-white" style="font-size: 8px;"></i>
                            <span>Sedang Menjabat Saat Ini</span>
                        </span>
                    </div>
                </div>

                <!-- Bio & Visi -->
                <div class="col-lg-7">
                    <div class="d-inline-flex align-items-center gap-2 px-3 py-1 bg-light text-primary rounded-pill fw-bold small mb-2">
                        <i class="fas fa-user-tie"></i> Pejabat Aktif (Ke-{{ $currentHeadmaster->order_number }})
                    </div>
                    <h2 class="fw-bold text-dark mb-1">{{ $currentHeadmaster->name }}</h2>
                    <p class="text-primary fw-semibold fs-5 mb-4">
                        Kepala SMP Negeri 2 Lemahabang (Periode {{ $currentHeadmaster->period_label }})
                    </p>

                    <!-- Quote / Visi Sambutan -->
                    @if($currentHeadmaster->bio)
                    <div class="quote-box mb-4">
                        <i class="fas fa-quote-left text-primary opacity-50 me-2"></i>
                        {{ $currentHeadmaster->bio }}
                    </div>
                    @endif

                    <!-- Detail Data Singkat -->
                    <div class="bg-light rounded-4 p-4 border">
                        <div class="row g-3">
                            @if($currentHeadmaster->nip)
                            <div class="col-sm-6">
                                <div class="text-muted small"><i class="fas fa-id-card me-1 text-primary"></i> NIP / NUPTK</div>
                                <div class="fw-bold text-dark">{{ $currentHeadmaster->nip }}</div>
                            </div>
                            @endif
                            <div class="col-sm-6">
                                <div class="text-muted small"><i class="fas fa-calendar-alt me-1 text-primary"></i> Masa Jabatan</div>
                                <div class="fw-bold text-dark">{{ $currentHeadmaster->period_label }}</div>
                            </div>
                            @if($currentHeadmaster->achievements)
                            <div class="col-12 border-top pt-2 mt-2">
                                <div class="text-muted small"><i class="fas fa-star me-1 text-warning"></i> Fokus Program & Capaian</div>
                                <div class="fw-semibold text-dark">{{ $currentHeadmaster->achievements }}</div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- SECTION 2: LINIMASA KEPALA SEKOLAH DARI MASA KE MASA -->
        <div class="mt-5 pt-3">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4">
                <div>
                    <span class="badge-soft-primary px-3 py-1 rounded-pill small fw-bold">
                        <i class="fas fa-history me-1"></i> Linimasa Kepemimpinan
                    </span>
                    <h2 class="fw-bold text-dark mt-2 mb-0">Riwayat Kepala Sekolah Dari Masa ke Masa</h2>
                </div>
                <div class="text-muted small mt-2 mt-md-0">
                    Total: <strong>{{ count($headmasters) }} Tokoh Pemimpin</strong>
                </div>
            </div>

            <div class="row g-4">
                @forelse($headmasters as $item)
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="{{ 0.05 * $loop->iteration }}s">
                    <div class="timeline-card p-4 {{ $item->is_current ? 'is-current-card' : '' }}">
                        <!-- Header Urutan & Status -->
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="timeline-order-badge {{ $item->is_current ? 'bg-primary text-white' : 'bg-light text-secondary border' }}">
                                {{ $item->order_label }}
                            </span>
                            @if($item->is_current)
                                <span class="badge bg-success rounded-pill px-2.5 py-1 small">
                                    <i class="fas fa-check-circle me-1"></i> Aktif
                                </span>
                            @else
                                <span class="badge bg-secondary rounded-pill px-2.5 py-1 small" style="opacity: 0.85;">
                                    Purna Tugas
                                </span>
                            @endif
                        </div>

                        <!-- Foto & Nama -->
                        <div class="text-center my-2">
                            <div class="d-inline-block position-relative mb-3">
                                <img src="{{ $item->photo_url }}" 
                                     alt="{{ $item->name }}" 
                                     class="timeline-photo">
                            </div>
                            <h5 class="fw-bold text-dark mb-1">{{ $item->name }}</h5>
                            <div class="d-inline-flex align-items-center gap-1 text-primary fw-semibold small bg-light px-3 py-1 rounded-pill">
                                <i class="far fa-calendar-alt"></i> Periode {{ $item->period_label }}
                            </div>
                        </div>

                        <!-- Bio / Dedikasi Singkat -->
                        <div class="border-top pt-3 mt-3 flex-grow-1">
                            @if($item->achievements)
                                <div class="mb-2">
                                    <small class="text-muted d-block" style="font-size: 11px; text-transform: uppercase; font-weight: 600; letter-spacing: 0.03em;">
                                        <i class="fas fa-medal text-warning me-1"></i> Jejak Langkah / Legacy:
                                    </small>
                                    <p class="small text-dark fw-medium mb-0">
                                        {{ $item->achievements }}
                                    </p>
                                </div>
                            @endif

                            @if($item->bio && !$item->is_current)
                                <p class="text-muted small mb-0 mt-2" style="font-size: 12px; line-height: 1.6;">
                                    {{ Str::limit($item->bio, 110) }}
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5">
                    <p class="text-muted">Belum ada data kepala sekolah yang ditambahkan.</p>
                </div>
                @endforelse
            </div>
        </div>

    </div>
</div>
@endsection
