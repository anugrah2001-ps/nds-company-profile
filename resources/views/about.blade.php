@extends('layouts.app')

@section('title', 'Tentang Kami - ' . \App\Models\CompanySetting::getVal('company_name', 'Nusantara Digital Solution'))

@section('content')
<!-- Header Banner -->
<section class="hero-section py-5">
    <div class="container py-4 text-center">
        <span class="badge bg-info text-dark fw-semibold px-3 py-2 rounded-pill mb-3">Profil Perusahaan</span>
        <h1 class="display-5 fw-bold mb-3">{{ \App\Models\CompanySetting::getVal('company_name', 'Nusantara Digital Solution') }}</h1>
        <p class="lead text-light opacity-75 mx-auto" style="max-width: 750px;">
            {{ \App\Models\CompanySetting::getVal('about_us') }}
        </p>
    </div>
</section>

<!-- Visi & Misi -->
<section class="py-5">
    <div class="container py-3">
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card h-100 p-4 rounded-4 shadow-sm border-0 bg-light">
                    <div class="icon-box mb-3"><i class="bi bi-eye-fill"></i></div>
                    <h4 class="fw-bold">Visi Perusahaan</h4>
                    <p class="text-muted mb-0">
                        Menjadi mitra transformasi digital dan konsultan keamanan siber terdepan di Indonesia yang menghadirkan sistem berarsitektur handal, aman, dan berkelanjutan.
                    </p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100 p-4 rounded-4 shadow-sm border-0 bg-light">
                    <div class="icon-box mb-3"><i class="bi bi-bullseye"></i></div>
                    <h4 class="fw-bold">Misi Perusahaan</h4>
                    <ul class="text-muted mb-0 ps-3">
                        <li class="mb-2">Membangun perangkat lunak kustom berstandar industri modern.</li>
                        <li class="mb-2">Menjamin keamanan aset informasi klien melalui audit siber berkala.</li>
                        <li>Memberikan dukungan infrastruktur cloud dengan ketersediaan tinggi.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Tim Engineer -->
<section class="py-5 bg-light border-top">
    <div class="container py-3">
        <div class="text-center mb-5">
            <h6 class="text-primary fw-bold text-uppercase">Tim Inti</h6>
            <h2 class="fw-bold">Engineer & Konsultan Kami</h2>
        </div>

        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="card p-4 rounded-4 shadow-sm border-0">
                    <i class="bi bi-person-circle display-3 text-primary mb-3"></i>
                    <h5 class="fw-bold mb-1">M. Anugrah Satria Usman</h5>
                    <span class="badge bg-primary-subtle text-primary mx-auto mb-2">Lead Full-Stack Engineer</span>
                    <p class="text-muted small mb-0">Spesialis arsitektur sistem Laravel, RESTful API, dan integrasi basis data.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 rounded-4 shadow-sm border-0">
                    <i class="bi bi-person-circle display-3 text-info mb-3"></i>
                    <h5 class="fw-bold mb-1">Rizky Pratama, S.Kom</h5>
                    <span class="badge bg-info-subtle text-dark mx-auto mb-2">Cybersecurity Analyst</span>
                    <p class="text-muted small mb-0">Ahli pengujian penetrasi (Pentest) dan hardening keamanan jaringan.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 rounded-4 shadow-sm border-0">
                    <i class="bi bi-person-circle display-3 text-secondary mb-3"></i>
                    <h5 class="fw-bold mb-1">Nadia Putri, M.T</h5>
                    <span class="badge bg-secondary-subtle text-dark mx-auto mb-2">Cloud & DevOps Architect</span>
                    <p class="text-muted small mb-0">Mengelola automasi server, containerization, dan high availability.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection