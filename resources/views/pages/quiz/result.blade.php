@extends('layouts.app')

@section('title', 'Hasil Quiz - ' . $quizResult->participant_name)

@section('content')
<section class="quiz-result-section">
    <div class="container">
        <div class="result-card" data-aos="zoom-in">
            <div class="result-mascot">
                <img src="{{ asset('assets/images/mascot-eco.webp') }}" alt="Si Eco" onerror="this.style.display='none'">
            </div>

            <h2>Kerja Bagus, {{ $quizResult->participant_name }}!</h2>
            <p class="text-muted">Kategori: {{ $quizResult->quizCategory->name }}</p>

            <div class="result-score-circle">
                <span class="score-number">{{ (int) $quizResult->score }}</span>
                <span class="score-label">Poin</span>
            </div>

            <div class="result-badge">
                <i class="fa-solid fa-medal"></i> {{ $quizResult->badge }}
            </div>

            <div class="row g-3 result-stats">
                <div class="col-4">
                    <div class="result-stat-box">
                        <strong>{{ $quizResult->correct_answers }}</strong>
                        <span>Benar</span>
                    </div>
                </div>
                <div class="col-4">
                    <div class="result-stat-box">
                        <strong>{{ $quizResult->wrong_answers }}</strong>
                        <span>Salah</span>
                    </div>
                </div>
                <div class="col-4">
                    <div class="result-stat-box">
                        <strong>{{ gmdate('i:s', $quizResult->time_taken) }}</strong>
                        <span>Waktu</span>
                    </div>
                </div>
            </div>

            <div class="result-actions">
                @if($quizResult->score >= 60)
                    <a href="{{ route('quiz.certificate', $quizResult) }}" class="btn btn-eco-yellow btn-lg">
                        <i class="fa-solid fa-certificate"></i> Unduh Sertifikat
                    </a>
                @endif
                <a href="{{ route('quiz.index') }}" class="btn btn-eco-outline btn-lg">
                    <i class="fa-solid fa-rotate-right"></i> Coba Quiz Lain
                </a>
            </div>
        </div>

        {{-- REVIEW JAWABAN --}}
        <div class="review-section" data-aos="fade-up">
            <h3><i class="fa-solid fa-magnifying-glass"></i> Review Jawaban & Pembahasan</h3>

            @forelse($quizResult->answers_detail ?? [] as $index => $detail)
                <div class="review-item {{ $detail['is_correct'] ? 'review-correct' : 'review-wrong' }}">
                    <div class="review-number">{{ $index + 1 }}</div>
                    <div class="review-content">
                        <p class="review-question">{{ $detail['question'] }}</p>
                        <p class="review-answer">
                            <i class="fa-solid {{ $detail['is_correct'] ? 'fa-circle-check' : 'fa-circle-xmark' }}"></i>
                            Jawabanmu: <strong>{{ $detail['chosen_answer'] ?? 'Tidak dijawab' }}</strong>
                        </p>
                        @if(!$detail['is_correct'])
                            <p class="review-correct-answer">Jawaban benar: <strong>{{ $detail['correct_answer'] }}</strong></p>
                        @endif
                        @if(!empty($detail['explanation']))
                            <div class="review-explanation">
                                <i class="fa-solid fa-lightbulb"></i> {{ $detail['explanation'] }}
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-muted">Detail jawaban untuk hasil ini tidak tersedia.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection

@push('scripts')
{{-- canvas-confetti dimuat khusus di halaman ini saja (bukan global) --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/canvas-confetti/1.9.3/confetti.browser.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        @if($quizResult->score >= 75)
            if (window.confetti) {
                window.confetti({ particleCount: 140, spread: 80, origin: { y: 0.6 } });
            }
        @endif
    });
</script>
@endpush
