<nav class="navbar navbar-expand-lg navbar-eco sticky-top" id="mainNavbar" aria-label="Navigasi utama">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            @php $siteLogo = \App\Models\Setting::get('site_logo'); @endphp
            <span>{{ \App\Models\Setting::get('site_name', 'Petualangan Si Eco') }}</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-controls="navMenu" aria-expanded="false" aria-label="Buka menu navigasi">
            <i class="fa-solid fa-bars"></i>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <button type="button" class="nav-close-btn d-lg-none" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-controls="navMenu" aria-label="Tutup menu navigasi">
                <i class="fa-solid fa-xmark"></i>
            </button>
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}" {{ request()->routeIs('home') ? 'aria-current=page' : '' }}>
                        <i class="fa-solid fa-house"></i> Beranda
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->routeIs('belajar.*') ? 'active' : '' }}" href="#" data-bs-toggle="dropdown" role="button" aria-expanded="false">
                        <i class="fa-solid fa-book-open"></i> Belajar
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('belajar.index') }}">Jenis Sampah</a></li>
                        <li><a class="dropdown-item" href="{{ route('belajar.cara-memilah') }}">Cara Memilah</a></li>
                        <li><a class="dropdown-item" href="{{ route('belajar.3r') }}">Konsep 3R</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('video.*') ? 'active' : '' }}" href="{{ route('video.index') }}" {{ request()->routeIs('video.*') ? 'aria-current=page' : '' }}>
                        <i class="fa-solid fa-circle-play"></i> Video
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('quiz.*') ? 'active' : '' }}" href="{{ route('quiz.index') }}" {{ request()->routeIs('quiz.*') ? 'aria-current=page' : '' }}>
                        <i class="fa-solid fa-puzzle-piece"></i> Quiz
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('game.*') ? 'active' : '' }}" href="{{ route('game.index') }}" {{ request()->routeIs('game.*') ? 'aria-current=page' : '' }}>
                        <i class="fa-solid fa-gamepad"></i> Game
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('galeri.*') ? 'active' : '' }}" href="{{ route('galeri.index') }}" {{ request()->routeIs('galeri.*') ? 'aria-current=page' : '' }}>
                        <i class="fa-solid fa-images"></i> Galeri
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('kontak.*') ? 'active' : '' }}" href="{{ route('kontak.index') }}" {{ request()->routeIs('kontak.*') ? 'aria-current=page' : '' }}>
                        <i class="fa-solid fa-envelope"></i> Kontak
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<div class="nav-backdrop d-lg-none" id="navBackdrop"></div>
