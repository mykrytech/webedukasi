@props(['subtitle' => '', 'title', 'center' => true])

<div class="section-title {{ $center ? 'text-center' : '' }}" data-aos="fade-up">
    @if($subtitle)
        <span class="section-eyebrow">{{ $subtitle }}</span>
    @endif
    <h2>{{ $title }}</h2>
</div>
