@extends('layouts.app')

@section('title', 'Tentang Desa')
@section('description', 'Profil singkat desa dan program kerja KKN Petualangan Si Eco.')

@section('content')
<section class="page-header">
    <div class="container text-center" data-aos="fade-up">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb-eco justify-content-center">
                <li><a href="{{ route('home') }}">Beranda</a></li>
                <li class="active">Tentang Desa</li>
            </ol>
        </nav>
        <h1>Tentang Desa</h1>
        <p>Mengenal lebih dekat desa tempat program edukasi ini dijalankan</p>
    </div>
</section>

<section class="about-village-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <img src="{{ isset($village['village_photo']) ? asset('storage/'.$village['village_photo']) : 'https://images.unsplash.com/photo-1500076656116-558758c991c1?w=700' }}"
                     class="img-rounded-eco" alt="Foto Desa" loading="lazy">
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <h2>{{ $village['village_name'] ?? 'Profil Desa' }}</h2>
                <p>{!! nl2br(e($village['village_profile'] ?? 'Desa ini merupakan lokasi pelaksanaan program Kuliah Kerja Nyata (KKN) yang berfokus pada edukasi pengelolaan sampah berbasis digital bagi generasi muda.')) !!}</p>

                <div class="row g-3 mt-3">
                    <div class="col-6">
                        <div class="info-box">
                            <i class="fa-solid fa-users"></i>
                            <div>
                                <strong>{{ $village['village_population'] ?? '-' }}</strong>
                                <span>Jumlah Penduduk</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="info-box">
                            <i class="fa-solid fa-map-location-dot"></i>
                            <div>
                                <strong>{{ $village['village_area'] ?? '-' }}</strong>
                                <span>Luas Wilayah</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="kkn-program-section">
    <div class="container">
        <x-section-title subtitle="Program Kerja" title="Petualangan Si Eco untuk Desa" />
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up">
                <div class="program-card">
                    <i class="fa-solid fa-chalkboard-user"></i>
                    <h5>Sosialisasi ke Sekolah</h5>
                    <p>Edukasi langsung tentang pentingnya memilah sampah.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="program-card">
                    <i class="fa-solid fa-laptop"></i>
                    <h5>Website Edukasi Digital</h5>
                    <p>Media belajar interaktif berbasis web yang dapat diakses kapan saja, di mana saja.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="program-card">
                    <i class="fa-solid fa-recycle"></i>
                    <h5>Praktik Pengelolaan Sampah</h5>
                    <p>Pendampingan praktik langsung pemilahan dan pengolahan sampah di lingkungan desa.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
