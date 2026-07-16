@props(['article'])

@php
    $colors = [
        'organik' => '#22C55E',
        'anorganik' => '#38BDF8',
        'b3' => '#EF4444',
        'residu' => '#64748B',
        '3r' => '#FACC15',
        'cara_memilah' => '#38BDF8',
        'umum' => '#22C55E',
    ];
    $color = $article->color ?? $colors[$article->category] ?? '#22C55E';
@endphp

<a href="{{ route('belajar.show', $article) }}" class="card-eco article-card" data-aos="fade-up">
    <div class="card-eco-image">
        <img src="{{ $article->image ? asset('storage/'.$article->image) : 'https://images.unsplash.com/photo-1532996122724-e3c354a0b15b?w=600' }}" alt="{{ $article->title }}" loading="lazy">
        <span class="card-badge" style="background: {{ $color }}">
            {{ \App\Models\Article::categoryLabels()[$article->category] ?? 'Umum' }}
        </span>
    </div>
    <div class="card-eco-body">
        <h5>{{ $article->title }}</h5>
        <p>{{ Str::limit(strip_tags($article->excerpt ?? $article->content), 90) }}</p>
        <span class="card-link">Baca Selengkapnya <i class="fa-solid fa-arrow-right"></i></span>
    </div>
</a>
