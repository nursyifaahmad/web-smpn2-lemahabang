@extends('layouts.app')

@section('title', 'Kepemimpinan Dari Masa ke Masa - SMPN 2 Lemahabang')

@push('styles')
<style>
    /* Hero Spotlight Styling */
    .spotlight-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 1.75rem;
        box-shadow: 0 10px 30px -5px rgba(14, 116, 144, 0.08), 0 4px 6px -2px rgba(14, 116, 144, 0.04);
        position: relative;
        overflow: hidden;
    }
    .spotlight-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 6px;
        background: linear-gradient(90deg, #0e7490 0%, #06b6d4 50%, #f59e0b 100%);
    }

    /* Modern Executive Photo Frame (Anti-Kaku) */
    .spotlight-photo-container {
        position: relative;
        display: inline-block;
        padding: 10px;
    }
    /* Layered backdrop decorative offset */
    .spotlight-photo-backdrop {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(14, 116, 144, 0.15) 0%, rgba(6, 182, 212, 0.25) 100%);
        border-radius: 48px 48px 24px 24px;
        transform: rotate(-2.5deg);
        z-index: 1;
        transition: transform 0.4s ease;
    }
    .spotlight-photo-container:hover .spotlight-photo-backdrop {
        transform: rotate(0deg) scale(1.02);
    }
    /* Main photo wrapper with arched crown */
    .spotlight-photo-wrapper {
        position: relative;
        z-index: 2;
        border-radius: 44px 44px 20px 20px;
        overflow: hidden;
        border: 5px solid #ffffff;
        box-shadow: 0 20px 35px -10px rgba(14, 116, 144, 0.25), 0 0 0 1px rgba(14, 116, 144, 0.15);
        background-color: #f8fafc;
    }
    .spotlight-photo-wrapper img {
        width: 100%;
        max-width: 320px;
        height: 380px;
        object-fit: cover;
        object-position: top center;
        display: block;
        transition: transform 0.5s ease;
    }
    .spotlight-photo-container:hover .spotlight-photo-wrapper img {
        transform: scale(1.03);
    }
    /* Floating decorative emblem */
    .spotlight-photo-emblem {
        position: absolute;
        top: 20px;
        right: 0px;
        z-index: 3;
        background: #ffffff;
        color: #0e7490;
        font-weight: 700;
        font-size: 0.75rem;
        padding: 0.35rem 0.75rem;
        border-radius: 9999px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
        display: flex;
        align-items: center;
        gap: 0.35rem;
        border: 1px solid #e2e8f0;
    }
    /* Floating status pill */
    .spotlight-status-floating {
        position: relative;
        z-index: 3;
        margin-top: -18px;
        display: inline-block;
    }
    .spotlight-badge-pulse {
        animation: pulse-ring 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }
    @keyframes pulse-ring {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.75; transform: scale(1.06); }
    }

    /* Structured Biodata Table with Aligned Colons (:) */
    .biodata-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 1.25rem;
        overflow: hidden;
    }
    .biodata-card-header {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 0.75rem 1.25rem;
        font-weight: 700;
        font-size: 0.85rem;
        color: #0e7490;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .biodata-table {
        width: 100%;
        margin-bottom: 0;
        border-collapse: separate;
        border-spacing: 0;
    }
    .biodata-table tr {
        transition: background-color 0.2s ease;
        border-bottom: 1px solid #f1f5f9;
    }
    .biodata-table tr:last-child {
        border-bottom: none;
    }
    .biodata-table tr:hover {
        background-color: #f8fafc;
    }
    .biodata-label {
        width: 185px;
        color: #64748b;
        font-weight: 600;
        font-size: 0.86rem;
        padding: 0.65rem 0.85rem;
        vertical-align: top;
        white-space: nowrap;
    }
    .biodata-colon {
        width: 15px;
        text-align: center;
        font-weight: 700;
        color: #0e7490;
        padding: 0.65rem 0.2rem;
        vertical-align: top;
    }
    .biodata-value {
        color: #0f172a;
        font-weight: 600;
        font-size: 0.88rem;
        padding: 0.65rem 0.85rem;
        vertical-align: top;
        word-break: break-word;
        overflow-wrap: anywhere;
    }
    .biodata-education-list {
        list-style: none;
        padding-left: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 0.35rem;
    }
    .biodata-education-list li {
        position: relative;
        padding-left: 1.15rem;
        line-height: 1.5;
        color: #0f172a;
        font-weight: 600;
        font-size: 0.88rem;
    }
    .biodata-education-list li::before {
        content: "-";
        position: absolute;
        left: 0;
        color: #0e7490;
        font-weight: 700;
        font-size: 1rem;
        line-height: 1.3;
    }

    /* Executive Quotes Card */
    .executive-quote-card {
        background: linear-gradient(135deg, #f0fdfa 0%, #ecfeff 100%);
        border: 1px solid #a5f3fc;
        border-left: 5px solid #0e7490;
        border-radius: 1.25rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(14, 116, 144, 0.05);
    }
    .quote-watermark {
        position: absolute;
        top: -10px;
        right: 15px;
        font-size: 5.5rem;
        color: #0e7490;
        opacity: 0.08;
        pointer-events: none;
        line-height: 1;
    }
    .quote-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        background: #ffffff;
        color: #0e7490;
        font-weight: 700;
        font-size: 0.75rem;
        padding: 0.35rem 0.85rem;
        border-radius: 9999px;
        border: 1px solid #cffafe;
        box-shadow: 0 2px 5px rgba(14, 116, 144, 0.08);
        margin-bottom: 0.75rem;
    }
    .quote-text {
        color: #1e293b;
        font-style: italic;
        font-size: 0.95rem;
        line-height: 1.8;
        margin-bottom: 0.5rem;
        text-align: justify !important;
        text-justify: inter-word;
    }
    .quote-author {
        font-size: 0.82rem;
        font-weight: 700;
        color: #0e7490;
        text-align: right;
    }

    /* Timeline & History Cards */
    .timeline-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 1.25rem;
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        height: 100%;
        display: flex;
        flex-direction: column;
        position: relative;
        overflow: hidden;
    }
    .timeline-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 25px -5px rgba(15, 23, 42, 0.08), 0 8px 10px -6px rgba(15, 23, 42, 0.04);
        border-color: #0e7490;
    }
    .timeline-card.is-current-card {
        border: 2px solid #0e7490;
        background: linear-gradient(180deg, #f0fdfa 0%, #ffffff 25%);
    }
    .timeline-order-badge {
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        padding: 0.35rem 0.75rem;
        border-radius: 9999px;
    }
    .timeline-photo {
        width: 110px;
        height: 110px;
        border-radius: 50%;
        object-fit: cover;
        object-position: top center;
        border: 4px solid #ffffff;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        background-color: #f1f5f9;
        transition: transform 0.3s ease;
    }
    .timeline-card:hover .timeline-photo {
        transform: scale(1.05);
    }
    .timeline-card.is-current-card .timeline-photo {
        border-color: #0e7490;
    }
    .timeline-card .btn-detail {
        border-color: #0e7490;
        color: #0e7490;
        font-weight: 600;
        transition: all 0.25s ease;
    }
    .timeline-card .btn-detail:hover {
        background-color: #0e7490;
        color: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(14, 116, 144, 0.25);
    }

    /* Modal Styling */
    .modal-headmaster .modal-content {
        border-radius: 1.5rem;
        border: none;
        box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25);
    }
    .modal-headmaster-photo {
        width: 140px;
        height: 140px;
        border-radius: 50%;
        object-fit: cover;
        object-position: top center;
        border: 4px solid #ffffff;
        box-shadow: 0 8px 20px rgba(14, 116, 144, 0.18);
        background-color: #f1f5f9;
    }

    /* Spotlight Header Typography */
    .spotlight-badge {
        font-size: 0.82rem;
        background: rgba(14, 116, 144, 0.08) !important;
        color: #0e7490 !important;
        border: 1px solid rgba(14, 116, 144, 0.15);
    }
    .spotlight-name {
        font-size: 1.65rem;
        letter-spacing: -0.02em;
        line-height: 1.28;
    }
    .spotlight-role {
        font-size: 1rem;
        color: #0e7490;
        line-height: 1.5;
    }

    @media (max-width: 768px) {
        .spotlight-card {
            padding: 1.15rem 0.75rem !important;
            border-radius: 1.25rem !important;
        }
        .spotlight-badge {
            font-size: 0.74rem !important;
            padding: 0.25rem 0.65rem !important;
            margin-bottom: 0.35rem !important;
        }
        .spotlight-name {
            font-size: 1.22rem !important;
            letter-spacing: -0.01em !important;
            line-height: 1.3 !important;
            margin-bottom: 0.25rem !important;
        }
        .spotlight-role {
            font-size: 0.86rem !important;
            line-height: 1.45 !important;
            margin-bottom: 0.75rem !important;
        }
        .spotlight-status-floating span.badge {
            font-size: 0.74rem !important;
            padding: 0.35rem 0.7rem !important;
        }
        .biodata-card {
            border-radius: 1rem !important;
        }
        .biodata-card-header {
            font-size: 0.78rem !important;
            padding: 0.55rem 0.75rem !important;
        }
        .biodata-label {
            width: 105px !important;
            min-width: 90px !important;
            max-width: 115px !important;
            font-size: 0.76rem !important;
            padding: 0.45rem 0.25rem 0.45rem 0.5rem !important;
            white-space: normal !important;
            line-height: 1.35 !important;
            word-break: normal !important;
        }
        .biodata-colon {
            width: 12px !important;
            min-width: 12px !important;
            font-size: 0.76rem !important;
            padding: 0.45rem 0 !important;
        }
        .biodata-value {
            font-size: 0.78rem !important;
            padding: 0.45rem 0.5rem 0.45rem 0.35rem !important;
            line-height: 1.4 !important;
            word-break: break-word !important;
            overflow-wrap: anywhere !important;
        }
        .biodata-education-list {
            gap: 0.25rem !important;
        }
        .biodata-education-list li {
            padding-left: 0.8rem !important;
            font-size: 0.78rem !important;
            line-height: 1.35 !important;
            word-break: break-word !important;
            overflow-wrap: anywhere !important;
        }
        .biodata-education-list li::before {
            font-size: 0.9rem !important;
        }
        .executive-quote-card {
            padding: 1rem !important;
        }
        .quote-text {
            font-size: 0.85rem !important;
            line-height: 1.6 !important;
        }
    }

    @media (max-width: 576px) {
        .spotlight-card {
            padding: 1rem 0.55rem !important;
        }
        .spotlight-name {
            font-size: 1.15rem !important;
        }
        .spotlight-role {
            font-size: 0.82rem !important;
            line-height: 1.4 !important;
        }
        .biodata-label {
            width: 95px !important;
            min-width: 85px !important;
            max-width: 105px !important;
            font-size: 0.72rem !important;
            padding: 0.4rem 0.2rem 0.4rem 0.4rem !important;
        }
        .biodata-colon {
            width: 10px !important;
            min-width: 10px !important;
            font-size: 0.72rem !important;
            padding: 0.4rem 0 !important;
        }
        .biodata-value {
            font-size: 0.76rem !important;
            padding: 0.4rem 0.45rem 0.4rem 0.25rem !important;
        }
        .biodata-card-header {
            font-size: 0.75rem !important;
            padding: 0.5rem 0.65rem !important;
        }
        .biodata-education-list li {
            font-size: 0.75rem !important;
        }
        .spotlight-photo-wrapper img {
            max-width: 240px;
            height: 290px;
        }
        .modal-headmaster h4 {
            font-size: 1.15rem !important;
        }
        .modal-headmaster p {
            font-size: 0.82rem !important;
        }
    }
</style>
@endpush

@section('content')
@include('partials.breadcrumb', ['title' => 'Kepemimpinan Dari Masa ke Masa', 'subtitle' => 'Profil Kepala Sekolah'])

<div class="container-xxl py-5">
    <div class="container">
        
        <!-- Intro Header Section -->
        <div class="text-center mx-auto mb-5" style="max-width: 800px;">
            <span class="badge-soft-primary px-3 py-2 rounded-pill fw-semibold mb-2">
                <i class="fas fa-landmark me-1"></i> Rekam Jejak Kepemimpinan
            </span>
            <h1 class="display-6 fw-bold text-dark mt-2 mb-3">Kepala Sekolah SMPN 2 Lemahabang</h1>
            <p class="text-muted fs-6 text-justify">
                Sejak awal berdirinya hingga saat ini, SMPN 2 Lemahabang telah dipimpin oleh tokoh-tokoh pendidikan visioner yang meletakkan fondasi kemajuan, membina karakter peserta didik melalui budaya <strong>GIAT (Gotong Royong, Inovatif, Aktif, Taqwa)</strong>, dan menorehkan prestasi gemilang dari generasi ke generasi.
            </p>
        </div>

        @if($currentHeadmaster)
        <!-- SECTION 1: HERO SPOTLIGHT (Kepala Sekolah Aktif Saat Ini) -->
        <div class="spotlight-card p-3 p-md-5 mb-5 wow fadeInUp" data-wow-delay="0.1s">
            <div class="row g-4 g-lg-5 align-items-center">
                
                <!-- KOLOM KIRI: Foto Eksekutif Modern (Anti-Kaku) -->
                <div class="col-lg-5 text-center">
                    <div class="spotlight-photo-container mb-2">
                        <!-- Layered Backdrop -->
                        <div class="spotlight-photo-backdrop"></div>
                        
                        <!-- Floating Emblem GIAT -->
                        <div class="spotlight-photo-emblem">
                            <i class="fas fa-certificate text-warning"></i>
                            <span>GIAT</span>
                        </div>

                        <!-- Foto Utama dengan Arched Crown -->
                        <div class="spotlight-photo-wrapper">
                            <img src="{{ $currentHeadmaster->photo_url }}" 
                                 alt="{{ $currentHeadmaster->name }}">
                        </div>
                    </div>

                    <!-- Floating Status Pill -->
                    <div class="spotlight-status-floating">
                        <span class="badge bg-success rounded-pill px-3 py-2 shadow-sm d-inline-flex align-items-center gap-2 spotlight-badge-pulse">
                            <i class="fas fa-circle text-white" style="font-size: 8px;"></i>
                            <span>Sedang Menjabat Saat Ini</span>
                        </span>
                    </div>
                </div>

                <!-- KOLOM KANAN: Identitas Lengkap & Biodata Resmi Bertitik Dua (:) Sejajar -->
                <div class="col-lg-7">
                    <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill fw-bold mb-2 spotlight-badge">
                        <i class="fas fa-user-tie"></i> Pejabat Aktif (Ke-{{ $currentHeadmaster->order_number }})
                    </div>
                    <h2 class="fw-bold text-dark mb-1 spotlight-name">{{ $currentHeadmaster->name }}</h2>
                    <p class="text-primary fw-semibold mb-3 spotlight-role">
                        Kepala SMP Negeri 2 Lemahabang (Periode {{ $currentHeadmaster->period_label }})
                    </p>

                    <!-- TABEL IDENTITAS & BIODATA RESMI (Titik Dua Sejajar Rapi) -->
                    <div class="biodata-card shadow-sm mb-3">
                        <div class="biodata-card-header">
                            <i class="fas fa-id-card-alt text-primary"></i>
                            <span>Identitas & Biodata Resmi Kepala Sekolah</span>
                        </div>
                        <table class="biodata-table">
                            <tbody>
                                @if($currentHeadmaster->nip)
                                <tr>
                                    <td class="biodata-label"><i class="fas fa-id-badge text-primary me-2"></i>NIP / NUPTK</td>
                                    <td class="biodata-colon">:</td>
                                    <td class="biodata-value">{{ $currentHeadmaster->formatted_nip }}</td>
                                </tr>
                                @endif

                                @if($currentHeadmaster->birth_place_date)
                                <tr>
                                    <td class="biodata-label"><i class="fas fa-calendar-day text-primary me-2"></i>Tempat, Tgl Lahir</td>
                                    <td class="biodata-colon">:</td>
                                    <td class="biodata-value">{{ $currentHeadmaster->birth_place_date }}</td>
                                </tr>
                                @endif

                                @if($currentHeadmaster->religion)
                                <tr>
                                    <td class="biodata-label"><i class="fas fa-mosque text-primary me-2"></i>Agama</td>
                                    <td class="biodata-colon">:</td>
                                    <td class="biodata-value">{{ $currentHeadmaster->religion }}</td>
                                </tr>
                                @endif

                                @if($currentHeadmaster->rank_group)
                                <tr>
                                    <td class="biodata-label"><i class="fas fa-award text-primary me-2"></i>Pangkat / Jabatan</td>
                                    <td class="biodata-colon">:</td>
                                    <td class="biodata-value">{{ $currentHeadmaster->rank_group }}</td>
                                </tr>
                                @endif

                                @if($currentHeadmaster->address)
                                <tr>
                                    <td class="biodata-label"><i class="fas fa-map-marker-alt text-primary me-2"></i>Alamat Domisili</td>
                                    <td class="biodata-colon">:</td>
                                    <td class="biodata-value">{{ $currentHeadmaster->address }}</td>
                                </tr>
                                @endif

                                @if($currentHeadmaster->education)
                                <tr>
                                    <td class="biodata-label"><i class="fas fa-graduation-cap text-primary me-2"></i>Riwayat Pendidikan</td>
                                    <td class="biodata-colon">:</td>
                                    <td class="biodata-value">
                                        @if(count($currentHeadmaster->education_list) > 0)
                                            <ul class="biodata-education-list">
                                                @foreach($currentHeadmaster->education_list as $edu)
                                                    <li>{{ $edu }}</li>
                                                @endforeach
                                            </ul>
                                        @else
                                            {!! nl2br(e($currentHeadmaster->education)) !!}
                                        @endif
                                    </td>
                                </tr>
                                @endif

                                <tr>
                                    <td class="biodata-label"><i class="fas fa-clock text-primary me-2"></i>Masa Jabatan</td>
                                    <td class="biodata-colon">:</td>
                                    <td class="biodata-value">{{ $currentHeadmaster->period_label }} (Ke-{{ $currentHeadmaster->order_number }})</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- CAPAIAN & FOKUS PROGRAM KERJA -->
                    @if($currentHeadmaster->achievements)
                    <div class="p-3 bg-light rounded-3 border-start border-4 border-warning mb-3">
                        <div class="text-warning-emphasis small fw-bold text-uppercase mb-1" style="font-size: 11px; letter-spacing: 0.05em;">
                            <i class="fas fa-medal text-warning me-1"></i> Fokus Program & Capaian Unggulan:
                        </div>
                        <div class="fw-semibold text-dark small" style="line-height: 1.6;">
                            {{ $currentHeadmaster->achievements }}
                        </div>
                    </div>
                    @endif

                </div>
            </div>

            <!-- BAGIAN KHUSUS QUOTES / KATA MUTIARA KEPALA SEKOLAH -->
            @if($currentHeadmaster->quote || $currentHeadmaster->bio)
            <div class="executive-quote-card p-4 p-md-4 mt-4">
                <i class="fas fa-quote-left quote-watermark"></i>
                <div class="position-relative">
                    <span class="quote-badge">
                        <i class="fas fa-comment-dots text-primary"></i> Pesan & Visi Kepemimpinan
                    </span>
                    <p class="quote-text">
                        "{{ $currentHeadmaster->quote ?? $currentHeadmaster->bio }}"
                    </p>
                    <div class="quote-author">
                        — {{ $currentHeadmaster->name }} <span class="text-muted fw-normal">(Kepala SMPN 2 Lemahabang)</span>
                    </div>
                </div>
            </div>
            @endif

        </div>
        @endif

        <!-- SECTION 2: LINIMASA KEPALA SEKOLAH DARI MASA KE MASA -->
        <div class="mt-5 pt-3">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4">
                <div>
                    <span class="badge-soft-primary px-3 py-1 rounded-pill small fw-bold">
                        <i class="fas fa-history me-1"></i> Linimasa Kepemimpinan
                    </span>
                    <h2 class="fw-bold text-dark mt-2 mb-0">Riwayat Kepala Sekolah Dari Masa ke Masa</h2>
                </div>
                <div class="text-muted small mt-2 mt-md-0">
                    Total: <strong>{{ count($headmasters) }} Tokoh Pemimpin</strong>
                </div>
            </div>

            <div class="row g-4">
                @forelse($headmasters as $item)
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="{{ 0.05 * $loop->iteration }}s">
                    <div class="timeline-card p-4 {{ $item->is_current ? 'is-current-card' : '' }}">
                        <!-- Header Urutan & Status -->
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="timeline-order-badge {{ $item->is_current ? 'bg-primary text-white' : 'bg-light text-secondary border' }}">
                                {{ $item->order_label }}
                            </span>
                            @if($item->is_current)
                                <span class="badge bg-success rounded-pill px-2.5 py-1 small">
                                    <i class="fas fa-check-circle me-1"></i> Aktif
                                </span>
                            @else
                                <span class="badge bg-secondary rounded-pill px-2.5 py-1 small" style="opacity: 0.85;">
                                    Purna Tugas
                                </span>
                            @endif
                        </div>

                        <!-- Foto & Nama -->
                        <div class="text-center my-2">
                            <div class="d-inline-block position-relative mb-3">
                                <img src="{{ $item->photo_url }}" 
                                     alt="{{ $item->name }}" 
                                     class="timeline-photo">
                            </div>
                            <h5 class="fw-bold text-dark mb-1">{{ $item->name }}</h5>
                            <div class="d-inline-flex align-items-center gap-1 text-primary fw-semibold small bg-light px-3 py-1 rounded-pill">
                                <i class="far fa-calendar-alt"></i> Periode {{ $item->period_label }}
                            </div>
                        </div>

                        <!-- Bio / Dedikasi Singkat -->
                        <div class="border-top pt-3 mt-3 flex-grow-1 d-flex flex-column justify-content-between">
                            <div>
                                @if($item->achievements)
                                    <div class="mb-2">
                                        <small class="text-muted d-block" style="font-size: 11px; text-transform: uppercase; font-weight: 600; letter-spacing: 0.03em;">
                                            <i class="fas fa-medal text-warning me-1"></i> Jejak Langkah / Legacy:
                                        </small>
                                        <p class="small text-dark fw-medium mb-0">
                                            {{ Str::limit($item->achievements, 90) }}
                                        </p>
                                    </div>
                                @endif

                                @if($item->quote)
                                    <p class="text-muted small mb-0 mt-2 fst-italic text-justify" style="font-size: 12.5px; line-height: 1.6;">
                                        "{{ Str::limit($item->quote, 100) }}"
                                    </p>
                                @elseif($item->bio)
                                    <p class="text-muted small mb-0 mt-2 text-justify" style="font-size: 12.5px; line-height: 1.6;">
                                        {{ Str::limit($item->bio, 100) }}
                                    </p>
                                @endif
                            </div>

                            <!-- Tombol Aksi Lihat Profil Lengkap -->
                            <div class="pt-3 mt-3 border-top">
                                <button type="button" 
                                        class="btn btn-outline-primary btn-detail btn-sm rounded-pill w-100 py-1.5 small d-flex align-items-center justify-content-center gap-2"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalHeadmaster{{ $item->id }}">
                                    <span>Lihat Profil Lengkap</span>
                                    <i class="fas fa-arrow-right" style="font-size: 11px;"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5">
                    <p class="text-muted">Belum ada data kepala sekolah yang ditambahkan.</p>
                </div>
                @endforelse
            </div>
        </div>

    </div>
</div>

<!-- MODALS DETAIL KEPALA SEKOLAH -->
@foreach($headmasters as $item)
<div class="modal fade modal-headmaster" id="modalHeadmaster{{ $item->id }}" tabindex="-1" aria-labelledby="modalHeadmasterLabel{{ $item->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content overflow-hidden">
            <!-- Modal Header -->
            <div class="modal-header border-0 pb-0 pt-4 px-4 px-md-5 position-relative">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge {{ $item->is_current ? 'bg-primary text-white' : 'bg-light text-secondary border' }} rounded-pill px-3 py-1.5 fw-bold small">
                        {{ $item->order_label }}
                    </span>
                    @if($item->is_current)
                        <span class="badge bg-success rounded-pill px-3 py-1.5 small d-inline-flex align-items-center gap-1.5">
                            <i class="fas fa-circle text-white" style="font-size: 6px;"></i> Sedang Menjabat
                        </span>
                    @else
                        <span class="badge bg-secondary rounded-pill px-3 py-1.5 small text-white">
                            Purna Tugas
                        </span>
                    @endif
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body p-4 p-md-5 pt-3">
                <div class="row g-4 align-items-center">
                    <!-- Foto & Periode -->
                    <div class="col-md-4 text-center">
                        <div class="d-inline-block position-relative mb-3">
                            <img src="{{ $item->photo_url }}" 
                                 alt="{{ $item->name }}" 
                                 class="modal-headmaster-photo">
                        </div>
                        <div class="bg-light rounded-pill py-1.5 px-3 d-inline-flex align-items-center gap-2 text-primary fw-semibold small border">
                            <i class="far fa-calendar-alt"></i> Periode {{ $item->period_label }}
                        </div>
                    </div>

                    <!-- Informasi Profil & Biodata Sejajar -->
                    <div class="col-md-8">
                        <h4 class="fw-bold text-dark mb-1" id="modalHeadmasterLabel{{ $item->id }}">{{ $item->name }}</h4>
                        <p class="text-primary fw-semibold mb-3">
                            Kepala SMP Negeri 2 Lemahabang (Periode {{ $item->period_label }})
                        </p>

                        <!-- Tabel Biodata Modal (Titik Dua Sejajar) -->
                        <div class="biodata-card shadow-sm mb-3">
                            <table class="biodata-table">
                                <tbody>
                                    @if($item->nip)
                                    <tr>
                                        <td class="biodata-label"><i class="fas fa-id-badge text-primary me-2"></i>NIP / NUPTK</td>
                                        <td class="biodata-colon">:</td>
                                        <td class="biodata-value">{{ $item->formatted_nip }}</td>
                                    </tr>
                                    @endif

                                    @if($item->birth_place_date)
                                    <tr>
                                        <td class="biodata-label"><i class="fas fa-calendar-day text-primary me-2"></i>Tempat, Tgl Lahir</td>
                                        <td class="biodata-colon">:</td>
                                        <td class="biodata-value">{{ $item->birth_place_date }}</td>
                                    </tr>
                                    @endif

                                    @if($item->religion)
                                    <tr>
                                        <td class="biodata-label"><i class="fas fa-mosque text-primary me-2"></i>Agama</td>
                                        <td class="biodata-colon">:</td>
                                        <td class="biodata-value">{{ $item->religion }}</td>
                                    </tr>
                                    @endif

                                    @if($item->rank_group)
                                    <tr>
                                        <td class="biodata-label"><i class="fas fa-award text-primary me-2"></i>Pangkat / Jabatan</td>
                                        <td class="biodata-colon">:</td>
                                        <td class="biodata-value">{{ $item->rank_group }}</td>
                                    </tr>
                                    @endif

                                    @if($item->address)
                                    <tr>
                                        <td class="biodata-label"><i class="fas fa-map-marker-alt text-primary me-2"></i>Alamat</td>
                                        <td class="biodata-colon">:</td>
                                        <td class="biodata-value">{{ $item->address }}</td>
                                    </tr>
                                    @endif

                                    @if($item->education)
                                    <tr>
                                        <td class="biodata-label"><i class="fas fa-graduation-cap text-primary me-2"></i>Pendidikan</td>
                                        <td class="biodata-colon">:</td>
                                        <td class="biodata-value">
                                            @if(count($item->education_list) > 0)
                                                <ul class="biodata-education-list">
                                                    @foreach($item->education_list as $edu)
                                                        <li>{{ $edu }}</li>
                                                    @endforeach
                                                </ul>
                                            @else
                                                {!! nl2br(e($item->education)) !!}
                                            @endif
                                        </td>
                                    </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>

                        <!-- Quotes Modal -->
                        @if($item->quote)
                        <div class="executive-quote-card p-3 mb-3">
                            <span class="quote-badge">
                                <i class="fas fa-quote-left text-primary"></i> Pesan & Visi
                            </span>
                            <p class="quote-text mb-0 small">
                                "{{ $item->quote }}"
                            </p>
                        </div>
                        @endif

                        <!-- Capaian / Legacy Penuh -->
                        @if($item->achievements)
                        <div class="p-3 bg-light rounded-3 border-start border-4 border-warning mb-3">
                            <div class="text-warning-emphasis small fw-bold text-uppercase mb-1" style="font-size: 11px; letter-spacing: 0.05em;">
                                <i class="fas fa-medal text-warning me-1"></i> Jejak Langkah & Capaian Unggulan:
                            </div>
                            <div class="fw-semibold text-dark small text-justify" style="line-height: 1.6;">
                                {{ $item->achievements }}
                            </div>
                        </div>
                        @endif

                        <!-- Biografi / Narasi Dedikasi Penuh -->
                        @if($item->bio)
                        <div>
                            <div class="text-muted small fw-bold text-uppercase mb-1" style="font-size: 11px; letter-spacing: 0.05em;">
                                <i class="fas fa-book-open text-primary me-1"></i> Catatan Riwayat Pengabdian:
                            </div>
                            <p class="text-muted mb-0" style="font-size: 13.5px; line-height: 1.7; text-align: justify;">
                                {{ $item->bio }}
                            </p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer bg-light border-0 py-2.5 px-4 px-md-5 d-flex justify-content-end">
                <button type="button" class="btn btn-secondary btn-sm rounded-pill px-4" data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>
@endforeach
@endsection
