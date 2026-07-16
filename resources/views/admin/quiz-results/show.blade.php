@extends('layouts.admin')

@section('title', 'Detail Hasil Quiz')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.quiz-results.index') }}">Hasil Quiz</a></li>
    <li class="breadcrumb-item active" aria-current="page">Detail</li>
@endsection

@section('content')
<div class="admin-card" style="max-width:800px">
    <a href="{{ route('admin.quiz-results.index') }}" class="text-decoration-none mb-3 d-inline-block"><i class="fa-solid fa-arrow-left"></i> Kembali</a>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-700 mb-0">{{ $quizResult->participant_name }}</h5>
            <small class="text-muted">{{ $quizResult->quizCategory->name }} &middot; {{ $quizResult->created_at->translatedFormat('d F Y, H:i') }}</small>
        </div>
        <span class="score-circle">{{ $quizResult->score }}</span>
    </div>

    <div class="row g-3 mb-4 text-center">
        <div class="col-4"><div class="admin-mini-stat"><strong>{{ $quizResult->correct_answers }}</strong><span>Benar</span></div></div>
        <div class="col-4"><div class="admin-mini-stat"><strong>{{ $quizResult->wrong_answers }}</strong><span>Salah</span></div></div>
        <div class="col-4"><div class="admin-mini-stat"><strong>{{ gmdate('i:s', $quizResult->time_taken) }}</strong><span>Waktu</span></div></div>
    </div>

    <h6 class="fw-700 mb-3">Review Jawaban</h6>
    @foreach ($quizResult->answers_detail ?? [] as $item)
        <div class="review-item {{ $item['is_correct'] ? 'correct' : 'wrong' }}">
            <p class="fw-600 mb-1">{{ $loop->iteration }}. {{ $item['question'] }}</p>
            <p class="mb-1">Jawaban peserta: <strong>{{ $item['chosen_answer'] ?? '(tidak dijawab)' }}</strong></p>
            @if (!$item['is_correct'])
                <p class="mb-1 text-success">Jawaban benar: <strong>{{ $item['correct_answer'] }}</strong></p>
            @endif
            @if (!empty($item['explanation']))
                <p class="mb-0 text-muted small"><i class="fa-solid fa-circle-info"></i> {{ $item['explanation'] }}</p>
            @endif
        </div>
    @endforeach
</div>
@endsection
