@extends('layouts.app')

@section('title', 'Quiz Edukasi')
@section('description', 'Uji pengetahuanmu tentang pengelolaan sampah lewat quiz seru dan dapatkan sertifikat digital.')

@section('content')
<section class="page-header">
    <div class="container text-center" data-aos="fade-up">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb-eco justify-content-center">
                <li><a href="{{ route('home') }}">Beranda</a></li>
                <li class="active">Quiz</li>
            </ol>
        </nav>
        <span class="badge-eco mb-2"><i class="fa-solid fa-puzzle-piece"></i> Quiz Edukasi</span>
        <h1>Pilih Kategori Quiz</h1>
        <p>Uji pengetahuanmu seputar pengelolaan sampah dan kumpulkan sertifikat digital!</p>
    </div>
</section>

<section class="quiz-section">
    <div class="container">
        @if($categories->isEmpty())
            <x-empty-state message="Belum ada kategori quiz yang tersedia." icon="fa-puzzle-piece" />
        @else
            <div class="row g-4">
                @foreach($categories as $category)
                    <div class="col-md-6 col-lg-4" data-aos="fade-up">
                        <div class="quiz-category-card" style="--card-color: {{ $category->color ?? '#22C55E' }}">
                            <div class="quiz-category-icon">
                                <i class="fa-solid {{ $category->icon ?? 'fa-puzzle-piece' }}"></i>
                            </div>
                            <h5>{{ $category->name }}</h5>
                            <p>{{ $category->description ?? 'Uji pemahamanmu pada kategori ini.' }}</p>
                            <ul class="quiz-info-list">
                                <li><i class="fa-solid fa-circle-question"></i> {{ $category->questions_count }} Soal</li>
                                @if($category->time_limit)
                                    <li><i class="fa-solid fa-clock"></i> {{ $category->time_limit }} Menit</li>
                                @endif
                            </ul>
                            @if($category->questions_count > 0)
                                <a href="{{ route('quiz.start', $category) }}" class="btn btn-eco-primary w-100">
                                    <i class="fa-solid fa-play"></i> Mulai Quiz
                                </a>
                            @else
                                <button class="btn btn-eco-outline w-100" disabled>Belum Ada Soal</button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
