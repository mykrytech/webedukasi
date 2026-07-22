<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>503 - Sedang Perawatan | Petualangan Si Eco</title>
    @include('errors._assets')
    <style>
        .error-page { --grad-top: #E0F2FE; }
        .error-code { --grad-text: linear-gradient(135deg, #38BDF8 0%, #22C55E 100%); }
        .btn-eco-primary { --grad-text: linear-gradient(135deg, #38BDF8 0%, #22C55E 100%); }
    </style>
</head>
<body>
    <div class="error-page">
        <i class="fa-solid fa-broom float-deco d1"></i>
        <i class="fa-solid fa-screwdriver-wrench float-deco d2"></i>
        <i class="fa-solid fa-leaf float-deco d3"></i>
        <i class="fa-solid fa-cloud float-deco d4"></i>
        <i class="fa-solid fa-recycle float-deco d5"></i>
        <i class="fa-solid fa-droplet float-deco d6"></i>

        <div class="mascot-wrap">

        </div>

        <h1 class="error-code">503</h1>
        <h2 class="error-title">Si Eco sedang bersih-bersih rumah! 🧽</h2>
        <p class="error-message">
            Website sedang dalam perawatan singkat untuk jadi lebih baik. Silakan kembali beberapa saat lagi ya!
        </p>

        <div class="error-actions">
            <a href="javascript:location.reload()" class="btn-eco btn-eco-primary">
                <i class="fa-solid fa-rotate-right"></i> Coba Lagi
            </a>
        </div>
    </div>
</body>
</html>
