<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>419 - Sesi Berakhir | Petualangan Si Eco</title>
    @include('errors._assets')
    <style>
        .error-page { --grad-top: #ECFCCB; }
        .error-code { --grad-text: linear-gradient(135deg, #84CC16 0%, #FACC15 100%); }
        .btn-eco-primary { --grad-text: linear-gradient(135deg, #84CC16 0%, #FACC15 100%); }
    </style>
</head>
<body>
    <div class="error-page">
        <i class="fa-solid fa-hourglass-half float-deco d1"></i>
        <i class="fa-solid fa-clock-rotate-left float-deco d2"></i>
        <i class="fa-solid fa-leaf float-deco d3"></i>
        <i class="fa-solid fa-cloud float-deco d4"></i>
        <i class="fa-solid fa-recycle float-deco d5"></i>
        <i class="fa-solid fa-seedling float-deco d6"></i>

        <div class="mascot-wrap">

        </div>

        <h1 class="error-code">419</h1>
        <h2 class="error-title">Waktu sesi kamu sudah habis ⏳</h2>
        <p class="error-message">
            Halaman ini terlalu lama dibuka sehingga sesinya kedaluwarsa. Silakan muat ulang halaman dan coba lagi ya.
        </p>

        <div class="error-actions">
            <a href="javascript:location.reload()" class="btn-eco btn-eco-primary">
                <i class="fa-solid fa-rotate-right"></i> Muat Ulang
            </a>
            <a href="{{ url('/') }}" class="btn-eco btn-eco-outline">
                <i class="fa-solid fa-house"></i> Kembali ke Beranda
            </a>
        </div>
    </div>
</body>
</html>
