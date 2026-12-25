@extends('layouts.app')

@section('title', 'Ekstrakurikuler - SMPN 2 Lemahabang')

@section('content')
@include('partials.breadcrumb', ['title' => 'Ekstrakurikuler Siswa', 'subtitle' => 'Kesiswaan'])

<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 700px;">
            <div class="d-inline-block rounded-pill bg-primary text-white py-1 px-3 mb-2 fw-bold">Pengembangan Karakter</div>
            <h2 class="display-6 fw-bold">Ekstrakurikuler SMPN 2 Lemahabang</h2>
            <p class="text-muted">Mengembangkan bakat, minat, kedisiplinan, dan jiwa kepemimpinan siswa melalui wadah organisasi dan keolahragaan.</p>
        </div>

        <div class="row g-5">
            @foreach($ekskul as $item)
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                    <div class="row g-0 align-items-center">
                        <div class="col-sm-4 text-center p-4 bg-light">
                            <img src="{{ $item->logo_url }}" class="img-fluid" alt="{{ $item->name }}" style="max-height: 120px; object-fit: contain;" onerror="this.onerror=null; this.src='{{ asset('assets/img/logopramuka.png') }}';">
                        </div>
                        <div class="col-sm-8">
                            <div class="card-body p-4">
                                <h4 class="fw-bold mb-2 text-dark">{{ $item->name }}</h4>
                                <p class="text-muted text-justify small mb-0" style="line-height: 1.8;">
                                    {{ $item->description }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
