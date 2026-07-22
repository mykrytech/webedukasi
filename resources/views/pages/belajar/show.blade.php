@extends('layouts.app')

@section('title', $article->title)
@section('description', Str::limit(strip_tags($article->excerpt ?? $article->content), 150))

@section('content')
<section class="article-detail-section">
    <div class="container">
        <nav aria-label="breadcrumb" data-aos="fade-up">
            <ol class="breadcrumb-eco">
                <li><a href="{{ route('home') }}">Beranda</a></li>
                <li><a href="{{ route('belajar.index') }}">Belajar</a></li>
                <li class="active">{{ Str::limit($article->title, 40) }}</li>
            </ol>
        </nav>

        <div class="row g-5">
            <div class="col-lg-8" data-aos="fade-up">
                <article class="article-content">
                    <span class="card-badge d-inline-block mb-3" style="background: {{ $article->color ?? '#22C55E' }}">
                        {{ \App\Models\Article::categoryLabels()[$article->category] ?? 'Umum' }}
                    </span>

                    <h1>{{ $article->title }}</h1>

                    <div class="article-meta">
                        <span><i class="fa-solid fa-eye"></i> {{ number_format($article->views) }} dibaca</span>
                        <span><i class="fa-solid fa-calendar"></i> {{ $article->created_at->translatedFormat('d F Y') }}</span>
                    </div>

                    <img src="{{ $article->image ? asset('storage/'.$article->image) : 'https://images.unsplash.com/photo-1532996122724-e3c354a0b15b?w=900' }}"
                         class="article-image" alt="{{ $article->title }}" loading="lazy">

                    <div class="article-body">
                        {!! nl2br(e($article->content)) !!}
                    </div>

                    @if($article->examples)
                        <div class="info-panel info-panel-blue">
                            <h5><i class="fa-solid fa-lightbulb"></i> Contoh</h5>
                            <div>{!! nl2br(e($article->examples)) !!}</div>
                        </div>
                    @endif

                    @if($article->processing_method)
                        <div class="info-panel info-panel-green">
                            <h5><i class="fa-solid fa-recycle"></i> Cara Pengolahan</h5>
                            <div>{!! nl2br(e($article->processing_method)) !!}</div>
                        </div>
                    @endif
                </article>

                <div class="article-nav-cta">
                    <a href="{{ route('quiz.index') }}" class="btn btn-eco-primary">
                        <i class="fa-solid fa-puzzle-piece"></i> Uji Pemahamanmu Lewat Quiz
                    </a>
                </div>
            </div>

            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                <div class="sidebar-box">
                    <h5>Materi Lainnya</h5>
                    @forelse($relatedArticles as $related)
                        <a href="{{ route('belajar.show', $related) }}" class="sidebar-article-item">
                            <img src="{{ $related->image ? asset('storage/'.$related->image) : 'https://images.unsplash.com/photo-1532996122724-e3c354a0b15b?w=200' }}" alt="{{ $related->title }}" loading="lazy">
                            <span>{{ Str::limit($related->title, 50) }}</span>
                        </a>
                    @empty
                        <p class="text-muted small">Belum ada materi terkait.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
