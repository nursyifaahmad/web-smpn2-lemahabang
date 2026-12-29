<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Official Website SMPN 2 Lemahabang (Xpendala)')</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="SMPN 2 Lemahabang, Xpendala, Sekolah Menengah Pertama Cirebon, Web Sekolah" name="keywords">
    <meta content="Official Website SMP Negeri 2 Lemahabang Kabupaten Cirebon - Gotong Royong, Inovatif, Aktif, Taqwa (GIAT), dan Berwawasan Lingkungan." name="description">
    
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png?v=3">
    <link rel="icon" type="image/png" sizes="192x192" href="/favicon-192x192.png?v=3">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png?v=3">
    <link rel="shortcut icon" href="/favicon.ico?v=3">

    <!-- Google Web Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"> 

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
        :root {
            --bs-primary: #0e7490;
            --bs-primary-rgb: 14, 116, 144;
            --bs-secondary: #155e75;
            --bs-secondary-rgb: 21, 94, 117;
            --primary-school: #0e7490;
            --primary-hover: #155e75;
            --primary-dark: #164e63;
            --primary-subtle: #ecfeff;
            --accent-warm: #f59e0b;
            --bg-canvas: #f8fafc;
            --card-bg: #ffffff;
            --border-subtle: #e2e8f0;
            --text-heading: #0f172a;
            --text-body: #475569;
            --text-muted: #64748b;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: var(--bg-canvas);
            color: var(--text-body);
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
            max-width: 100vw;
        }

        h1, h2, h3, h4, h5, h6, .display-1, .display-2, .display-3, .display-4, .display-5, .display-6 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text-heading);
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        /* Modern Bootstrap Overrides */
        .bg-primary {
            background-color: var(--bs-primary) !important;
        }
        .text-primary {
            color: var(--bs-primary) !important;
        }
        .border-primary {
            border-color: var(--bs-primary) !important;
        }
        .bg-secondary {
            background-color: var(--bs-secondary) !important;
            color: #ffffff !important;
        }
        /* Distinct Grade Badges (VII, VIII, IX) */
        .badge-grade-vii {
            background: linear-gradient(135deg, #0e7490 0%, #155e75 100%) !important;
            color: #ffffff !important;
            font-weight: 700 !important;
            box-shadow: 0 2px 6px rgba(14, 116, 144, 0.25);
        }
        .badge-grade-viii {
            background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%) !important;
            color: #ffffff !important;
            font-weight: 700 !important;
            box-shadow: 0 2px 6px rgba(79, 70, 229, 0.25);
        }
        .badge-grade-ix {
            background: linear-gradient(135deg, #d97706 0%, #b45309 100%) !important;
            color: #ffffff !important;
            font-weight: 700 !important;
            box-shadow: 0 2px 6px rgba(217, 119, 6, 0.25);
        }
        .badge-grade-all {
            background: linear-gradient(135deg, #475569 0%, #334155 100%) !important;
            color: #ffffff !important;
            font-weight: 700 !important;
            box-shadow: 0 2px 6px rgba(71, 85, 105, 0.25);
        }
        /* Vibrant NEW Badge (for materials & posts <= 3 days) */
        .badge-new {
            background: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%) !important;
            color: #ffffff !important;
            font-weight: 800 !important;
            font-size: 0.68rem !important;
            letter-spacing: 0.06em !important;
            text-transform: uppercase !important;
            padding: 0.28rem 0.65rem !important;
            border-radius: 9999px !important;
            box-shadow: 0 2px 8px rgba(239, 68, 68, 0.4);
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            line-height: 1;
        }
        .badge-new-lg {
            background: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%) !important;
            color: #ffffff !important;
            font-weight: 800 !important;
            font-size: 0.8rem !important;
            letter-spacing: 0.06em !important;
            text-transform: uppercase !important;
            padding: 0.45rem 0.9rem !important;
            border-radius: 9999px !important;
            box-shadow: 0 2px 10px rgba(239, 68, 68, 0.4);
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            line-height: 1;
        }

        /* Modern Responsive Public Content Tables */
        .content-table-wrapper {
            width: 100%;
            overflow-x: auto !important;
            -webkit-overflow-scrolling: touch;
            margin: 1.5rem 0;
            border-radius: 0.75rem;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
            background: #ffffff;
            position: relative;
        }

        .academic-content,
        .article-content {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .academic-content table,
        .article-content table {
            width: 100% !important;
            min-width: 520px; /* Guarantees columns never get crushed into single vertical letters on mobile */
            border-collapse: collapse !important;
            margin: 0 !important;
            font-size: 0.925rem;
            color: #1e293b;
            background-color: #ffffff;
            display: table !important;
        }

        .academic-content th,
        .academic-content td,
        .article-content th,
        .article-content td {
            border: 1px solid #e2e8f0 !important;
            padding: 0.85rem 1.15rem !important;
            line-height: 1.6;
            vertical-align: middle;
            min-width: 80px !important;
            word-break: normal;
        }

        .academic-content th,
        .article-content th {
            background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%) !important;
            color: #0f172a !important;
            font-weight: 700 !important;
            font-size: 0.85rem !important;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            white-space: nowrap !important; /* Header text NEVER wraps character by character */
            border-bottom: 2px solid #cbd5e1 !important;
        }

        .academic-content tr:nth-child(even) td,
        .article-content tr:nth-child(even) td {
            background-color: #f8fafc;
        }

        .academic-content tr:hover td,
        .article-content tr:hover td {
            background-color: #f0fdfa; /* Soft cyan hover highlight */
        }

        .content-table-wrapper::-webkit-scrollbar {
            height: 6px;
        }
        .content-table-wrapper::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 4px;
        }
        .content-table-wrapper::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        .content-table-wrapper::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        .table-scroll-hint {
            display: none;
            font-size: 0.75rem;
            color: #64748b;
            padding: 0.5rem 1rem 0.35rem 1rem;
            align-items: center;
            gap: 0.4rem;
            background-color: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }
        @media (max-width: 768px) {
            .table-scroll-hint {
                display: flex;
            }
        }

        .text-justify {
            text-align: justify !important;
            text-justify: inter-word;
        }

        .btn {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 600;
            letter-spacing: -0.01em;
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .btn-primary {
            background: linear-gradient(135deg, #0e7490 0%, #155e75 100%) !important;
            border: none !important;
            color: #ffffff !important;
            box-shadow: 0 4px 14px 0 rgba(14, 116, 144, 0.3);
        }
        .btn-primary:hover, .btn-primary:focus, .btn-primary:active {
            background: linear-gradient(135deg, #155e75 0%, #164e63 100%) !important;
            box-shadow: 0 6px 20px rgba(14, 116, 144, 0.4);
            transform: translateY(-2px);
            color: #ffffff !important;
        }
        .btn-outline-primary {
            color: #0e7490 !important;
            border: 1.5px solid #0e7490 !important;
            background-color: transparent !important;
        }
        .btn-outline-primary:hover, .btn-outline-primary:focus, .btn-outline-primary:active {
            background: linear-gradient(135deg, #0e7490 0%, #155e75 100%) !important;
            border-color: transparent !important;
            color: #ffffff !important;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(14, 116, 144, 0.25);
        }
        .btn.btn-light {
            background-color: #ffffff !important;
            color: #0e7490 !important;
            border: 1px solid rgba(15, 23, 42, 0.08) !important;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.08);
        }
        .btn.btn-light:hover,
        .btn.btn-light:focus,
        .btn.btn-light:active,
        .btn.btn-light.text-primary:hover,
        .btn.btn-light.text-primary:focus {
            background-color: #e0f2fe !important;
            color: #0c4a6e !important;
            border-color: rgba(12, 74, 110, 0.18) !important;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.16);
        }
        .btn-teacher-admin {
            background: linear-gradient(135deg, #059669 0%, #047857 100%) !important;
            border: none !important;
            color: #ffffff !important;
            box-shadow: 0 4px 14px 0 rgba(5, 150, 105, 0.28);
        }
        .btn-teacher-admin:hover, .btn-teacher-admin:focus, .btn-teacher-admin:active {
            background: linear-gradient(135deg, #047857 0%, #065f46 100%) !important;
            box-shadow: 0 6px 20px rgba(5, 150, 105, 0.38);
            transform: translateY(-2px);
            color: #ffffff !important;
        }
        .btn-cbt {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%) !important;
            border: none !important;
            color: #ffffff !important;
            box-shadow: 0 4px 14px 0 rgba(37, 99, 235, 0.28);
        }
        .btn-cbt:hover, .btn-cbt:focus, .btn-cbt:active {
            background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%) !important;
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.4);
            transform: translateY(-2px);
            color: #ffffff !important;
        }
        /* Portal Guru Choice Modal Cards */
        .portal-choice-card {
            display: block;
            padding: 1rem 1.15rem;
            border-radius: 1rem;
            border: 1.5px solid #e2e8f0;
            background: #ffffff;
            transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .portal-choice-primary:hover, .portal-choice-primary:focus {
            border-color: #0e7490;
            background: #f0fdfa;
            transform: translateY(-2px);
            box-shadow: 0 10px 22px -6px rgba(14, 116, 144, 0.2);
        }
        .portal-choice-emerald:hover, .portal-choice-emerald:focus {
            border-color: #059669;
            background: #ecfdf5;
            transform: translateY(-2px);
            box-shadow: 0 10px 22px -6px rgba(5, 150, 105, 0.2);
        }
        .portal-choice-icon {
            width: 46px;
            height: 46px;
            border-radius: 0.85rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }
        .portal-choice-icon-primary {
            background: rgba(14, 116, 144, 0.12);
            color: #0e7490;
        }
        .portal-choice-icon-emerald {
            background: rgba(5, 150, 105, 0.12);
            color: #059669;
        }
        .portal-choice-arrow {
            width: 32px;
            height: 32px;
            border-radius: 9999px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f1f5f9;
            color: #475569;
            font-size: 0.8rem;
            transition: all 0.2s ease;
        }
        .portal-choice-primary:hover .portal-choice-arrow {
            background: #0e7490;
            color: #ffffff;
            transform: translateX(3px);
        }
        .portal-choice-emerald:hover .portal-choice-arrow {
            background: #059669;
            color: #ffffff;
            transform: translateX(3px);
        }

        /* Glassmorphism Sticky Navbar */
        .site-navbar-wrapper {
            position: sticky;
            top: 0;
            z-index: 1030;
            background: rgba(255, 255, 255, 0.90);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.85);
            box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.05);
            transition: all 0.3s ease;
        }
        .site-navbar {
            padding: 0.85rem 1.5rem;
        }
        .navbar-brand h2 {
            font-size: 1.25rem;
            letter-spacing: -0.03em;
        }
        .navbar-nav .nav-link {
            font-weight: 600;
            color: #334155 !important;
            padding: 0.55rem 0.9rem !important;
            border-radius: 9999px;
            transition: all 0.2s ease;
            font-size: 0.92rem;
            white-space: nowrap;
        }
        @media (min-width: 992px) and (max-width: 1399.98px) {
            .site-navbar {
                padding: 0.8rem 0.75rem;
            }
            .navbar-brand h2 {
                font-size: 1.12rem;
            }
            .navbar-nav .nav-link {
                padding: 0.5rem 0.65rem !important;
                font-size: 0.87rem;
            }
        }
        .navbar-nav .nav-link:hover {
            color: var(--primary-school) !important;
            background-color: rgba(14, 116, 144, 0.08);
        }
        .navbar-nav .nav-link.active {
            color: var(--primary-school) !important;
            background-color: rgba(14, 116, 144, 0.12);
        }
        .dropdown-menu {
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            box-shadow: 0 20px 25px -5px rgba(15, 23, 42, 0.08), 0 8px 10px -6px rgba(15, 23, 42, 0.04);
            padding: 0.6rem;
            animation: dropdownFade 0.2s ease forwards;
        }
        .navbar .nav-item .dropdown-menu.show {
            transform: rotateX(0deg);
            visibility: visible;
            opacity: 1;
        }
        @keyframes dropdownFade {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .dropdown-item,
        .dropdown .dropdown-menu a {
            font-weight: 500;
            padding: 0.65rem 1rem;
            border-radius: 0.65rem;
            color: #334155 !important;
            transition: all 0.15s ease;
            display: flex;
            align-items: center;
        }
        .dropdown-item:hover,
        .dropdown-item:focus,
        .dropdown .dropdown-menu a:hover,
        .dropdown .dropdown-menu a:focus {
            background: linear-gradient(135deg, #0e7490 0%, #155e75 100%) !important;
            color: #ffffff !important;
            transform: translateX(4px);
        }
        .dropdown-item.active,
        .dropdown .dropdown-menu a.active {
            background: linear-gradient(135deg, #0e7490 0%, #155e75 100%) !important;
            color: #ffffff !important;
            font-weight: 600;
        }
        .dropdown-item i,
        .dropdown .dropdown-menu a i {
            transition: color 0.15s ease, transform 0.15s ease;
        }
        .dropdown-item:hover i,
        .dropdown-item:focus i,
        .dropdown-item.active i,
        .dropdown .dropdown-menu a:hover i,
        .dropdown .dropdown-menu a:focus i,
        .dropdown .dropdown-menu a.active i {
            color: #ffffff !important;
        }

        /* Modern Card System */
        .card-modern {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1.25rem;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.04), 0 2px 4px -2px rgba(0, 0, 0, 0.02);
        }
        .card-modern:hover {
            transform: translateY(-5px);
            border-color: rgba(14, 116, 144, 0.3);
            box-shadow: 0 20px 25px -5px rgba(14, 116, 144, 0.12), 0 8px 10px -6px rgba(14, 116, 144, 0.06);
        }

        /* Bento Grid Specific */
        .bento-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1.5rem;
            padding: 2rem;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .bento-card:hover {
            transform: translateY(-4px);
            border-color: rgba(14, 116, 144, 0.35);
            box-shadow: 0 20px 25px -5px rgba(15, 23, 42, 0.08);
        }
        .bento-icon-wrapper {
            width: 48px;
            height: 48px;
            border-radius: 0.85rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, rgba(14, 116, 144, 0.12) 0%, rgba(14, 116, 144, 0.04) 100%);
            color: var(--primary-school);
            font-size: 1.25rem;
            flex-shrink: 0;
        }

        /* Badges & Pills */
        .badge-soft-primary {
            background-color: rgba(14, 116, 144, 0.12);
            color: #0e7490;
            font-weight: 600;
            padding: 0.4rem 0.9rem;
            border-radius: 9999px;
            display: inline-flex;
            align-items: center;
            font-size: 0.82rem;
        }
        .badge-soft-warm {
            background-color: rgba(245, 158, 11, 0.15);
            color: #b45309;
            font-weight: 700;
            padding: 0.4rem 0.9rem;
            border-radius: 9999px;
            display: inline-flex;
            align-items: center;
            font-size: 0.82rem;
        }

        /* Hero Modern Elements */
        .hero-banner {
            position: relative;
            background: radial-gradient(1200px circle at 10% 20%, rgba(14, 116, 144, 0.08) 0%, transparent 60%),
                        radial-gradient(1000px circle at 90% 80%, rgba(245, 158, 11, 0.06) 0%, transparent 50%),
                        #f8fafc;
            padding: 3.25rem 0 3rem 0;
            overflow: hidden;
        }
        .hero-headline {
            font-size: clamp(2rem, 3.8vw, 3.4rem);
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: -0.03em;
            color: #0f172a;
        }
        .hero-headline span.gradient-text {
            background: linear-gradient(135deg, #0e7490 0%, #0369a1 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .hero-subtitle {
            font-size: clamp(0.95rem, 1.5vw, 1.15rem);
            line-height: 1.65;
            color: #475569;
        }

        .floating-stat-card {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.8);
            border-radius: 1.25rem;
            box-shadow: 0 15px 30px -10px rgba(15, 23, 42, 0.12);
            padding: 1rem 1.4rem;
        }
        .hero-featured-img {
            display: block;
            height: 320px;
            object-fit: cover;
        }
        @media (min-width: 992px) {
            .hero-photo-card {
                min-height: 350px;
            }
            .hero-photo-card .hero-featured-img {
                position: absolute;
                inset: 0;
                width: 100%;
                height: 100%;
                z-index: 1;
            }
        }

        /* Hero Stat Strip Cards */
        .stat-strip-card {
            border-radius: 1rem;
            transition: all 0.25s ease;
        }
        .stat-strip-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(14, 116, 144, 0.08) !important;
        }
        .stat-icon-wrapper {
            width: 44px;
            height: 44px;
            min-width: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }
        .stat-title {
            font-weight: 700;
            font-size: 1.05rem;
            line-height: 1.25;
            letter-spacing: -0.01em;
            overflow-wrap: anywhere;
        }
        .stat-subtitle {
            font-size: 0.78rem;
            line-height: 1.25;
            overflow-wrap: anywhere;
        }
        @media (min-width: 992px) and (max-width: 1199.98px) {
            .stat-strip-card {
                padding: 0.85rem !important;
            }
            .stat-icon-wrapper {
                width: 40px;
                height: 40px;
                min-width: 40px;
                font-size: 1.1rem;
            }
            .stat-title {
                font-size: 0.96rem;
            }
            .stat-subtitle {
                font-size: 0.74rem;
            }
        }

        @php
            $layoutProfile = $profile ?? \App\Models\SchoolProfile::first();
            $pageBannerUrl = $layoutProfile ? $layoutProfile->page_banner_image_url : asset('assets/img/carousel-1.jpg');
        @endphp

        /* Breadcrumb banner */
        .bg-breadcrumb {
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.85) 0%, rgba(14, 116, 144, 0.85) 100%),
                        url('{{ $pageBannerUrl }}') center center no-repeat;
            background-size: cover;
            border-bottom: 1px solid #e2e8f0;
        }

        /* Back to top button */
        .back-to-top {
            position: fixed;
            right: 28px;
            bottom: 28px;
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #0e7490, #155e75);
            color: #ffffff;
            border-radius: 50%;
            box-shadow: 0 8px 20px rgba(14, 116, 144, 0.35);
            z-index: 99;
            transition: all 0.3s ease;
        }
        .back-to-top:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 25px rgba(14, 116, 144, 0.45);
            color: #ffffff;
        }

        /* Mobile Responsive Typography & Layout Adjustments */
        @media (max-width: 991.98px) {
            .site-navbar {
                padding: 0.75rem 1rem;
            }
            .navbar-collapse {
                background: #ffffff;
                padding: 1.25rem;
                border-radius: 1.25rem;
                box-shadow: 0 20px 35px -10px rgba(15, 23, 42, 0.15);
                margin-top: 12px;
                border: 1px solid #e2e8f0;
            }
            .hero-banner {
                padding: 2.5rem 0 2rem 0;
            }
        }

        @media (max-width: 768px) {
            /* General Section Spacing on Mobile */
            .container-xxl.py-5,
            section.py-5 {
                padding-top: 2rem !important;
                padding-bottom: 2rem !important;
            }
            .mb-5 {
                margin-bottom: 1.75rem !important;
            }

            /* Responsive Typography */
            .hero-headline {
                font-size: clamp(1.45rem, 5.5vw, 1.85rem);
                line-height: 1.25;
                letter-spacing: -0.025em;
            }
            .hero-subtitle {
                font-size: 0.925rem;
                line-height: 1.6;
            }
            .bg-breadcrumb {
                padding-top: 1.75rem !important;
                padding-bottom: 1.75rem !important;
                margin-bottom: 1.5rem !important;
            }
            .bg-breadcrumb .container {
                padding-top: 0.5rem !important;
                padding-bottom: 0.5rem !important;
            }
            .bg-breadcrumb h1,
            .bg-breadcrumb .display-5 {
                font-size: 1.55rem !important;
                line-height: 1.25;
            }
            .display-6 {
                font-size: 1.38rem !important;
                line-height: 1.3;
            }
            h2.fw-bold {
                font-size: 1.32rem !important;
                line-height: 1.3;
            }
            h3.fw-bold {
                font-size: 1.18rem !important;
            }

            /* Stat Cards & Bento Cards */
            .stat-strip-card {
                padding: 0.6rem 0.85rem !important;
                border-radius: 0.75rem !important;
            }
            .stat-icon-wrapper {
                width: 38px !important;
                height: 38px !important;
                min-width: 38px !important;
                font-size: 1rem !important;
            }
            .stat-title {
                font-size: 0.9rem !important;
            }
            .stat-subtitle {
                font-size: 0.74rem !important;
            }
            .bento-card {
                padding: 1.25rem !important;
                border-radius: 1.15rem !important;
            }
            .bento-icon-wrapper {
                width: 44px !important;
                height: 44px !important;
                font-size: 1.15rem !important;
                margin-bottom: 0 !important;
            }
            .bento-card h5 {
                font-size: 1.1rem !important;
            }

            /* Featured Collage Image on Homepage */
            .card-modern img.w-100,
            .hero-featured-img {
                height: 240px !important;
            }
            
            /* Home Sambutan Principal Card */
            .card-modern.p-4.p-lg-5 {
                padding: 1.5rem 1.25rem !important;
                border-radius: 1.25rem !important;
            }
            .card-modern.p-4.p-lg-5 img {
                width: 170px !important;
                height: 210px !important;
            }
        }

        @media (max-width: 480px) {
            .hero-headline {
                font-size: 1.45rem;
                line-height: 1.28;
            }
            .badge-soft-primary {
                font-size: 0.76rem;
                padding: 0.3rem 0.7rem;
            }
            .hero-banner .btn-primary {
                padding: 0.65rem 1.25rem !important;
                font-size: 0.88rem;
                width: 100%;
                justify-content: center;
            }
            .bg-breadcrumb h1,
            .bg-breadcrumb .display-5 {
                font-size: 1.4rem !important;
            }
            .navbar-brand h2 {
                font-size: 0.92rem !important;
            }
            .navbar-brand img {
                height: 36px !important;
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

    <!-- Portal Guru Login Choice Modal -->
    @include('partials.portal-guru-modal')

    <!-- Back to Top -->
    <a href="#" class="back-to-top"><i class="fa fa-arrow-up"></i></a>   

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
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.academic-content table, .article-content table').forEach(function(table) {
                if (!table.parentElement.classList.contains('content-table-wrapper')) {
                    var wrapper = document.createElement('div');
                    wrapper.className = 'content-table-wrapper';
                    
                    var hint = document.createElement('div');
                    hint.className = 'table-scroll-hint';
                    hint.innerHTML = '<i class="fas fa-arrows-left-right text-primary"></i> <span>Geser tabel ke samping untuk melihat seluruh data</span>';
                    
                    table.parentNode.insertBefore(wrapper, table);
                    wrapper.appendChild(hint);
                    wrapper.appendChild(table);
                }
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
