@extends('layouts.app')

@section('title', $game->name)

@section('content')
<section class="game-play-section" id="dragDropGame"
         data-config='@json($game->config ?? [])'
         data-score-url="{{ route('game.score', $game) }}">

    <div class="container">
        <nav aria-label="breadcrumb" data-aos="fade-up">
            <ol class="breadcrumb-eco">
                <li><a href="{{ route('home') }}">Beranda</a></li>
                <li><a href="{{ route('game.index') }}">Game</a></li>
                <li class="active">{{ $game->name }}</li>
            </ol>
        </nav>

        <div class="game-header" data-aos="fade-up">
            <h1>{{ $game->name }}</h1>
            <p>{{ $game->description }}</p>
        </div>

        {{-- Form nama peserta sebelum main --}}
        <div id="ddStartCard" class="quiz-start-card">
            <div class="quiz-start-mascot">
                <img src="{{ asset('assets/images/mascot-eco.webp') }}" alt="Si Eco" onerror="this.style.display='none'">
            </div>
            <h3>Siap Bermain?</h3>
            <p>Seret gambar sampah ke tempat sampah yang benar sebelum waktu habis!</p>
            <form id="ddStartForm">
                <div class="mb-3">
                    <label class="form-label">Nama Kamu</label>
                    <input type="text" id="ddParticipantName" class="form-control" placeholder="Tulis namamu di sini" required>
                </div>
                <button type="submit" class="btn btn-eco-primary btn-lg w-100">
                    <i class="fa-solid fa-play"></i> Mulai Bermain
                </button>
            </form>
        </div>

        <div id="ddGameArea" class="d-none">
            <div class="game-stat-bar">
                <span><i class="fa-solid fa-star"></i> Skor: <strong id="ddScore">0</strong></span>
                <span><i class="fa-solid fa-clock"></i> Waktu: <strong id="ddTimer">60</strong>s</span>
                <span><i class="fa-solid fa-heart"></i> Nyawa: <strong id="ddLives">3</strong></span>
            </div>

            <div class="drag-drop-board">
                <div class="drag-items" id="ddDragItems">
                    {{-- Item sampah yang bisa diseret, di-render oleh game-drag-drop.js --}}
                </div>

                <div class="drop-zones" id="ddDropZones">
                    <div class="drop-zone" data-category="organik" style="--zone-color:#22C55E">
                        <i class="fa-solid fa-trash-can"></i>
                        <span>Organik</span>
                    </div>
                    <div class="drop-zone" data-category="anorganik" style="--zone-color:#38BDF8">
                        <i class="fa-solid fa-trash-can"></i>
                        <span>Anorganik</span>
                    </div>
                    <div class="drop-zone" data-category="b3" style="--zone-color:#EF4444">
                        <i class="fa-solid fa-trash-can"></i>
                        <span>B3</span>
                    </div>
                    <div class="drop-zone" data-category="residu" style="--zone-color:#A16207">
                        <i class="fa-solid fa-trash-can"></i>
                        <span>Residu</span>
                    </div>
                </div>
            </div>
        </div>

        <div id="ddResultCard" class="quiz-start-card d-none">
            <h3>Permainan Selesai!</h3>
            <p>Skor akhir kamu:</p>
            <div class="result-score-circle">
                <span class="score-number" id="ddFinalScore">0</span>
                <span class="score-label">Poin</span>
            </div>
            <p id="ddRankText" class="text-muted"></p>
            <div class="result-actions">
                <button class="btn btn-eco-primary" id="ddPlayAgain"><i class="fa-solid fa-rotate-right"></i> Main Lagi</button>
                <a href="{{ route('game.index') }}" class="btn btn-eco-outline">Game Lainnya</a>
            </div>
        </div>
    </div>
</section>

{{-- Audio efek --}}
<audio id="sfxCorrect" src="{{ asset('assets/sfx/correct.mp3') }}" preload="auto"></audio>
<audio id="sfxWrong" src="{{ asset('assets/sfx/wrong.mp3') }}" preload="auto"></audio>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/canvas-confetti/1.9.3/confetti.browser.min.js"></script>
<script src="{{ asset('assets/js/game-drag-drop.js') }}"></script>
@endpush
