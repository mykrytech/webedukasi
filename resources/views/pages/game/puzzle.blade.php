@extends('layouts.app')

@section('title', $game->name)

@section('content')
<section class="game-play-section" id="puzzleGame"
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

        <div id="pzStartCard" class="quiz-start-card">
            <div class="quiz-start-mascot">
                <img src="{{ asset('assets/images/mascot-eco.webp') }}" alt="Si Eco" onerror="this.style.display='none'">
            </div>
            <h3>Susun Puzzlenya!</h3>
            <p>Seret potongan gambar ke posisi yang tepat untuk menyusun gambar utuh.</p>
            <form id="pzStartForm">
                <div class="mb-3">
                    <label class="form-label">Nama Kamu</label>
                    <input type="text" id="pzParticipantName" class="form-control" placeholder="Tulis namamu di sini" required>
                </div>
                <button type="submit" class="btn btn-eco-primary btn-lg w-100">
                    <i class="fa-solid fa-play"></i> Mulai Bermain
                </button>
            </form>
        </div>

        <div id="pzGameArea" class="d-none">
            <div class="game-stat-bar">
                <span><i class="fa-solid fa-puzzle-piece"></i> Potongan Benar: <strong id="pzCorrectCount">0</strong>/<span id="pzTotalCount">0</span></span>
                <span><i class="fa-solid fa-clock"></i> Waktu: <strong id="pzTimer">00:00</strong></span>
            </div>

            <div class="puzzle-board">
                <div class="puzzle-target" id="puzzleTarget">
                    {{-- Slot puzzle target di-render oleh game-puzzle.js --}}
                </div>
                <div class="puzzle-pieces" id="puzzlePieces">
                    {{-- Potongan puzzle di-render oleh game-puzzle.js --}}
                </div>
            </div>
        </div>

        <div id="pzResultCard" class="quiz-start-card d-none">
            <div class="win-animation" id="pzWinAnimation">🎉</div>
            <h3>Puzzle Selesai!</h3>
            <p>Waktu penyelesaian: <strong id="pzFinalTime">00:00</strong></p>
            <div class="result-actions">
                <button class="btn btn-eco-primary" id="pzPlayAgain"><i class="fa-solid fa-rotate-right"></i> Main Lagi</button>
                <a href="{{ route('game.index') }}" class="btn btn-eco-outline">Game Lainnya</a>
            </div>
        </div>
    </div>
</section>

<audio id="sfxCorrect" src="{{ asset('assets/sfx/correct.mp3') }}" preload="auto"></audio>
<audio id="sfxWrong" src="{{ asset('assets/sfx/wrong.mp3') }}" preload="auto"></audio>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/canvas-confetti/1.9.3/confetti.browser.min.js"></script>
<script src="{{ asset('assets/js/game-puzzle.js') }}"></script>
@endpush
