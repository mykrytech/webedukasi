@extends('layouts.app')

@section('title', 'Game Edukasi')
@section('description', 'Mainkan game edukasi seru seputar pengelolaan sampah: drag & drop, puzzle, dan tebak tempat sampah.')

@section('content')
<section class="page-header">
    <div class="container text-center" data-aos="fade-up">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb-eco justify-content-center">
                <li><a href="{{ route('home') }}">Beranda</a></li>
                <li class="active">Game</li>
            </ol>
        </nav>
        <h1>Game Edukasi</h1>
        <p>Belajar jadi lebih seru dengan bermain game bersama Si Eco!</p>
    </div>
</section>

<section class="game-section">
    <div class="container">
        @forelse($games as $type => $group)
            <div class="game-type-group mb-5">
                <h4 class="game-type-title">
                    @switch($type)
                        @case('drag_drop') <i class="fa-solid fa-hand-pointer"></i> Drag & Drop Sampah @break
                        @case('puzzle') <i class="fa-solid fa-puzzle-piece"></i> Puzzle Gambar @break
                        @default <i class="fa-solid fa-trash-can"></i> Tebak Tempat Sampah
                    @endswitch
                </h4>
                <div class="row g-4">
                    @foreach($group as $game)
                        <div class="col-md-6 col-lg-4" data-aos="fade-up">
                            <a href="{{ route('game.show', $game) }}" class="card-eco game-card">
                                <div class="card-eco-image">
                                    <img src="{{ $game->thumbnail ? asset('storage/'.$game->thumbnail) : 'https://images.unsplash.com/photo-1611270629569-8b357cb88da9?w=600' }}" alt="{{ $game->name }}" loading="lazy">
                                    <span class="play-overlay"><i class="fa-solid fa-gamepad"></i></span>
                                </div>
                                <div class="card-eco-body">
                                    <h5>{{ $game->name }}</h5>
                                    <p>{{ Str::limit($game->description, 80) }}</p>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <x-empty-state message="Belum ada game yang tersedia." icon="fa-gamepad" />
        @endforelse
    </div>
</section>
@endsection
