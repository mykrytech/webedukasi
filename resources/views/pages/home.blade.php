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
                    <img src="{{ asset('storage/' . $banner->image) }}" class="d-block w-100 banner-slide-img" alt="{{ $banner->title }}" {{ $i === 0 ? 'loading="eager" fetchpriority="high"' : 'loading="lazy"' }}>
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

{{-- 1. HERO SECTION (fullscreen) --}}
<section class="hero-section min-vh-100 d-flex align-items-center" id="top">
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
                        <i class="fa-solid fa-puzzle-piece"></i> Mulai Belajar
                    </a>
                    <a href="{{ route('belajar.index') }}" class="btn btn-eco-outline btn-lg">
                        <i class="fa-solid fa-book-open"></i> Jelajahi Materi
                    </a>
                </div>
            </div>
            <div class="col-lg-6 text-center" data-aos="fade-left">
                <div class="hero-mascot floating">
                    <img src="assets/img/mascot.webp"
                         alt="Maskot Si Eco">
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 2. TENTANG PETUALANGAN SI ECO --}}
<section class="about-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <img src="assets/img/mascot-eco.webp" class="mascot-eco" alt="Anak-anak belajar tentang sampah" loading="lazy">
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
            </div>
        </div>
    </div>
</section>

{{-- 3. FITUR UTAMA --}}
<section class="features-section">
    <div class="container">
        <x-section-title subtitle="Kenapa Si Eco?" title="Fitur Utama untuk Belajar Lebih Seru" />
        <div class="row g-4">
            <div class="col-6 col-lg-3" data-aos="fade-up">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fa-solid fa-book-open"></i></div>
                    <h5>Materi Bergambar</h5>
                    <p>Artikel & panduan memilah sampah yang mudah dipahami</p>
                </div>
            </div>
            <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                <div class="feature-card">
                    <div class="feature-icon" style="--icon-color:var(--eco-gradient-fresh)"><i class="fa-solid fa-circle-play"></i></div>
                    <h5>Video Edukasi</h5>
                    <p>Tonton video seru tentang pengelolaan sampah</p>
                </div>
            </div>
            <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                <div class="feature-card">
                    <div class="feature-icon" style="--icon-color:linear-gradient(135deg,#FACC15,#FB923C)"><i class="fa-solid fa-puzzle-piece"></i></div>
                    <h5>Quiz Berhadiah</h5>
                    <p>Uji pengetahuanmu dan dapatkan sertifikat digital</p>
                </div>
            </div>
            <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                <div class="feature-card">
                    <div class="feature-icon" style="--icon-color:linear-gradient(135deg,#38BDF8,#0284C7)"><i class="fa-solid fa-gamepad"></i></div>
                    <h5>Game Interaktif</h5>
                    <p>Belajar sambil bermain lewat game edukasi</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 4. MATERI EDUKASI: Jenis Sampah --}}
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
                <a href="{{ route('belajar.index', ['category' => 'residu']) }}" class="waste-type-card" style="--card-color:#A16207">
                    <i class="fa-solid fa-trash"></i>
                    <h5>Residu</h5>
                    <p>Popok, puntung rokok</p>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- 4b. MATERI EDUKASI: Artikel Terbaru --}}
@if($latestArticles->isNotEmpty())
<section class="articles-section">
    <div class="container">
        <x-section-title subtitle="Baca Yuk!" title="Artikel Edukasi Terbaru" />
        <div class="row g-4">
            @foreach($latestArticles as $article)
                <div class="col-md-6 col-lg-3" data-aos="fade-up">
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

{{-- 5. VIDEO EDUKASI --}}
@if($latestVideos->isNotEmpty())
<section class="videos-section">
    <div class="container">
        <x-section-title subtitle="Tonton Yuk!" title="Video Edukasi Pilihan" />
        <div class="row g-4">
            @foreach($latestVideos as $video)
                <div class="col-md-4" data-aos="fade-up">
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

{{-- 6. QUIZ EDUKASI & 7. MINI GAME --}}
<section class="teaser-section">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-6" data-aos="fade-up">
                <div class="teaser-box teaser-quiz">
                    <i class="fa-solid fa-puzzle-piece teaser-icon"></i>
                    <h3>Quiz Edukasi</h3>
                    <p>Uji seberapa jago kamu memilah sampah lewat quiz seru dan menangkan sertifikat digital!</p>
                    <a href="{{ route('quiz.index') }}" class="btn btn-eco-yellow">Mulai Quiz <i class="fa-solid fa-arrow-right"></i></a>
                    <i class="fa-solid fa-circle-question teaser-box-decor"></i>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                <div class="teaser-box teaser-game">
                    <i class="fa-solid fa-gamepad teaser-icon"></i>
                    <h3>Mini Game</h3>
                    <p>Main game tebak sampah, drag & drop, seru sambil belajar memilah sampah!</p>
                    <a href="{{ route('game.index') }}" class="btn btn-eco-primary">Main Sekarang <i class="fa-solid fa-play"></i></a>
                    <i class="fa-solid fa-dice teaser-box-decor"></i>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 8. GALERI --}}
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

{{-- 9. STATISTIK WEBSITE --}}
<section class="stats-band">
    <div class="container">
        <div class="text-center mb-4" data-aos="fade-up">
            <span class="section-eyebrow" style="color:#86efac">Angka Bicara</span>
            <h2 style="color:#fff">Statistik Petualangan Si Eco</h2>
        </div>
        <div class="row g-4">
            <div class="col-6 col-lg-3" data-aos="fade-up">
                <x-stat-box icon="fa-newspaper" :value="$stats['total_articles']" label="Artikel Edukasi" />
            </div>
            <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                <x-stat-box icon="fa-circle-play" :value="$stats['total_videos']" label="Video Edukasi" />
            </div>
            <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                <x-stat-box icon="fa-users" :value="$stats['total_quiz_participants']" label="Peserta Belajar" />
            </div>
            <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                <x-stat-box icon="fa-trophy" :value="$stats['total_quiz_taken']" label="Quiz Diselesaikan" />
            </div>
        </div>
    </div>
</section>

{{-- 10. FAQ --}}
<section class="faq-section">
    <div class="container">
        <x-section-title subtitle="Masih Bingung?" title="Pertanyaan yang Sering Ditanyakan" />
        <div class="accordion accordion-eco" id="faqAccordion" data-aos="fade-up">
            <div class="accordion-item">
                <h3 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                        Apakah Petualangan Si Eco gratis digunakan?
                    </button>
                </h3>
                <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">Ya, seluruh materi, video, quiz, dan game di Petualangan Si Eco dapat diakses gratis oleh guru, orang tua, maupun masyarakat umum.</div>
                </div>
            </div>

            <div class="accordion-item">
                <h3 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                        Bagaimana cara mendapatkan sertifikat quiz?
                    </button>
                </h3>
                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">Selesaikan salah satu kategori quiz sampai akhir, lalu sertifikat digital akan otomatis tersedia untuk diunduh pada halaman hasil quiz.</div>
                </div>
            </div>
            <div class="accordion-item">
                <h3 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                        Apakah bisa dimainkan lewat HP?
                    </button>
                </h3>
                <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">Bisa. Seluruh halaman, termasuk quiz dan game, sudah dioptimalkan untuk tampil rapi di HP, tablet, maupun laptop.</div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    AOS.init({ duration: 700, once: true });
</script>
@endpush
