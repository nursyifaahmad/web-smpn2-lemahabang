@extends('layouts.app')

@section('title', 'Profil Kepala Sekolah - SMPN 2 Lemahabang')

@section('content')
@include('partials.breadcrumb', ['title' => 'Profil Kepala Sekolah', 'subtitle' => 'Kepala Sekolah'])

<div class="container-xxl py-5">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5 text-center wow fadeInUp" data-wow-delay="0.1s">
                <div class="p-3 bg-light rounded-4 shadow-sm d-inline-block">
                    <img src="{{ asset($profile->headmaster_photo ?? 'assets/img/avatar-1.png') }}" class="img-fluid rounded-4 shadow" alt="Kepala Sekolah" style="max-height: 420px; object-fit: cover;">
                </div>
                <h4 class="fw-bold mt-4 mb-1 text-dark">{{ $profile->headmaster_name ?? 'Teti Kusmiyati, S.Pd., M.M.' }}</h4>
                <p class="text-primary fw-semibold">Kepala SMPN 2 Lemahabang</p>
            </div>
            <div class="col-lg-7 wow fadeInUp" data-wow-delay="0.3s">
                <div class="d-inline-block rounded-pill bg-primary text-white py-1 px-3 mb-3 fw-bold">Biografi</div>
                <h2 class="display-6 fw-bold mb-4">Biodata Kepala Sekolah</h2>
                
                <div class="bg-light rounded-4 p-4 shadow-sm border-start border-5 border-primary mb-4">
                    <table class="table table-borderless mb-0">
                        <tbody>
                            <tr>
                                <th style="width: 220px;" class="text-muted"><i class="fas fa-user me-2 text-primary"></i> Nama Lengkap</th>
                                <td class="fw-bold text-dark">: {{ $profile->headmaster_name ?? 'Teti Kusmiyati, S.Pd., M.M.' }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted"><i class="fas fa-calendar-alt me-2 text-primary"></i> Tempat, Tgl Lahir</th>
                                <td class="text-dark">: Cirebon, 4 November 1970</td>
                            </tr>
                            <tr>
                                <th class="text-muted"><i class="fas fa-map-marker-alt me-2 text-primary"></i> Alamat Domisili</th>
                                <td class="text-dark">: Karangsembung, Kabupaten Cirebon</td>
                            </tr>
                            <tr>
                                <th class="text-muted"><i class="fas fa-star-and-crescent me-2 text-primary"></i> Agama</th>
                                <td class="text-dark">: Islam</td>
                            </tr>
                            <tr>
                                <th class="text-muted"><i class="fas fa-id-badge me-2 text-primary"></i> Jabatan</th>
                                <td class="text-dark">: Kepala Sekolah</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                    <h5 class="fw-bold text-primary mb-3"><i class="fas fa-graduation-cap me-2"></i> Riwayat Pendidikan Formal</h5>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item px-0 py-2"><i class="fas fa-check text-success me-2"></i> Sekolah Dasar (SD) - Lulus Tahun 1983</li>
                        <li class="list-group-item px-0 py-2"><i class="fas fa-check text-success me-2"></i> Sekolah Menengah Pertama (SMP) - Lulus Tahun 1986</li>
                        <li class="list-group-item px-0 py-2"><i class="fas fa-check text-success me-2"></i> Sekolah Menengah Atas (SMA) - Lulus Tahun 1989</li>
                        <li class="list-group-item px-0 py-2"><i class="fas fa-check text-success me-2"></i> Strata 1 (S1) - Sarjana Pendidikan (S.Pd.)</li>
                        <li class="list-group-item px-0 py-2"><i class="fas fa-check text-success me-2"></i> Magister Manajemen (S2) - Magister Manajemen Pendidikan (M.M.)</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
