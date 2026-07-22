<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>429 - Terlalu Banyak Percobaan | Petualangan Si Eco</title>
    @include('errors._assets')
    <style>
        .error-page { --grad-top: #FEF3C7; }
        .error-code { --grad-text: linear-gradient(135deg, #FB923C 0%, #EF4444 100%); }
        .btn-eco-primary { --grad-text: linear-gradient(135deg, #FB923C 0%, #EF4444 100%); }
    </style>
</head>
<body>
    <div class="error-page">
        <i class="fa-solid fa-gauge-high float-deco d1"></i>
        <i class="fa-solid fa-hourglass-half float-deco d2"></i>
        <i class="fa-solid fa-leaf float-deco d3"></i>
        <i class="fa-solid fa-cloud float-deco d4"></i>
        <i class="fa-solid fa-recycle float-deco d5"></i>
        <i class="fa-solid fa-triangle-exclamation float-deco d6"></i>

        <div class="mascot-wrap">

        </div>

        <h1 class="error-code">429</h1>
        <h2 class="error-title">Pelan-pelan ya, jangan buru-buru! 🐢</h2>
        <p class="error-message">
            Kamu mencoba terlalu sering dalam waktu singkat. Istirahat sebentar, lalu coba lagi beberapa saat lagi ya.
        </p>

        <div class="error-actions">
            <a href="{{ url('/') }}" class="btn-eco btn-eco-primary">
                <i class="fa-solid fa-house"></i> Kembali ke Beranda
            </a>
        </div>
    </div>
</body>
</html>
