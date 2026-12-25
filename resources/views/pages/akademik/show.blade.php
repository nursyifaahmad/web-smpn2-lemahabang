@extends('layouts.app')

@section('title', $material->title . ' - Portal Akademik SMPN 2 Lemahabang')

@push('styles')
<style>
    .academic-content {
        line-height: 1.85;
        word-break: break-word;
    }
    .academic-content img {
        max-width: 100% !important;
        height: auto !important;
        border-radius: 12px;
        margin: 1rem 0;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    .academic-content table {
        width: 100% !important;
        min-width: 500px;
        margin-bottom: 1.5rem;
        border-collapse: collapse !important;
        background-color: #ffffff;
    }
    .academic-content th, .academic-content td {
        border: 1px solid #e2e8f0 !important;
        padding: 0.85rem 1.15rem !important;
        vertical-align: middle;
        min-width: 80px !important;
        word-break: normal;
    }
    .academic-content th {
        background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%) !important;
        color: #0f172a !important;
        font-weight: 700 !important;
        font-size: 0.85rem !important;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        white-space: nowrap !important;
        border-bottom: 2px solid #cbd5e1 !important;
    }
    .academic-content tr:nth-child(even) td {
        background-color: #f8fafc;
    }
    .academic-content tr:hover td {
        background-color: #f0fdfa;
    }
    .academic-content pre, .academic-content code {
        background-color: #f1f3f5;
        padding: 0.2rem 0.4rem;
        border-radius: 4px;
        font-size: 0.9em;
    }
    .academic-content blockquote {
        border-left: 4px solid #0e7490;
        padding-left: 1rem;
        margin-left: 0;
        color: #495057;
        font-style: italic;
    }
</style>
@endpush

@section('content')
@include('partials.breadcrumb', ['title' => $material->title, 'subtitle' => 'Detail Materi'])

<div class="container-xxl py-5">
    <div class="container">
        <div class="row g-5">
            <!-- Main Content -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white mb-4">
                    <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
                        @if($material->is_new)
                            <span class="badge-new-lg">NEW</span>
                        @endif
                        <span class="badge-soft-primary px-3 py-2 rounded-pill fs-6 fw-semibold">
                            {{ $material->subject }}
                        </span>
                        <span class="badge {{ $material->grade_badge_class }} rounded-pill px-3 py-2 fs-6">
                            Tingkat: Kelas {{ $material->grade }}
                        </span>
                        <span class="text-muted small ms-md-auto">
                            <i class="far fa-clock me-1 text-primary"></i> {{ $material->formatted_published_at }}
                        </span>
                    </div>

                    <h2 class="fw-bold mb-4 text-dark">{{ $material->title }}</h2>

                    <!-- Author Box -->
                    <div class="d-flex align-items-center p-3 bg-light rounded-4 mb-4">
                        <img src="{{ asset($material->user->avatar ?? 'assets/img/avatar-2.png') }}" class="rounded-circle me-3" alt="Avatar" style="width: 55px; height: 55px; object-fit: cover;">
                        <div>
                            <h6 class="fw-bold mb-0 text-dark">{{ $material->user->name ?? 'Dewan Guru' }}</h6>
                            <small class="text-muted">Guru Pengampu Mata Pelajaran {{ $material->subject }}</small>
                        </div>
                    </div>

                    <!-- Description / Article Content (Word-like WYSIWYG rich text) -->
                    <div class="content-body mb-5" style="line-height: 1.8;">
                        <h5 class="fw-bold text-primary mb-3">
                            <i class="fas fa-book-reader me-2"></i> Rangkuman & Materi Pelajaran:
                        </h5>
                        <div class="academic-content text-dark fs-6">
                            {!! $material->description !!}
                        </div>
                    </div>

                    <!-- PDF Action Box (Lihat & Unduh) -->
                    <div class="p-4 rounded-4 bg-light border-start border-5 border-primary mb-4 shadow-sm">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                            <div>
                                <h5 class="fw-bold mb-1 text-dark">
                                    <i class="fas fa-file-pdf text-danger me-2"></i> Berkas Modul Pembelajaran (PDF)
                                </h5>
                                <p class="text-muted small mb-1">
                                    Siswa dapat membaca dokumen PDF secara langsung di layar atau mengunduhnya ke perangkat.
                                </p>
                                <div class="small text-muted">
                                    <i class="fas fa-chart-line text-success me-1"></i> Total diunduh: <strong>{{ $material->download_count }} kali</strong>
                                </div>
                            </div>
                            <div class="d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
                                @if($material->pdf_file)
                                    <a href="{{ route('akademik.view-pdf', $material->id) }}" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill px-3 py-2 fw-semibold text-nowrap d-inline-flex align-items-center gap-1">
                                        <i class="fas fa-eye"></i> <span>Lihat PDF</span>
                                    </a>
                                    <a href="{{ route('akademik.download', $material->id) }}" class="btn btn-primary btn-sm rounded-pill px-3 py-2 fw-semibold shadow-sm text-nowrap d-inline-flex align-items-center gap-1">
                                        <i class="fas fa-download"></i> <span>Unduh PDF</span>
                                    </a>
                                @else
                                    <button class="btn btn-secondary btn-sm rounded-pill px-3 py-2" disabled>
                                        <i class="fas fa-clock me-1"></i> Berkas Belum Diunggah
                                    </button>
                                @endif
                            </div>
                        </div>

                        @if($material->pdf_file)
                        <!-- In-Browser Inline PDF Preview -->
                        <div class="mt-4 pt-3 border-top">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="fw-bold text-dark small">
                                    <i class="fas fa-desktop me-1 text-primary"></i> Pratinjau Dokumen Langsung:
                                </span>
                                <a href="{{ route('akademik.view-pdf', $material->id) }}" target="_blank" class="small text-decoration-none fw-semibold">
                                    Buka Layar Penuh <i class="fas fa-external-link-alt ms-1"></i>
                                </a>
                            </div>
                            <div class="ratio ratio-4x3 ratio-md-16x9 rounded-4 overflow-hidden border shadow-sm" style="min-height: 500px;">
                                <iframe src="{{ route('akademik.view-pdf', $material->id) }}#toolbar=1" class="w-100 h-100" style="border: none;" allowfullscreen></iframe>
                            </div>
                            <p class="text-muted small text-center mt-2 mb-0">
                                <em>Tip: Jika tampilan PDF tidak muncul di browser smartphone Anda, klik tombol <strong>"Lihat PDF"</strong> atau <strong>"Unduh PDF"</strong> di atas.</em>
                            </p>
                        </div>
                        @endif
                    </div>
                </div>

                <a href="{{ route('akademik.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                    <i class="fas fa-arrow-left me-2"></i> Kembali ke Katalog Materi
                </a>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Related Materials -->
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                    <h5 class="fw-bold mb-3 border-bottom pb-2">Materi Sejenis ({{ $material->subject }})</h5>
                    @forelse($relatedMaterials as $rel)
                    <div class="mb-3 pb-3 border-bottom">
                        <span class="badge {{ $rel->grade_badge_class }} rounded-pill mb-1 small" style="font-size: 10px;">Kelas {{ $rel->grade }}</span>
                        <h6 class="fw-bold mb-1">
                            <a href="{{ route('akademik.show', $rel->slug) }}" class="text-dark text-decoration-none hover-primary">
                                {{ $rel->title }}
                            </a>
                        </h6>
                        <small class="text-muted d-block">{{ $rel->user->name ?? 'Dewan Guru' }}</small>
                    </div>
                    @empty
                    <p class="text-muted small mb-0">Belum ada materi sejenis lainnya.</p>
                    @endforelse
                </div>

                <!-- Pojok Belajar & Konsultasi Siswa -->
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-primary text-white text-center">
                    <i class="fas fa-graduation-cap fa-3x mb-3 text-white-50"></i>
                    <h5 class="fw-bold text-white mb-2">Pojok Belajar Siswa</h5>
                    <p class="text-white-50 small mb-3">Pelajari materi ini dengan saksama. Jika ada pertanyaan, diskusikan bersama teman atau konsultasikan dengan Guru Pengampu di kelas.</p>
                    <a href="{{ route('akademik.index') }}" class="btn btn-light rounded-pill text-primary fw-bold px-4">
                        Lihat Modul Lainnya <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
