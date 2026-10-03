@extends('layouts.app')

@section('title', 'Galeri Foto & Video - SMPN 2 Lemahabang')

@section('content')
@include('partials.breadcrumb', ['title' => 'Dokumentasi & Galeri Kegiatan', 'subtitle' => 'Galeri'])

<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 700px;">
            <div class="d-inline-block rounded-pill bg-primary text-white py-1 px-3 mb-2 fw-bold">Dokumentasi</div>
            <h2 class="display-6 fw-bold">Galeri Kegiatan Sekolah</h2>
            <p class="text-muted">Potret ragam dinamika kegiatan belajar mengajar, upacara, dan aktivitas siswa di SMPN 2 Lemahabang.</p>
        </div>

        <div class="row g-4 mb-5">
            @forelse($galleries as $gal)
            <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                    @if($gal->type === 'foto')
                        @php
                            $imgSrc = file_exists(public_path('storage/' . $gal->media_file_or_url)) 
                                ? asset('storage/' . $gal->media_file_or_url) 
                                : asset($gal->media_file_or_url);
                        @endphp
                        <a href="{{ $imgSrc }}" data-lightbox="gallery" data-title="{{ $gal->title }}">
                            <img src="{{ $imgSrc }}" class="card-img-top" alt="{{ $gal->title }}" style="height: 240px; object-fit: cover;">
                        </a>
                    @else
                        <div class="ratio ratio-16x9">
                            <iframe src="{{ $gal->media_file_or_url }}" allowfullscreen></iframe>
                        </div>
                    @endif
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="badge {{ $gal->type === 'video' ? 'bg-danger' : 'bg-primary' }} text-uppercase" style="font-size: 10px;">
                                {{ $gal->type }}
                            </span>
                            @if($gal->event_date)
                                <small class="text-muted"><i class="far fa-calendar-alt me-1"></i> {{ $gal->event_date->format('d M Y') }}</small>
                            @endif
                        </div>
                        <h6 class="fw-bold mb-1 text-dark">{{ $gal->title }}</h6>
                        @if($gal->description)
                            <small class="text-muted">{{ $gal->description }}</small>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5 text-muted">
                <i class="far fa-images fa-3x mb-3 text-secondary"></i>
                <h5>Belum ada dokumentasi di galeri.</h5>
            </div>
            @endforelse
        </div>

        <div class="d-flex justify-content-center">
            {{ $galleries->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
