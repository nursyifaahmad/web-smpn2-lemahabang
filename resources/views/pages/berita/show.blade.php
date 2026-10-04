@extends('layouts.app')

@section('title', $post->title . ' - Berita SMPN 2 Lemahabang')

@section('content')
@include('partials.breadcrumb', ['title' => $post->title, 'subtitle' => ucfirst($post->category)])

<div class="container-xxl py-5">
    <div class="container">
        <div class="row g-5">
            <!-- Article Body -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white mb-4">
                    <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
                        @if($post->is_new)
                            <span class="badge-new-lg">NEW</span>
                        @endif
                        <span class="badge {{ $post->category === 'pengumuman' ? 'bg-danger' : 'bg-primary' }} text-capitalize px-3 py-2 rounded-pill fs-6">
                            {{ $post->category }}
                        </span>
                        <span class="text-muted small">
                            <i class="far fa-user me-1"></i> {{ $post->user->name ?? 'Admin Sekolah' }}
                        </span>
                        <span class="text-muted small ms-md-auto">
                            <i class="far fa-clock me-1 text-primary"></i> {{ $post->formatted_published_at }}
                        </span>
                    </div>

                    <h1 class="display-6 fw-bold mb-4 text-dark">{{ $post->title }}</h1>

                    @if($post->thumbnail)
                    <div class="mb-4 rounded-4 overflow-hidden shadow-sm">
                        <img src="{{ asset('storage/' . $post->thumbnail) }}" class="img-fluid w-100" alt="{{ $post->title }}" style="max-height: 450px; object-fit: cover;">
                    </div>
                    @endif

                    <div class="article-content text-justify" style="line-height: 1.9; font-size: 1.05rem;">
                        {!! $post->content !!}
                    </div>
                </div>

                <a href="{{ route('berita.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                    <i class="fas fa-arrow-left me-2"></i> Kembali ke Daftar Berita
                </a>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                    <h5 class="fw-bold mb-3 border-bottom pb-2">Berita & Informasi Lainnya</h5>
                    @foreach($recentPosts as $rec)
                    <div class="mb-3 pb-3 border-bottom">
                        <small class="text-muted d-block mb-1"><i class="far fa-calendar-alt me-1"></i> {{ $rec->created_at->format('d M Y') }}</small>
                        <h6 class="fw-bold mb-0">
                            <a href="{{ route('berita.show', $rec->slug) }}" class="text-dark text-decoration-none hover-primary">
                                {{ $rec->title }}
                            </a>
                        </h6>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
