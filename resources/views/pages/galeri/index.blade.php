@extends('layouts.app')

@section('title', 'Galeri Kegiatan')
@section('description', 'Dokumentasi kegiatan KKN pengelolaan sampah di desa.')

@section('content')
<section class="page-hero py-5">
    <div class="container text-center" data-aos="fade-down">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb-eco justify-content-center">
                <li><a href="{{ route('home') }}">Beranda</a></li>
                <li class="active">Galeri</li>
            </ol>
        </nav>
        <span class="badge-eco mb-2"><i class="fa-solid fa-images"></i> Galeri</span>
        <h1 class="fw-800">Galeri Kegiatan</h1>
        <p class="text-muted">Dokumentasi keseruan kegiatan edukasi pengelolaan sampah</p>
    </div>
</section>

<section class="py-4">
    <div class="container">
        <div class="filter-chips mb-4 text-center" data-aos="fade-up">
            <a href="{{ route('galeri.index') }}" class="chip {{ !$category ? 'active' : '' }}">Semua</a>
            @foreach ($categories as $key => $label)
                <a href="{{ route('galeri.index', ['category' => $key]) }}" class="chip {{ $category === $key ? 'active' : '' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        @if ($galleries->isEmpty())
            <x-empty-state message="Belum ada foto galeri untuk kategori ini." icon="fa-camera-retro" />
        @else
            <div class="row g-4">
                @foreach ($galleries as $index => $item)
                    <div class="col-6 col-md-4 col-lg-3" data-aos="zoom-in" data-aos-delay="{{ ($index % 4) * 50 }}">
                        <div class="gallery-card" data-bs-toggle="modal" data-bs-target="#galleryModal{{ $item->id }}">
                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}" loading="lazy">
                            <div class="gallery-overlay">
                                <i class="fa-solid fa-magnifying-glass-plus"></i>
                                <span>{{ $item->title }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="modal fade" id="galleryModal{{ $item->id }}" tabindex="-1">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title fw-700">{{ $item->title }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}" class="img-fluid" loading="lazy">
                                <div class="modal-body">
                                    @if ($item->description)
                                        <p>{{ $item->description }}</p>
                                    @endif
                                    @if ($item->event_date)
                                        <small class="text-muted"><i class="fa-solid fa-calendar"></i> {{ $item->event_date->translatedFormat('d F Y') }}</small>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-5">
                {{ $galleries->links() }}
            </div>
        @endif
    </div>
</section>
@endsection
