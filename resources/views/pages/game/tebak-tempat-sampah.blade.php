@extends('layouts.app')

@section('title', $game->name)

@section('content')
<section class="game-play-section" id="tebakGame"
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

        <div class="row g-4 justify-content-center">
            <div class="col-lg-8">
                <div class="card-eco p-4 text-center" data-aos="zoom-in">
                    <div class="d-flex justify-content-between mb-3">
                        <div class="game-stat">
                            <i class="fa-solid fa-star text-warning"></i>
                            Skor: <span id="scoreLabel">0</span>
                        </div>
                        <div class="game-stat">
                            <i class="fa-solid fa-layer-group text-primary"></i>
                            Soal: <span id="questionCounter">1</span> / <span id="totalQuestions">10</span>
                        </div>
                    </div>

                    <div id="tebakStartScreen">
                        <img src="{{ asset('assets/images/mascot-eco-thinking.png') }}" alt="Si Eco" class="img-fluid mb-3" style="max-height:180px" onerror="this.style.display='none'">
                        <h4 class="fw-700 mb-3">Tebak, sampah ini masuk tempat sampah warna apa?</h4>
                        <form id="tebakStartForm">
                            <input type="text" id="tebakPlayerName" class="form-control form-control-lg text-center mb-3 mx-auto" style="max-width:320px" placeholder="Masukkan nama kamu" maxlength="255" required>
                            <button type="submit" class="btn btn-eco-primary btn-lg">
                                <i class="fa-solid fa-play"></i> Mulai Bermain
                            </button>
                        </form>
                    </div>

                    <div id="tebakGameScreen" class="d-none">
                        <div class="tebak-item-box mb-4">
                            <div id="tebakItemImage" class="tebak-item-image"></div>
                            <h3 id="tebakItemName" class="fw-700 mt-3"></h3>
                        </div>

                        <div class="row g-3" id="tebakBinOptions"></div>
                    </div>

                    <div id="tebakResultScreen" class="d-none">
                        <i class="fa-solid fa-trophy text-warning display-1 mb-3"></i>
                        <h3 class="fw-800">Permainan Selesai!</h3>
                        <p class="fs-5">Skor Akhir Kamu: <strong id="tebakFinalScore">0</strong></p>
                        <div class="mt-3">
                            <button class="btn btn-eco-primary btn-lg me-2" id="btnRestartTebak">
                                <i class="fa-solid fa-rotate-right"></i> Main Lagi
                            </button>
                            <a href="{{ route('game.index') }}" class="btn btn-eco-outline btn-lg">
                                <i class="fa-solid fa-arrow-left"></i> Game Lain
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card-eco p-4" data-aos="fade-left">
                    <h5 class="fw-700 mb-3"><i class="fa-solid fa-ranking-star text-warning"></i> Papan Skor Tertinggi</h5>
                    @forelse ($topScores as $index => $top)
                        <div class="d-flex align-items-center justify-content-between py-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                            <div class="d-flex align-items-center gap-2">
                                <span class="rank-badge rank-{{ $index + 1 }}">{{ $index + 1 }}</span>
                                <span>{{ $top->participant_name }}</span>
                            </div>
                            <strong>{{ $top->score }}</strong>
                        </div>
                    @empty
                        <p class="text-muted mb-0">Belum ada skor. Jadilah yang pertama!</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>

<audio id="sfxCorrect" src="{{ asset('assets/sfx/correct.mp3') }}" preload="auto"></audio>
<audio id="sfxWrong" src="{{ asset('assets/sfx/wrong.mp3') }}" preload="auto"></audio>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/canvas-confetti/1.9.3/confetti.browser.min.js"></script>
<script src="{{ asset('assets/js/game-tebak-tempat-sampah.js') }}"></script>
@endpush
