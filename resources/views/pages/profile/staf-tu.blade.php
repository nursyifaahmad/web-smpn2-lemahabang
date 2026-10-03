@extends('layouts.app')

@section('title', 'Staf Tata Usaha - SMPN 2 Lemahabang')

@section('content')
@include('partials.breadcrumb', ['title' => 'Staf Tata Usaha & Kependidikan', 'subtitle' => 'Staf TU'])

<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 700px;">
            <div class="d-inline-block rounded-pill bg-primary text-white py-1 px-3 mb-2 fw-bold">Tenaga Kependidikan</div>
            <h2 class="display-6 fw-bold">Staf Tata Usaha (TU)</h2>
            <p class="text-muted">Mendukung kelancaran administrasi, layanan persuratan, keuangan, kebersihan, dan sarana prasarana sekolah.</p>
        </div>

        <div class="row g-4 justify-content-center">
            @foreach($staffs as $staff)
            <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden text-center p-4">
                    <img src="{{ asset($staff->photo ?? 'assets/img/avatar-2.png') }}" class="rounded-circle mx-auto mb-3 shadow-sm" alt="{{ $staff->name }}" style="width: 120px; height: 120px; object-fit: cover; background: #eef2f6;">
                    <h5 class="fw-bold text-dark mb-1">{{ $staff->name }}</h5>
                    <p class="badge bg-light text-primary border border-primary-subtle rounded-pill py-2 px-3 mb-2 fw-semibold">
                        {{ $staff->role_title }}
                    </p>
                    <small class="text-muted">Tenaga Kependidikan SMPN 2 Lemahabang</small>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
