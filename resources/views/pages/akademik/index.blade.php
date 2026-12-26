@extends('layouts.app')

@section('title', 'PINTAR - Pusat Informasi Tugas dan Materi Ajar SMPN 2 Lemahabang')

@section('content')
@include('partials.breadcrumb', ['title' => 'PINTAR', 'subtitle' => 'Pusat Informasi Tugas dan Materi Ajar'])

<div class="container-xxl py-5">
    <div class="container">
        <!-- Filter & Search Section -->
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-5 bg-light">
            <form action="{{ route('akademik.index') }}" method="GET">
                <div class="row g-3 align-items-center">
                    <div class="col-md-5">
                        <label class="form-label fw-bold small text-muted">Cari Materi / Judul / Nama Guru:</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                            <input type="text" name="q" value="{{ request('q') }}" class="form-control border-start-0" placeholder="Ketik kata kunci...">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold small text-muted">Tingkat / Kelas:</label>
                        <select name="grade" class="form-select">
                            <option value="semua">Semua Tingkat</option>
                            <option value="VII" {{ request('grade') === 'VII' ? 'selected' : '' }}>Kelas VII</option>
                            <option value="VIII" {{ request('grade') === 'VIII' ? 'selected' : '' }}>Kelas VIII</option>
                            <option value="IX" {{ request('grade') === 'IX' ? 'selected' : '' }}>Kelas IX</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold small text-muted">Mata Pelajaran:</label>
                        <select name="subject" class="form-select">
                            <option value="">Semua Mapel</option>
                            @foreach($availableSubjects as $subj)
                                <option value="{{ $subj }}" {{ request('subject') === $subj ? 'selected' : '' }}>{{ $subj }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-1 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100 rounded-3 mt-md-4">Filter</button>
                    </div>
                </div>
            </form>
        </div>

        @if(session('error'))
            <div class="alert alert-warning alert-dismissible fade show rounded-4" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Materials Grid -->
        <div class="row g-4 mb-5">
            @forelse($materials as $item)
            <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
                <div class="card h-100 rounded-4 card-material bg-white">
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                @if($item->is_new)
                                    <span class="badge-new">NEW</span>
                                @endif
                                <span class="badge-soft-primary px-3 py-1 rounded-pill fw-semibold">
                                    {{ $item->subject }}
                                </span>
                            </div>
                            <span class="badge {{ $item->grade_badge_class }} rounded-pill px-3 py-1">
                                Kelas {{ $item->grade }}
                            </span>
                        </div>

                        <h5 class="fw-bold mb-2">
                            <a href="{{ route('akademik.show', $item->slug) }}" class="text-dark text-decoration-none hover-primary">
                                {{ $item->title }}
                            </a>
                        </h5>

                        <div class="d-flex align-items-center my-2 text-muted small">
                            <i class="fas fa-chalkboard-teacher me-2 text-primary"></i>
                            <span>{{ $item->user->name ?? 'Dewan Guru' }}</span>
                        </div>

                        <p class="text-muted small text-justify my-2 flex-grow-1">
                            {{ $item->getExcerpt(130) }}
                        </p>

                        <div class="border-top pt-3 mt-3 d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                <i class="fas fa-download me-1 text-secondary"></i> {{ $item->download_count }}x diunduh
                            </small>

                            <div class="d-flex gap-2">
                                <a href="{{ route('akademik.show', $item->slug) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                    Baca
                                </a>
                                @if($item->pdf_file)
                                    <a href="{{ route('akademik.download', $item->id) }}" class="btn btn-sm btn-download-pdf px-3">
                                        <i class="fas fa-file-pdf me-1"></i> PDF
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <div class="p-5 bg-light rounded-4">
                    <i class="fas fa-book-open fa-3x text-muted mb-3"></i>
                    <h4 class="fw-bold">Belum Ada Materi Pelajaran</h4>
                    <p class="text-muted">Tidak ditemukan materi atau modul yang cocok dengan kriteria pencarian Anda.</p>
                    <a href="{{ route('akademik.index') }}" class="btn btn-primary rounded-pill px-4">Tampilkan Semua Materi</a>
                </div>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center">
            {{ $materials->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
