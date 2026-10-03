<!-- Breadcrumb Header Start -->
<div class="container-fluid bg-breadcrumb mb-5">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h1 class="text-white display-5 mb-3 wow fadeInDown" data-wow-delay="0.1s">{{ $title ?? 'Halaman' }}</h1>
        <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
            <li class="breadcrumb-item"><a class="text-white text-decoration-none" href="{{ route('home') }}">Beranda</a></li>
            @if(isset($subtitle))
                <li class="breadcrumb-item text-white active" aria-current="page">{{ $subtitle }}</li>
            @else
                <li class="breadcrumb-item text-white active" aria-current="page">{{ $title ?? 'Halaman' }}</li>
            @endif
        </ol>
    </div>
</div>
<!-- Breadcrumb Header End -->
