<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Halaman Tidak Ditemukan | Petualangan Si Eco</title>
    @include('errors._assets')
    <style>
        .error-page { --grad-top: #DCFCE7; }
        .error-code { --grad-text: linear-gradient(135deg, #22C55E 0%, #38BDF8 100%); }
        .btn-eco-primary { --grad-text: linear-gradient(135deg, #22C55E 0%, #38BDF8 100%); }
    </style>
</head>
<body>
    <div class="error-page">
        <i class="fa-solid fa-leaf float-deco d1"></i>
        <i class="fa-solid fa-recycle float-deco d2"></i>
        <i class="fa-solid fa-bottle-water float-deco d3"></i>
        <i class="fa-solid fa-cloud float-deco d4"></i>
        <i class="fa-solid fa-seedling float-deco d5"></i>
        <i class="fa-solid fa-trash-can float-deco d6"></i>

        <div class="mascot-wrap">

        </div>

        <h1 class="error-code">404</h1>
        <h2 class="error-title">Aduh, halamannya nyasar ke tempat sampah! 🍃</h2>
        <p class="error-message">
            Sepertinya Si Eco tidak menemukan halaman yang kamu cari. Mungkin alamatnya salah ketik, atau halamannya sudah dipindahkan.
        </p>

        <div class="error-actions">
            <a href="{{ url('/') }}" class="btn-eco btn-eco-primary">
                <i class="fa-solid fa-house"></i> Kembali ke Beranda
            </a>
            <a href="{{ url('/quiz') }}" class="btn-eco btn-eco-outline">
                <i class="fa-solid fa-gamepad"></i> Main Kuis Yuk
            </a>
        </div>
    </div>
</body>
</html>
