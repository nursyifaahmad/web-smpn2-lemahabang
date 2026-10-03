<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Official Website SMPN 2 Lemahabang (Xpendala)')</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="SMPN 2 Lemahabang, Xpendala, Sekolah Menengah Pertama Cirebon, Web Sekolah" name="keywords">
    <meta content="Official Website SMP Negeri 2 Lemahabang Kabupaten Cirebon - Gotong Royong, Inovatif, Aktif, Taqwa (GIAT), dan Berwawasan Lingkungan." name="description">
    
    <link rel="icon" href="{{ asset('assets/img/logo-xpendala.png') }}" type="image/png">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Roboto:wght@400;500;700;900&display=swap" rel="stylesheet"> 

    <!-- Icon Font Stylesheet -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link rel="stylesheet" href="{{ asset('assets/lib/animate/animate.min.css') }}"/>
    <link href="{{ asset('assets/lib/lightbox/css/lightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">

    <style>
        /* Custom school styling enhancements */
        :root {
            --bs-primary: #0050fe;
            --bs-primary-rgb: 0, 80, 254;
            --primary-school: #0050fe;
            --secondary-school: #003ebd;
        }
        .bg-primary {
            background-color: #0050fe !important;
        }
        .text-primary {
            color: #0050fe !important;
        }
        .btn-primary {
            background-color: #0050fe !important;
            border-color: #0050fe !important;
        }
        .btn-primary:hover, .btn-primary:focus, .btn-primary:active {
            background-color: #003ebd !important;
            border-color: #003ebd !important;
            color: #ffffff !important;
        }
        .btn-outline-primary {
            color: #0050fe !important;
            border-color: #0050fe !important;
        }
        .btn-outline-primary:hover, .btn-outline-primary:focus, .btn-outline-primary:active {
            background-color: #0050fe !important;
            border-color: #0050fe !important;
            color: #ffffff !important;
        }
        .border-primary {
            border-color: #0050fe !important;
        }
        html, body {
            overflow-x: hidden;
            max-width: 100vw;
        }
        .text-justify {
            text-align: justify;
        }
        .hero-title {
            font-size: clamp(1.6rem, 5vw, 3.2rem);
            line-height: 1.25;
            letter-spacing: -0.5px;
        }
        .hero-desc {
            font-size: clamp(0.95rem, 2.5vw, 1.25rem);
            line-height: 1.5;
        }
        .header-carousel-item {
            position: relative;
            min-height: 480px;
        }
        .header-carousel-item img {
            min-height: 480px;
            max-height: 580px;
            object-fit: cover;
            filter: brightness(0.65);
        }
        .badge-academic {
            background-color: rgba(0, 80, 254, 0.1);
            color: #0050fe;
            font-weight: 600;
        }
        .card-material {
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            border: 1px solid #e9ecef;
        }
        .card-material:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        }
        .btn-download-pdf {
            background: linear-gradient(135deg, #0050fe, #003ebd);
            color: #fff;
            font-weight: 500;
            border-radius: 50rem;
        }
        .btn-download-pdf:hover {
            background: linear-gradient(135deg, #003ebd, #002e8c);
            color: #fff;
        }
        .team-img img {
            width: 100%;
            height: 280px;
            object-fit: cover;
            background-color: #f8f9fa;
        }
        .bg-breadcrumb {
            background: linear-gradient(rgba(1, 10, 32, 0.75), rgba(1, 10, 32, 0.75)), url('{{ asset("assets/img/carousel-1.jpg") }}') center center no-repeat;
            background-size: cover;
        }
        iframe {
            max-width: 100%;
        }

        /* Mobile specific responsiveness adjustments (Android & iPhone) */
        @media (max-width: 991.98px) {
            .navbar-light {
                background: #ffffff !important;
                box-shadow: 0 3px 12px rgba(0, 0, 0, 0.07);
            }
            .navbar-light .navbar-brand h2 {
                font-size: 1.15rem !important;
            }
            .navbar-light .navbar-collapse {
                background: #ffffff;
                padding: 1.25rem;
                border-radius: 1rem;
                box-shadow: 0 10px 25px rgba(0,0,0,0.08);
                margin-top: 10px;
            }
            .navbar-light .navbar-nav .nav-link {
                padding: 10px 12px;
                color: #212529 !important;
                font-weight: 500;
                border-radius: 8px;
            }
            .navbar-light .navbar-nav .nav-link:hover,
            .navbar-light .navbar-nav .nav-link.active {
                background-color: rgba(0, 80, 254, 0.08);
                color: #0050fe !important;
            }
            .header-carousel .owl-nav {
                display: none !important;
            }
            .carousel-caption {
                padding-left: 15px;
                padding-right: 15px;
            }
        }
    </style>
    @stack('styles')
</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->

    <!-- Navbar Partial -->
    @include('partials.navbar')

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer Partial -->
    @include('partials.footer')

    <!-- Back to Top -->
    <a href="#" class="btn btn-primary btn-lg-square rounded-circle back-to-top"><i class="fa fa-arrow-up"></i></a>   

    <!-- JavaScript Libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/lib/wow/wow.min.js') }}"></script>
    <script src="{{ asset('assets/lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('assets/lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ asset('assets/lib/counterup/counterup.min.js') }}"></script>
    <script src="{{ asset('assets/lib/lightbox/js/lightbox.min.js') }}"></script>
    <script src="{{ asset('assets/lib/owlcarousel/owl.carousel.min.js') }}"></script>

    <!-- Template Javascript -->
    <script src="{{ asset('assets/js/main.js') }}"></script>
    @stack('scripts')
</body>
</html>
