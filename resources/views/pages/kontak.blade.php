@extends('layouts.app')

@section('title', 'Kontak Kami - SMPN 2 Lemahabang')

@section('content')
@include('partials.breadcrumb', ['title' => 'Kontak & Lokasi Sekolah', 'subtitle' => 'Kontak'])

<div class="container-xxl py-5">
    <div class="container">
        <div class="row g-5">
            <!-- Contact Info -->
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="d-inline-block rounded-pill bg-primary text-white py-1 px-3 mb-2 fw-bold">Hubungi Kami</div>
                <h2 class="display-6 fw-bold mb-4">Informasi & Pelayanan Sekolah</h2>
                <p class="text-muted text-justify mb-4">
                    Kami senantiasa terbuka untuk menjalin komunikasi yang baik dengan orang tua/wali siswa, masyarakat, serta instansi pendidikan terkait.
                </p>

                <div class="row g-4">
                    <div class="col-sm-6">
                        <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-light">
                            <div class="text-primary mb-3">
                                <i class="fas fa-map-marker-alt fa-2x"></i>
                            </div>
                            <h5 class="fw-bold text-dark mb-2">Alamat Kampus</h5>
                            <p class="text-muted small mb-0">{{ $profile->address ?? 'Jalan KH. Hasyim Asyari Sindanglaut, Cipeujeuh Kulon, Kec. Lemahabang, Kab Cirebon, Jawa Barat 45183' }}</p>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-light">
                            <div class="text-primary mb-3">
                                <i class="fas fa-phone-alt fa-2x"></i>
                            </div>
                            <h5 class="fw-bold text-dark mb-2">Telepon</h5>
                            <p class="text-muted small mb-0">{{ $profile->phone ?? '(0231) 8639355' }}</p>
                            <small class="text-muted">Senin - Sabtu (07.00 - 14.30 WIB)</small>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-light">
                            <div class="text-primary mb-3">
                                <i class="fas fa-envelope fa-2x"></i>
                            </div>
                            <h5 class="fw-bold text-dark mb-2">Email Resmi</h5>
                            <p class="text-muted small mb-0">{{ $profile->email ?: 'info@smpn2lemahabang.sch.id' }}</p>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-light">
                            <div class="text-primary mb-3">
                                <i class="fas fa-globe fa-2x"></i>
                            </div>
                            <h5 class="fw-bold text-dark mb-2">Website</h5>
                            <p class="text-muted small mb-0">smpn2lemahabang.sch.id</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Map Embed -->
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100" style="min-height: 420px;">
                    <iframe src="{{ $profile->maps_embed ?? 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3961.459875434383!2d108.60447497475619!3d-6.835335693162699!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6f1b2df965f223%3A0xf590dbc715e8a3a7!2sSMP%20Negeri%202%20Lemahabang!5e0!3m2!1sid!2sid!4v1739331614667!5m2!1sid!2sid' }}" width="100%" height="100%" style="border:0; min-height: 420px;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
