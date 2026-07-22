<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $siteName = \App\Models\Setting::get('site_name', 'Petualangan Si Eco');
        $siteTagline = \App\Models\Setting::get('site_tagline', 'Belajar Pengelolaan Sampah Sambil Bermain');
        $metaDescriptionDefault = \App\Models\Setting::get('meta_description', 'Website edukasi pengelolaan sampah untuk anak SD. Belajar memilah sampah, konsep 3R, kuis, dan game seru bersama Si Eco!');
    @endphp

    <title>@yield('title', $siteName) - {{ $siteTagline }}</title>
    <meta name="description" content="@yield('description', $metaDescriptionDefault)">
    @if (\App\Models\Setting::get('meta_keywords'))
        <meta name="keywords" content="{{ \App\Models\Setting::get('meta_keywords') }}">
    @endif

    {{-- Open Graph --}}
    <meta property="og:title" content="@yield('title', $siteName)">
    <meta property="og:description" content="@yield('description', $metaDescriptionDefault)">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="@yield('og_image', \App\Models\Setting::get('site_logo') ? asset('storage/' . \App\Models\Setting::get('site_logo')) : asset('assets/images/mascot-eco.webp'))">

    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    {{-- Google Font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Bootstrap 5 --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">
    {{-- Font Awesome --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet">
    {{-- AOS Animation --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
    {{-- SweetAlert2 --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.14.0/sweetalert2.min.css" rel="stylesheet">

    {{-- App CSS --}}
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">

    {{-- Livewire Styles (wajib untuk komponen no-refresh) --}}
    @livewireStyles

    @stack('styles')
</head>
<body>

    <a href="#main-content" class="skip-to-content">Langsung ke konten utama</a>

    <x-navbar />

    <main id="main-content">
        @yield('content')
    </main>

    <x-footer />

    <a href="#top" class="btn-scroll-top" id="btnScrollTop" aria-label="Kembali ke atas">
        <i class="fa-solid fa-arrow-up"></i>
    </a>

    {{-- Bootstrap 5 Bundle (Popper included) --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
    {{-- AOS Animation --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    {{-- SweetAlert2 --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.14.0/sweetalert2.all.min.js"></script>

    {{-- App JS --}}
    <script src="{{ asset('assets/js/app.js') }}"></script>

    {{-- Livewire Scripts (wajib untuk komponen no-refresh) --}}
    @livewireScripts

    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: @json(session('success')),
                    confirmButtonColor: '#22C55E',
                    confirmButtonText: 'OK'
                });
            });
        </script>
    @endif

    @if (session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: @json(session('error')),
                    confirmButtonColor: '#EF4444',
                    confirmButtonText: 'OK'
                });
            });
        </script>
    @endif

    @stack('scripts')
</body>
</html>
