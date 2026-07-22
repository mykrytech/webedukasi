<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 - Terjadi Kesalahan | Petualangan Si Eco</title>
    @include('errors._assets')
    <style>
        .error-page { --grad-top: #FEE2E2; }
        .error-code { --grad-text: linear-gradient(135deg, #EF4444 0%, #FB923C 100%); }
        .btn-eco-primary { --grad-text: linear-gradient(135deg, #EF4444 0%, #FB923C 100%); }
    </style>
</head>
<body>
    <div class="error-page">
        <i class="fa-solid fa-gears float-deco d1"></i>
        <i class="fa-solid fa-triangle-exclamation float-deco d2"></i>
        <i class="fa-solid fa-broom float-deco d3"></i>
        <i class="fa-solid fa-leaf float-deco d4"></i>
        <i class="fa-solid fa-cloud float-deco d5"></i>
        <i class="fa-solid fa-recycle float-deco d6"></i>

        <div class="mascot-wrap">

        </div>

        <h1 class="error-code">500</h1>
        <h2 class="error-title">Ups, ada yang berantakan di dapur server! 🧹</h2>
        <p class="error-message">
            Terjadi kesalahan di sistem kami. Tim Si Eco sedang membereskannya, coba muat ulang halaman sebentar lagi ya.
        </p>

        <div class="error-actions">
            <a href="{{ url('/') }}" class="btn-eco btn-eco-primary">
                <i class="fa-solid fa-house"></i> Kembali ke Beranda
            </a>
            <a href="javascript:location.reload()" class="btn-eco btn-eco-outline">
                <i class="fa-solid fa-rotate-right"></i> Muat Ulang
            </a>
        </div>
    </div>
</body>
</html>
