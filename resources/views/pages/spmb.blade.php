@extends('layouts.app')

@section('title', 'Informasi SPMB/PPDB - SMPN 2 Lemahabang')

@section('content')
@include('partials.breadcrumb', [
    'title' => 'Penerimaan Murid Baru (SPMB/PPDB)',
    'titleHtml' => 'Penerimaan Murid Baru <span class="text-nowrap">(SPMB/PPDB)</span>',
    'subtitle' => 'SPMB',
])

<div class="container-xxl py-5">
    <div class="container">
        @if($spmb && $spmb->is_active)
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5 bg-primary text-white p-4 p-md-5">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold mb-2">Tahun Ajaran {{ $spmb->academic_year }}</span>
                        <h2 class="display-6 fw-bold text-white mb-3">{{ $spmb->title }}</h2>
                        <p class="text-white-50 mb-4 fs-6">
                            Selamat datang calon peserta didik baru di SMP Negeri 2 Lemahabang. Silakan pelajari persyaratan, jadwal, dan alur pendaftaran di bawah ini.
                        </p>
                        @if($spmb->external_registration_url)
                            <a href="{{ $spmb->external_registration_url }}" target="_blank" class="btn btn-warning rounded-pill px-4 py-3 fw-bold text-dark me-2 mb-2">
                                <i class="fas fa-external-link-alt me-2"></i> Portal Pendaftaran Online
                            </a>
                        @endif
                        @if($spmb->brochure_file)
                            <a href="{{ asset('storage/' . $spmb->brochure_file) }}" target="_blank" class="btn btn-outline-light rounded-pill px-4 py-3 fw-bold mb-2">
                                <i class="fas fa-file-pdf me-2"></i> Unduh Brosur SPMB
                            </a>
                        @endif
                    </div>
                    <div class="col-lg-4 text-center">
                        <img src="{{ asset('assets/img/logo-xpendala.png') }}" class="img-fluid" alt="SPMB" style="max-height: 200px; filter: drop-shadow(0 10px 15px rgba(0,0,0,0.2));">
                    </div>
                </div>
            </div>

            <!-- Content Tabs / Sections -->
            <div class="row g-4 mb-5">
                <!-- Syarat Pendaftaran -->
                <div class="col-lg-6">
                    <div class="card h-100 border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white border-start border-5 border-primary">
                        <h4 class="fw-bold mb-4 text-primary"><i class="fas fa-clipboard-check me-2"></i> Persyaratan Pendaftaran</h4>
                        <div class="text-muted" style="line-height: 1.8; white-space: pre-line;">
                            {!! $spmb->requirements !!}
                        </div>
                    </div>
                </div>

                <!-- Jadwal Pelaksanaan -->
                <div class="col-lg-6">
                    <div class="card h-100 border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white border-start border-5 border-success">
                        <h4 class="fw-bold mb-4 text-success"><i class="fas fa-calendar-alt me-2"></i> Jadwal & Tahapan Pelaksanaan</h4>
                        <div class="text-muted" style="line-height: 1.8; white-space: pre-line;">
                            {!! $spmb->schedule_timeline !!}
                        </div>
                    </div>
                </div>

                <!-- Alur Pendaftaran -->
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white border-start border-5 border-warning">
                        <h4 class="fw-bold mb-4 text-dark"><i class="fas fa-route me-2 text-warning"></i> Alur & Tata Cara Pendaftaran</h4>
                        <div class="text-muted" style="line-height: 1.8; white-space: pre-line;">
                            {!! $spmb->registration_flow !!}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Helpdesk Box -->
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-light text-center">
                <h5 class="fw-bold mb-2">Butuh Bantuan atau Informasi Lebih Lanjut?</h5>
                <p class="text-muted mb-3">{{ $spmb->contact_person ?? 'Hubungi Sekretariat Panitia SPMB di Kampus SMPN 2 Lemahabang.' }}</p>
                <div>
                    <a href="{{ route('kontak') }}" class="btn btn-outline-primary rounded-pill px-4">
                        <i class="fas fa-map-marker-alt me-2"></i> Kunjungi Lokasi Kami
                    </a>
                </div>
            </div>
        @else
            <div class="text-center py-5">
                <div class="p-5 bg-light rounded-4 shadow-sm">
                    <i class="fas fa-info-circle fa-3x text-primary mb-3"></i>
                    <h3 class="fw-bold mb-2">Pendaftaran Belum Dibuka</h3>
                    <p class="text-muted mb-4">Informasi resmi mengenai Penerimaan Murid Baru (SPMB) akan segera diumumkan di halaman ini. Pantau terus website resmi SMPN 2 Lemahabang.</p>
                    <a href="{{ route('home') }}" class="btn btn-primary rounded-pill px-4">Kembali ke Beranda</a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
