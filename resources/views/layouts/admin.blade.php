<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Admin Petualangan Si Eco</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.14.0/sweetalert2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">

    @livewireStyles

    @stack('styles')
</head>
<body>
<a href="#admin-main-content" class="skip-to-content">Langsung ke konten utama</a>
<div class="admin-wrapper">

    <aside class="admin-sidebar" id="adminSidebar" aria-label="Navigasi admin">
        <div class="sidebar-brand">
            <img src="{{ asset('assets/images/mascot-eco.png') }}" alt="Si Eco" onerror="this.style.display='none'">
            <span>Si Eco <small>Admin</small></span>
        </div>

        <nav class="sidebar-nav" aria-label="Menu admin">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-gauge-high"></i> Dashboard
            </a>

            <p class="nav-label">Konten Edukasi</p>
            <a href="{{ route('admin.articles.index') }}" class="{{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">
                <i class="fa-solid fa-newspaper"></i> Artikel
            </a>
            <a href="{{ route('admin.videos.index') }}" class="{{ request()->routeIs('admin.videos.*') ? 'active' : '' }}">
                <i class="fa-brands fa-youtube"></i> Video
            </a>

            <p class="nav-label">Quiz</p>
            <a href="{{ route('admin.quiz-categories.index') }}" class="{{ request()->routeIs('admin.quiz-categories.*') ? 'active' : '' }}">
                <i class="fa-solid fa-layer-group"></i> Kategori Quiz
            </a>
            <a href="{{ route('admin.questions.index') }}" class="{{ request()->routeIs('admin.questions.*') ? 'active' : '' }}">
                <i class="fa-solid fa-circle-question"></i> Soal
            </a>
            <a href="{{ route('admin.quiz-results.index') }}" class="{{ request()->routeIs('admin.quiz-results.*') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-simple"></i> Hasil Quiz
            </a>

            <p class="nav-label">Interaktif</p>
            <a href="{{ route('admin.games.index') }}" class="{{ request()->routeIs('admin.games.*') ? 'active' : '' }}">
                <i class="fa-solid fa-gamepad"></i> Game
            </a>
            <a href="{{ route('admin.galleries.index') }}" class="{{ request()->routeIs('admin.galleries.*') ? 'active' : '' }}">
                <i class="fa-solid fa-images"></i> Galeri
            </a>
            <a href="{{ route('admin.banners.index') }}" class="{{ request()->routeIs('admin.banners.*') ? 'active' : '' }}">
                <i class="fa-solid fa-panorama"></i> Banner
            </a>

            <p class="nav-label">Lainnya</p>
            <a href="{{ route('admin.contacts.index') }}" class="{{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}">
                <i class="fa-solid fa-envelope"></i> Pesan Masuk
            </a>
            <a href="{{ route('admin.settings.edit') }}" class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <i class="fa-solid fa-gear"></i> Pengaturan
            </a>
            <a href="{{ route('home') }}" target="_blank">
                <i class="fa-solid fa-arrow-up-right-from-square"></i> Lihat Website
            </a>
        </nav>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <button id="sidebarToggle" class="btn-icon d-lg-none" aria-controls="adminSidebar" aria-expanded="false" aria-label="Buka/tutup menu admin">
                <i class="fa-solid fa-bars"></i>
            </button>
            <h1 class="topbar-title">@yield('title', 'Dashboard')</h1>

            <div class="topbar-user dropdown">
                <button class="btn-user dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fa-solid fa-circle-user"></i> {{ auth()->user()->name }}
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item">
                                <i class="fa-solid fa-right-from-bracket"></i> Keluar
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </header>

        <div class="admin-content" id="admin-main-content">
            @hasSection('breadcrumb')
                <nav aria-label="breadcrumb" class="admin-breadcrumb">
                    <ol class="breadcrumb">
                        @yield('breadcrumb')
                    </ol>
                </nav>
            @endif
            @yield('content')
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.14.0/sweetalert2.all.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.4/chart.umd.min.js"></script>
<script src="{{ asset('assets/js/admin.js') }}"></script>
@livewireScripts

@if (session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({ icon: 'success', title: 'Berhasil!', text: @json(session('success')), confirmButtonColor: '#22C55E' });
        });
    </script>
@endif

@if (session('error'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({ icon: 'error', title: 'Gagal!', text: @json(session('error')), confirmButtonColor: '#EF4444' });
        });
    </script>
@endif

@stack('scripts')
</body>
</html>
