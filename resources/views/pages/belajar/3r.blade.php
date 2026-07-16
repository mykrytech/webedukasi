@extends('layouts.app')

@section('title', 'Konsep 3R: Reduce, Reuse, Recycle')
@section('description', 'Pelajari konsep 3R (Reduce, Reuse, Recycle) untuk mengelola sampah dengan bijak.')

@section('content')
<section class="page-header">
    <div class="container text-center" data-aos="fade-up">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb-eco justify-content-center">
                <li><a href="{{ route('home') }}">Beranda</a></li>
                <li class="active">Konsep 3R</li>
            </ol>
        </nav>
        <h1>Konsep 3R</h1>
        <p>Reduce, Reuse, Recycle — 3 Langkah Mudah Selamatkan Bumi!</p>
    </div>
</section>

<section class="threeR-section">
    <div class="container">
        <div class="row g-4 mb-5">
            <div class="col-md-4" data-aos="fade-up">
                <div class="threeR-card" style="--r-color:#22C55E">
                    <div class="threeR-icon"><i class="fa-solid fa-hand"></i></div>
                    <h3>Reduce</h3>
                    <p>Mengurangi penggunaan barang yang berpotensi menjadi sampah, misalnya membawa botol minum sendiri.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="threeR-card" style="--r-color:#38BDF8">
                    <div class="threeR-icon"><i class="fa-solid fa-rotate"></i></div>
                    <h3>Reuse</h3>
                    <p>Menggunakan kembali barang bekas untuk fungsi yang sama atau fungsi lain, misalnya botol bekas jadi pot bunga.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="threeR-card" style="--r-color:#FACC15">
                    <div class="threeR-icon"><i class="fa-solid fa-recycle"></i></div>
                    <h3>Recycle</h3>
                    <p>Mendaur ulang sampah menjadi barang baru yang bermanfaat, misalnya plastik menjadi biji plastik.</p>
                </div>
            </div>
        </div>

        @if($articles->isNotEmpty())
            <x-section-title subtitle="Selengkapnya" title="Artikel Konsep 3R" />
            <div class="row g-4">
                @foreach($articles as $article)
                    <div class="col-md-6 col-lg-4">
                        <x-article-card :article="$article" />
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
