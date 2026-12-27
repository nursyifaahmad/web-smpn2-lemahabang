<!-- Modern Breadcrumb Header Start -->
<div class="container-fluid bg-breadcrumb mb-5 py-5 position-relative overflow-hidden">
    <div class="container text-center py-4 position-relative" style="max-width: 1140px; z-index: 2;">
        <span class="badge bg-white text-primary rounded-pill px-3 py-1 fw-bold mb-2 shadow-sm" style="font-size: 0.8rem; letter-spacing: 0.05em; text-transform: uppercase;">
            SMP Negeri 2 Lemahabang
        </span>
        <h1 class="text-white display-5 fw-bold mb-3" style="letter-spacing: -0.02em; font-size: clamp(1.45rem, 3vw, 2.45rem); text-wrap: balance;">{!! $titleHtml ?? e($title ?? 'Halaman') !!}</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb d-inline-flex justify-content-center px-4 py-2 rounded-pill mb-0 shadow-sm" style="background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(8px);">
                <li class="breadcrumb-item"><a class="text-white text-decoration-none fw-semibold" href="{{ route('home') }}">Beranda</a></li>
                @if(isset($subtitle))
                    <li class="breadcrumb-item text-white-50 active fw-semibold" aria-current="page">{{ $subtitle }}</li>
                @else
                    <li class="breadcrumb-item text-white-50 active fw-semibold" aria-current="page">{{ $title ?? 'Halaman' }}</li>
                @endif
            </ol>
        </nav>
    </div>
</div>
<!-- Modern Breadcrumb Header End -->
