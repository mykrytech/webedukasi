@extends('layouts.app')

@section('title', 'Cara Memilah Sampah')
@section('description', 'Panduan langkah demi langkah cara memilah sampah dengan benar.')

@section('content')
<section class="page-header">
    <div class="container text-center" data-aos="fade-up">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb-eco justify-content-center">
                <li><a href="{{ route('home') }}">Beranda</a></li>
                <li class="active">Cara Memilah</li>
            </ol>
        </nav>
        <h1>Cara Memilah Sampah</h1>
        <p>Ikuti langkah mudah ini supaya sampah di rumahmu terkelola dengan baik!</p>
    </div>
</section>

<section class="timeline-section">
    <div class="container">
        <div class="timeline-eco">
            <div class="timeline-step" data-aos="fade-up">
                <div class="timeline-number">1</div>
                <div class="timeline-content">
                    <i class="fa-solid fa-boxes-stacked"></i>
                    <h4>Siapkan Wadah Terpisah</h4>
                    <p>Sediakan minimal 3-4 tempat sampah dengan warna berbeda untuk tiap jenis sampah: organik, anorganik, B3, dan residu.</p>
                </div>
            </div>

            <div class="timeline-step" data-aos="fade-up" data-aos-delay="100">
                <div class="timeline-number">2</div>
                <div class="timeline-content">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <h4>Kenali Jenis Sampah</h4>
                    <p>Perhatikan setiap sampah sebelum dibuang. Apakah sisa makanan (organik) atau bungkus plastik (anorganik)?</p>
                </div>
            </div>

            <div class="timeline-step" data-aos="fade-up" data-aos-delay="200">
                <div class="timeline-number">3</div>
                <div class="timeline-content">
                    <i class="fa-solid fa-hand-point-right"></i>
                    <h4>Buang ke Tempat yang Tepat</h4>
                    <p>Masukkan sampah sesuai jenisnya ke tempat sampah yang telah disiapkan. Jangan sampai tertukar ya!</p>
                </div>
            </div>

            <div class="timeline-step" data-aos="fade-up" data-aos-delay="300">
                <div class="timeline-number">4</div>
                <div class="timeline-content">
                    <i class="fa-solid fa-broom"></i>
                    <h4>Bersihkan Wadah Secara Rutin</h4>
                    <p>Cuci tempat sampah organik secara berkala agar tidak menimbulkan bau dan mengundang lalat.</p>
                </div>
            </div>

            <div class="timeline-step" data-aos="fade-up" data-aos-delay="400">
                <div class="timeline-number">5</div>
                <div class="timeline-content">
                    <i class="fa-solid fa-truck"></i>
                    <h4>Setorkan ke Bank Sampah</h4>
                    <p>Sampah anorganik yang bisa didaur ulang dapat disetorkan ke bank sampah terdekat untuk ditukar menjadi tabungan.</p>
                </div>
            </div>
        </div>

        @if($articles->isNotEmpty())
            <div class="mt-5">
                <x-section-title subtitle="Selengkapnya" title="Artikel Cara Memilah Sampah" />
                <div class="row g-4">
                    @foreach($articles as $article)
                        <div class="col-md-6 col-lg-4">
                            <x-article-card :article="$article" />
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
