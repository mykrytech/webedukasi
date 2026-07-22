@extends('layouts.app')

@section('title', $video->title)
@section('description', Str::limit(strip_tags($video->description ?? $video->title), 150))

@section('content')
<section class="video-detail-section">
    <div class="container">
        <nav aria-label="breadcrumb" data-aos="fade-up">
            <ol class="breadcrumb-eco">
                <li><a href="{{ route('home') }}">Beranda</a></li>
                <li><a href="{{ route('video.index') }}">Video</a></li>
                <li class="active">{{ Str::limit($video->title, 40) }}</li>
            </ol>
        </nav>

        <div class="row g-5">
            <div class="col-lg-8" data-aos="fade-up">
                <div class="video-embed-wrapper">
                    <iframe src="{{ $video->embed_url }}" title="{{ $video->title }}" allowfullscreen loading="lazy"></iframe>
                </div>

                <h1 class="mt-4">{{ $video->title }}</h1>
                <div class="article-meta">
                    <span><i class="fa-solid fa-eye"></i> {{ number_format($video->views) }} tayangan</span>
                    <span><i class="fa-solid fa-calendar"></i> {{ $video->created_at->translatedFormat('d F Y') }}</span>
                </div>

                @if($video->description)
                    <div class="article-body mt-3">
                        {!! nl2br(e($video->description)) !!}
                    </div>
                @endif
            </div>

            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                <div class="sidebar-box">
                    <h5>Video Lainnya</h5>
                    @forelse($relatedVideos as $related)
                        <a href="{{ route('video.show', $related) }}" class="sidebar-article-item">
                            <img src="{{ $related->thumbnail_url }}" alt="{{ $related->title }}" loading="lazy">
                            <span>{{ Str::limit($related->title, 50) }}</span>
                        </a>
                    @empty
                        <p class="text-muted small">Belum ada video terkait.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
