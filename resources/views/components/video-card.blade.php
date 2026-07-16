@props(['video'])

<a href="{{ route('video.show', $video) }}" class="card-eco video-card" data-aos="fade-up">
    <div class="card-eco-image">
        <img src="{{ $video->thumbnail_url }}" alt="{{ $video->title }}" loading="lazy">
        <span class="play-overlay"><i class="fa-solid fa-play"></i></span>
    </div>
    <div class="card-eco-body">
        <h5>{{ Str::limit($video->title, 60) }}</h5>
        <p class="text-muted small"><i class="fa-solid fa-eye"></i> {{ number_format($video->views) }} tayangan</p>
    </div>
</a>
