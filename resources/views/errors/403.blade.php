<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Akses Ditolak | Petualangan Si Eco</title>
    @include('errors._assets')
    <style>
        .error-page { --grad-top: #FEF9C3; }
        .error-code { --grad-text: linear-gradient(135deg, #FACC15 0%, #FB923C 100%); }
        .btn-eco-primary { --grad-text: linear-gradient(135deg, #FACC15 0%, #FB923C 100%); }
    </style>
</head>
<body>
    <div class="error-page">
        <i class="fa-solid fa-lock float-deco d1"></i>
        <i class="fa-solid fa-triangle-exclamation float-deco d2"></i>
        <i class="fa-solid fa-leaf float-deco d3"></i>
        <i class="fa-solid fa-shield-halved float-deco d4"></i>
        <i class="fa-solid fa-cloud float-deco d5"></i>
        <i class="fa-solid fa-recycle float-deco d6"></i>

        <div class="mascot-wrap">

        </div>

        <h1 class="error-code">403</h1>
        <h2 class="error-title">Waduh, area ini terkunci! 🔒</h2>
        <p class="error-message">
            Kamu belum punya izin untuk membuka halaman ini. Coba masuk (login) dulu, atau kembali ke beranda ya.
        </p>

        <div class="error-actions">
            <a href="{{ url('/') }}" class="btn-eco btn-eco-primary">
                <i class="fa-solid fa-house"></i> Kembali ke Beranda
            </a>
            <a href="{{ url('/login') }}" class="btn-eco btn-eco-outline">
                <i class="fa-solid fa-right-to-bracket"></i> Masuk
            </a>
        </div>
    </div>
</body>
</html>
