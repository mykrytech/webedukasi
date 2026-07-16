@extends('layouts.app')

@section('title', 'Beranda')
@section('description', 'Petualangan Si Eco - Website edukasi pengelolaan sampah untuk anak SD. Belajar memilah sampah, konsep 3R, kuis seru, dan game edukasi!')

@section('content')

{{-- BANNER (dikelola dari Admin > Banner, posisi "hero") --}}
@if ($banners->isNotEmpty())
<section class="banner-slider-section">
    <div id="heroBannerCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
        <div class="carousel-indicators">
            @foreach ($banners as $i => $banner)
                <button type="button" data-bs-target="#heroBannerCarousel" data-bs-slide-to="{{ $i }}"
                    class="{{ $i === 0 ? 'active' : '' }}"
                    aria-current="{{ $i === 0 ? 'true' : 'false' }}"
                    aria-label="Slide {{ $i + 1 }}"></button>
            @endforeach
        </div>
        <div class="carousel-inner">
            @foreach ($banners as $i => $banner)
                <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
                    <img src="{{ asset('storage/' . $banner->image) }}" class="d-block w-100 banner-slide-img" alt="{{ $banner->title }}">
                    @if ($banner->title || $banner->subtitle || ($banner->button_text && $banner->link))
                        <div class="carousel-caption banner-slide-caption">
                            @if ($banner->title)<h3>{{ $banner->title }}</h3>@endif
                            @if ($banner->subtitle)<p>{{ $banner->subtitle }}</p>@endif
                            @if ($banner->button_text && $banner->link)
                                <a href="{{ $banner->link }}" class="btn btn-eco-primary">{{ $banner->button_text }}</a>
                            @endif
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
        @if ($banners->count() > 1)
            <button class="carousel-control-prev" type="button" data-bs-target="#heroBannerCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Sebelumnya</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroBannerCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Berikutnya</span>
            </button>
        @endif
    </div>
</section>
@endif

{{-- HERO SECTION --}}
<section class="hero-section" id="top">
    <div class="hero-shapes">
        <span class="shape shape-1"></span>
        <span class="shape shape-2"></span>
        <span class="shape shape-3"></span>
    </div>

    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <span class="hero-badge"><i class="fa-solid fa-leaf"></i> Program Kerja KKN</span>
                <h1 class="hero-title">Petualangan <span>Si Eco</span></h1>
                <p class="hero-subtitle">Belajar Pengelolaan Sampah Sambil Bermain</p>
                <p class="hero-desc">
                    Ayo bergabung dengan Si Eco menjelajahi dunia sampah! Kenali jenis sampah,
                    cara memilah yang benar, konsep 3R, sampai bermain game dan quiz seru berhadiah sertifikat.
                </p>
                <div class="hero-cta">
                    <a href="{{ route('quiz.index') }}" class="btn btn-eco-primary btn-lg">
                        <i class="fa-solid fa-puzzle-piece"></i> Mulai Quiz
                    </a>
                    <a href="{{ route('belajar.index') }}" class="btn btn-eco-outline btn-lg">
                        <i class="fa-solid fa-book-open"></i> Mulai Belajar
                    </a>
                </div>
            </div>
            <div class="col-lg-6 text-center" data-aos="fade-left">
                <div class="hero-mascot floating">
                    <img src="{{ asset('assets/images/mascot-eco.png') }}"
                         alt="Maskot Si Eco"
                         onerror="this.src='https://cdn-icons-png.flaticon.com/512/2903/2903673.png'">
                </div>
            </div>
        </div>
    </div>
</section>

{{-- STATISTIK --}}
<section class="stats-section">
    <div class="container">
        <div class="row g-4">
            <div class="col-6 col-lg-3">
                <x-stat-box icon="fa-newspaper" :value="$stats['total_articles']" label="Artikel Edukasi" />
            </div>
            <div class="col-6 col-lg-3">
                <x-stat-box icon="fa-circle-play" :value="$stats['total_videos']" label="Video Edukasi" />
            </div>
            <div class="col-6 col-lg-3">
                <x-stat-box icon="fa-users" :value="$stats['total_quiz_participants']" label="Peserta Belajar" />
            </div>
            <div class="col-6 col-lg-3">
                <x-stat-box icon="fa-trophy" :value="$stats['total_quiz_taken']" label="Quiz Diselesaikan" />
            </div>
        </div>
    </div>
</section>

{{-- TENTANG WEBSITE --}}
<section class="about-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <img src="assets/img/mascot-eco.png" class="mascot-eco" alt="Anak-anak belajar tentang sampah" loading="lazy">
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <span class="section-eyebrow">Tentang Website</span>
                <h2>Yuk, Kenalan dengan <span class="text-eco-green">Petualangan Si Eco!</span></h2>
                <p>
                    Petualangan Si Eco adalah media pembelajaran digital yang dirancang khusus untuk
                    agar lebih mudah dan menyenangkan dalam mempelajari pengelolaan sampah. Dilengkapi 
                    dengan artikel bergambar, video edukasi, quiz interaktif, dan game seru, website 
                    ini merupakan bagian dari program kerja KKN untuk mewujudkan generasi muda yang 
                    peduli terhadap lingkungan.
                </p>
                <ul class="about-list">
                    <li><i class="fa-solid fa-circle-check"></i> Materi bergambar & mudah dipahami</li>
                    <li><i class="fa-solid fa-circle-check"></i> Quiz interaktif dengan sertifikat</li>
                    <li><i class="fa-solid fa-circle-check"></i> Game edukasi seru dan menantang</li>
                    <li><i class="fa-solid fa-circle-check"></i> Bisa diakses guru, orang tua & masyarakat</li>
                </ul>
                <!-- <a href="{{ route('about') }}" class="btn btn-eco-primary">Selengkapnya <i class="fa-solid fa-arrow-right"></i></a> -->
            </div>
        </div>
    </div>
</section>

{{-- JENIS SAMPAH PREVIEW --}}
<section class="waste-types-section">
    <div class="container">
        <x-section-title subtitle="Belajar Yuk!" title="4 Jenis Sampah yang Perlu Kamu Tahu" />

        <div class="row g-4">
            <div class="col-6 col-lg-3" data-aos="fade-up">
                <a href="{{ route('belajar.index', ['category' => 'organik']) }}" class="waste-type-card" style="--card-color:#22C55E">
                    <i class="fa-solid fa-apple-whole"></i>
                    <h5>Organik</h5>
                    <p>Sisa makanan, daun, ranting</p>
                </a>
            </div>
            <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                <a href="{{ route('belajar.index', ['category' => 'anorganik']) }}" class="waste-type-card" style="--card-color:#38BDF8">
                    <i class="fa-solid fa-bottle-water"></i>
                    <h5>Anorganik</h5>
                    <p>Plastik, kaca, kaleng</p>
                </a>
            </div>
            <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                <a href="{{ route('belajar.index', ['category' => 'b3']) }}" class="waste-type-card" style="--card-color:#EF4444">
                    <i class="fa-solid fa-flask"></i>
                    <h5>B3</h5>
                    <p>Baterai, obat, bahan kimia</p>
                </a>
            </div>
            <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                <a href="{{ route('belajar.index', ['category' => 'residu']) }}" class="waste-type-card" style="--card-color:#64748B">
                    <i class="fa-solid fa-trash"></i>
                    <h5>Residu</h5>
                    <p>Popok, puntung rokok</p>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ARTIKEL TERBARU --}}
@if($latestArticles->isNotEmpty())
<section class="articles-section">
    <div class="container">
        <x-section-title subtitle="Baca Yuk!" title="Artikel Edukasi Terbaru" />
        <div class="row g-4">
            @foreach($latestArticles as $article)
                <div class="col-md-6 col-lg-3">
                    <x-article-card :article="$article" />
                </div>
            @endforeach
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('belajar.index') }}" class="btn btn-eco-outline">Lihat Semua Artikel <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>
@endif

{{-- VIDEO TERBARU --}}
@if($latestVideos->isNotEmpty())
<section class="videos-section">
    <div class="container">
        <x-section-title subtitle="Tonton Yuk!" title="Video Edukasi Pilihan" />
        <div class="row g-4">
            @foreach($latestVideos as $video)
                <div class="col-md-4">
                    <x-video-card :video="$video" />
                </div>
            @endforeach
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('video.index') }}" class="btn btn-eco-outline">Lihat Semua Video <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>
@endif

{{-- CTA GAME & QUIZ --}}
<section class="cta-section">
    <div class="container">
        <div class="cta-box" data-aos="zoom-in">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <h2>Siap Jadi Eco Hero?</h2>
                    <p>Uji pengetahuanmu lewat quiz seru dan mainkan game edukasi bersama Si Eco. Dapatkan sertifikat digitalmu!</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('quiz.index') }}" class="btn btn-eco-yellow btn-lg">Main Sekarang <i class="fa-solid fa-play"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- GALERI PREVIEW --}}
@if($galleries->isNotEmpty())
<section class="gallery-preview-section">
    <div class="container">
        <x-section-title subtitle="Dokumentasi" title="Galeri Kegiatan KKN" />
        <div class="row g-3">
            @foreach($galleries as $gallery)
                <div class="col-6 col-lg-2" data-aos="zoom-in">
                    <a href="{{ route('galeri.index') }}" class="gallery-thumb">
                        <img src="{{ asset('storage/'.$gallery->image) }}" alt="{{ $gallery->title }}" loading="lazy">
                    </a>
                </div>
            @endforeach
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('galeri.index') }}" class="btn btn-eco-outline">Lihat Semua Galeri <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>
@endif

@endsection

@push('scripts')
<script>
    AOS.init({ duration: 700, once: true });
</script>
@endpush
