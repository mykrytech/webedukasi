@extends('layouts.app')

@section('title', 'Belajar Jenis Sampah')
@section('description', 'Pelajari jenis-jenis sampah organik, anorganik, B3, dan residu beserta cara pengolahannya.')

@section('content')
<section class="page-header">
    <div class="container text-center" data-aos="fade-up">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb-eco justify-content-center">
                <li><a href="{{ route('home') }}">Beranda</a></li>
                <li class="active">Belajar</li>
            </ol>
        </nav>
        <h1>Belajar Jenis Sampah</h1>
        <p>Yuk kenali jenis-jenis sampah di sekitar kita dan cara mengolahnya!</p>
    </div>
</section>

<section class="belajar-section">
    <div class="container">
        {{--
            Filter kategori & pencarian sebelumnya memuat ulang seluruh halaman
            (query string + full page reload). Sekarang ditangani komponen Livewire
            di bawah ini sehingga hasil filter/pencarian langsung tampil tanpa refresh.
        --}}
        <livewire:article-list />
    </div>
</section>
@endsection
