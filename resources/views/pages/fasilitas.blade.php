@extends('layouts.app')

@section('title', 'Fasilitas & Sarana Prasarana - SMPN 2 Lemahabang')

@section('content')
@include('partials.breadcrumb', ['title' => 'Fasilitas Sekolah', 'subtitle' => 'Sarana & Prasarana'])

<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 700px;">
            <div class="d-inline-block rounded-pill bg-primary text-white py-1 px-3 mb-2 fw-bold">Sarana & Prasarana</div>
            <h2 class="display-6 fw-bold">Fasilitas Penunjang Belajar</h2>
            <p class="text-muted">Mendukung terwujudnya kegiatan belajar mengajar yang kondusif, berintegritas, dan menyenangkan.</p>
        </div>

        <div class="row g-5">
            @foreach($facilities as $index => $fac)
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                    <img src="{{ $fac->photo_url }}" class="card-img-top" alt="{{ $fac->name }}" style="height: 280px; object-fit: cover;" onerror="this.onerror=null; this.src='{{ asset('assets/img/service-1.jpg') }}';">
                    <div class="card-body p-4 p-md-5">
                        <div class="d-flex align-items-center mb-3">
                            <span class="badge bg-primary fs-5 rounded-circle me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                {{ $index + 1 }}
                            </span>
                            <h4 class="fw-bold mb-0 text-dark">{{ $fac->name }}</h4>
                        </div>
                        <div class="bg-light border-start border-4 border-primary rounded p-3 mb-0">
                            <p class="text-dark text-justify mb-0" style="line-height: 1.8;">
                                {{ $fac->description }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
