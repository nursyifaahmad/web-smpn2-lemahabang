@extends('layouts.app')

@section('title', 'Berita & Pengumuman - SMPN 2 Lemahabang')

@section('content')
@include('partials.breadcrumb', ['title' => 'Berita & Pengumuman Sekolah', 'subtitle' => 'Kabar Sekolah'])

<div class="container-xxl py-5">
    <div class="container">
        <!-- Search and Filter -->
        <div class="row justify-content-between align-items-center mb-5 g-3">
            <div class="col-md-6">
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('berita.index') }}" class="btn btn-sm {{ !request('category') ? 'btn-primary' : 'btn-outline-primary' }} rounded-pill px-3">Semua</a>
                    <a href="{{ route('berita.index', ['category' => 'berita']) }}" class="btn btn-sm {{ request('category') === 'berita' ? 'btn-primary' : 'btn-outline-primary' }} rounded-pill px-3">Berita</a>
                    <a href="{{ route('berita.index', ['category' => 'pengumuman']) }}" class="btn btn-sm {{ request('category') === 'pengumuman' ? 'btn-primary' : 'btn-outline-primary' }} rounded-pill px-3">Pengumuman</a>
                    <a href="{{ route('berita.index', ['category' => 'artikel']) }}" class="btn btn-sm {{ request('category') === 'artikel' ? 'btn-primary' : 'btn-outline-primary' }} rounded-pill px-3">Artikel</a>
                </div>
            </div>
            <div class="col-md-4">
                <form action="{{ route('berita.index') }}" method="GET" class="d-flex gap-2">
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control rounded-pill px-3" placeholder="Cari artikel / berita...">
                    <button type="submit" class="btn btn-primary rounded-pill px-3"><i class="fas fa-search"></i></button>
                </form>
            </div>
        </div>

        <div class="row g-5">
            <!-- Main Posts Grid -->
            <div class="col-lg-8">
                <div class="row g-4 mb-5">
                    @forelse($posts as $post)
                    <div class="col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                            <img src="{{ $post->thumbnail ? asset('storage/' . $post->thumbnail) : asset('assets/img/carousel-1.jpg') }}" class="card-img-top" alt="{{ $post->title }}" style="height: 200px; object-fit: cover;">
                            <div class="card-body p-4 d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div class="d-flex align-items-center gap-2">
                                        @if($post->is_new)
                                            <span class="badge-new">NEW</span>
                                        @endif
                                        <span class="badge {{ $post->category === 'pengumuman' ? 'bg-danger' : 'bg-primary' }} text-capitalize">
                                            {{ $post->category }}
                                        </span>
                                    </div>
                                    <small class="text-muted"><i class="far fa-calendar-alt me-1"></i> {{ $post->published_at ? $post->published_at->format('d M Y') : $post->created_at->format('d M Y') }}</small>
                                </div>
                                <h5 class="fw-bold mb-2">
                                    <a href="{{ route('berita.show', $post->slug) }}" class="text-dark text-decoration-none hover-primary">
                                        {{ $post->title }}
                                    </a>
                                </h5>
                                <p class="text-muted small text-justify mb-3 flex-grow-1">
                                    {{ $post->getExcerpt(120) }}
                                </p>
                                <a href="{{ route('berita.show', $post->slug) }}" class="btn btn-sm btn-outline-primary rounded-pill mt-auto">
                                    Baca Selengkapnya <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12 text-center py-5 text-muted">
                        <i class="far fa-newspaper fa-3x mb-3 text-secondary"></i>
                        <h5>Belum ada berita yang tersedia.</h5>
                    </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center">
                    {{ $posts->links('pagination::bootstrap-5') }}
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Pengumuman Penting Sidebar -->
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                    <h5 class="fw-bold mb-3 border-bottom pb-2 text-danger">
                        <i class="fas fa-bullhorn me-2"></i> Pengumuman Terbaru
                    </h5>
                    @forelse($recentAnnouncements as $ann)
                    <div class="mb-3 pb-3 border-bottom">
                        <small class="text-muted d-block mb-1"><i class="far fa-clock me-1"></i> {{ $ann->created_at->format('d M Y') }}</small>
                        <h6 class="fw-bold mb-0">
                            <a href="{{ route('berita.show', $ann->slug) }}" class="text-dark text-decoration-none hover-primary">
                                {{ $ann->title }}
                            </a>
                        </h6>
                    </div>
                    @empty
                    <p class="text-muted small mb-0">Belum ada pengumuman baru.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
