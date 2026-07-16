@extends('layouts.app')

@section('title', 'Video Edukasi')
@section('description', 'Kumpulan video edukasi seputar pengelolaan sampah untuk anak SD.')

@section('content')
<section class="page-header">
    <div class="container text-center" data-aos="fade-up">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb-eco justify-content-center">
                <li><a href="{{ route('home') }}">Beranda</a></li>
                <li class="active">Video</li>
            </ol>
        </nav>
        <h1>Video Edukasi</h1>
        <p>Belajar sambil menonton video seru tentang pengelolaan sampah!</p>
    </div>
</section>

<section class="video-section">
    <div class="container">
        <div class="row g-3 align-items-center mb-4" data-aos="fade-up">
            <div class="col-lg-8">
                <div class="filter-tabs mb-0">
                    <a href="{{ route('video.index') }}" class="filter-tab {{ !$category ? 'active' : '' }}">Semua</a>
                    @foreach($categories as $key => $label)
                        <a href="{{ route('video.index', ['category' => $key]) }}" class="filter-tab {{ $category === $key ? 'active' : '' }}">{{ $label }}</a>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-4">
                <form method="GET" action="{{ route('video.index') }}" class="search-form">
                    @if($category)
                        <input type="hidden" name="category" value="{{ $category }}">
                    @endif
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari video..." class="form-control">
                    <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
                </form>
            </div>
        </div>

        @if($videos->isEmpty())
            <x-empty-state message="Belum ada video untuk pencarian ini." icon="fa-video-slash" />
        @else
            <div class="row g-4">
                @foreach($videos as $video)
                    <div class="col-md-6 col-lg-4">
                        <x-video-card :video="$video" />
                    </div>
                @endforeach
            </div>

            <div class="d-flex justify-content-center mt-5">
                {{ $videos->links() }}
            </div>
        @endif
    </div>
</section>
@endsection
