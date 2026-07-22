<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>401 - Belum Masuk | Petualangan Si Eco</title>
    @include('errors._assets')
    <style>
        .error-page { --grad-top: #E0F2FE; }
        .error-code { --grad-text: linear-gradient(135deg, #38BDF8 0%, #84CC16 100%); }
        .btn-eco-primary { --grad-text: linear-gradient(135deg, #38BDF8 0%, #84CC16 100%); }
    </style>
</head>
<body>
    <div class="error-page">
        <i class="fa-solid fa-key float-deco d1"></i>
        <i class="fa-solid fa-user-lock float-deco d2"></i>
        <i class="fa-solid fa-leaf float-deco d3"></i>
        <i class="fa-solid fa-cloud float-deco d4"></i>
        <i class="fa-solid fa-recycle float-deco d5"></i>
        <i class="fa-solid fa-shield-halved float-deco d6"></i>

        <div class="mascot-wrap">

        </div>

        <h1 class="error-code">401</h1>
        <h2 class="error-title">Kamu perlu masuk dulu ya! 🔑</h2>
        <p class="error-message">
            Halaman ini khusus untuk yang sudah login. Silakan masuk dengan akunmu terlebih dahulu untuk melanjutkan.
        </p>

        <div class="error-actions">
            <a href="{{ url('/login') }}" class="btn-eco btn-eco-primary">
                <i class="fa-solid fa-right-to-bracket"></i> Masuk
            </a>
            <a href="{{ url('/') }}" class="btn-eco btn-eco-outline">
                <i class="fa-solid fa-house"></i> Kembali ke Beranda
            </a>
        </div>
    </div>
</body>
</html>
