@extends('layouts.app')

@section('title', 'Visi & Misi - SMPN 2 Lemahabang')

@section('content')
@include('partials.breadcrumb', ['title' => 'Visi & Misi Sekolah', 'subtitle' => 'Visi & Misi'])

<div class="container-xxl py-5">
    <div class="container">
        <!-- Visi Box -->
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5 text-center p-4 p-md-5 bg-light border-top border-5 border-primary">
            <div class="d-inline-block rounded-pill bg-primary text-white py-1 px-4 mb-3 fw-bold fs-5 mx-auto">
                VISI SEKOLAH
            </div>
            <h2 class="display-6 fw-bold text-dark mb-3 px-md-5">
                "Terwujudnya Siswa/i SMP Negeri 2 Lemahabang Yang Gotong Royong, Inovatif, Aktif, Taqwa (GIAT), dan Berwawasan Lingkungan"
            </h2>
            <p class="text-muted mb-0">Komitmen bersama seluruh civitas akademika SMPN 2 Lemahabang dalam membentuk generasi unggul dan berkarakter.</p>
        </div>

        <!-- Misi Section -->
        <div class="text-center mx-auto mb-5" style="max-width: 700px;">
            <div class="d-inline-block rounded-pill bg-secondary text-white py-1 px-3 mb-2 fw-bold">MISI SEKOLAH</div>
            <h2 class="display-6 fw-bold">Langkah Strategis Pencapaian</h2>
            <p class="text-muted">Butir-butir misi yang diimplementasikan dalam seluruh program sekolah:</p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 border-top border-4 border-primary">
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-primary fs-5 rounded-circle me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">1</span>
                        <h6 class="fw-bold mb-0">Ketakwaan & Budi Pekerti</h6>
                    </div>
                    <p class="text-muted text-justify mb-0">Meningkatkan keimanan dan ketaqwaan kepada Tuhan YME melalui penanaman budi pekerti luhur dan program kegiatan keagamaan rutin.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.2s">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 border-top border-4 border-primary">
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-primary fs-5 rounded-circle me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">2</span>
                        <h6 class="fw-bold mb-0">Pembelajaran Bermutu (PAIKEM)</h6>
                    </div>
                    <p class="text-muted text-justify mb-0">Melaksanakan Pembelajaran yang Aktif, Inovatif, Kreatif, Efektif, dan Menyenangkan berbasis teknologi modern.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.3s">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 border-top border-4 border-primary">
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-primary fs-5 rounded-circle me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">3</span>
                        <h6 class="fw-bold mb-0">Budaya Kompetitif</h6>
                    </div>
                    <p class="text-muted text-justify mb-0">Mengembangkan budaya kompetitif yang sehat bagi siswa dalam upaya meningkatkan prestasi di segala bidang akademik dan non-akademik.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.4s">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 border-top border-4 border-primary">
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-primary fs-5 rounded-circle me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">4</span>
                        <h6 class="fw-bold mb-0">Bakat & Minat Optimal</h6>
                    </div>
                    <p class="text-muted text-justify mb-0">Mengembangkan bakat, minat, dan potensi kreatifitas siswa agar tumbuh dan berkembang secara maksimal melalui kegiatan ekstrakurikuler.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.5s">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 border-top border-4 border-primary">
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-primary fs-5 rounded-circle me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">5</span>
                        <h6 class="fw-bold mb-0">Wawasan Lingkungan Hidup</h6>
                    </div>
                    <p class="text-muted text-justify mb-0">Menumbuhkan kesadaran dan kepedulian warga sekolah terhadap kelestarian lingkungan hidup dan konservasi alam (Sekolah Adiwiyata).</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.6s">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 border-top border-4 border-primary">
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-primary fs-5 rounded-circle me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">6</span>
                        <h6 class="fw-bold mb-0">Lingkungan Bersih & Ramah Anak</h6>
                    </div>
                    <p class="text-muted text-justify mb-0">Mewujudkan lingkungan sekolah yang bersih, asri, nyaman, aman dari perundungan (anti-bullying), dan ramah anak.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
