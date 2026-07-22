{{-- Aset bersama (font, style, dekorasi animasi) untuk semua halaman error --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700;800;900&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet">

<style>
    :root {
        --eco-green: #22C55E;
        --eco-green-dark: #16A34A;
        --eco-lime: #84CC16;
        --eco-blue: #38BDF8;
        --eco-blue-dark: #0284C7;
        --eco-yellow: #FACC15;
        --eco-orange: #FB923C;
        --eco-red: #EF4444;
        --eco-dark: #1E293B;
        --eco-text: #334155;
        --eco-bg: #F8FAFC;
    }

    * { box-sizing: border-box; }

    html, body {
        height: 100%;
        margin: 0;
        font-family: 'Inter', sans-serif;
        color: var(--eco-text);
        background: var(--eco-bg);
        overflow-x: hidden;
    }

    .error-page {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        position: relative;
        padding: 2rem 1.25rem;
        text-align: center;
        background: linear-gradient(180deg, var(--grad-top, #E0F2FE) 0%, var(--eco-bg) 65%);
        overflow: hidden;
    }

    /* ---- Elemen dekorasi melayang ---- */
    .float-deco {
        position: absolute;
        opacity: 0.85;
        pointer-events: none;
        filter: drop-shadow(0 6px 10px rgba(15,23,42,0.08));
        animation: floatY 6s ease-in-out infinite, spinSlow 18s linear infinite;
        z-index: 0;
    }
    .float-deco.d1 { top: 8%;  left: 6%;  font-size: 2.6rem; color: var(--eco-lime); animation-duration: 5s, 14s; }
    .float-deco.d2 { top: 18%; right: 8%; font-size: 2.1rem; color: var(--eco-blue); animation-duration: 7s, 20s; animation-delay: .4s; }
    .float-deco.d3 { bottom: 14%; left: 10%; font-size: 2.3rem; color: var(--eco-yellow); animation-duration: 6.5s, 16s; animation-delay: .8s; }
    .float-deco.d4 { bottom: 20%; right: 10%; font-size: 1.9rem; color: var(--eco-green); animation-duration: 5.5s, 22s; animation-delay: .2s; }
    .float-deco.d5 { top: 44%; left: 3%; font-size: 1.6rem; color: var(--eco-orange); animation-duration: 8s, 25s; animation-delay: 1s; }
    .float-deco.d6 { top: 50%; right: 4%; font-size: 1.7rem; color: var(--eco-green-dark); animation-duration: 6s, 19s; animation-delay: .6s; }

    @keyframes floatY {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-18px); }
    }
    @keyframes spinSlow {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    /* ---- Maskot ---- */
    .mascot-wrap {
        position: relative;
        z-index: 2;
        animation: mascotBob 3s ease-in-out infinite;
        margin-bottom: -10px;
    }
    .mascot-wrap img {
        width: 150px;
        height: auto;
        filter: drop-shadow(0 14px 18px rgba(15,23,42,0.18));
    }
    @keyframes mascotBob {
        0%, 100% { transform: translateY(0) rotate(-2deg); }
        50% { transform: translateY(-14px) rotate(2deg); }
    }

    /* ---- Kode error besar ---- */
    .error-code {
        font-family: 'Poppins', sans-serif;
        font-weight: 900;
        font-size: clamp(5rem, 18vw, 9rem);
        line-height: 1;
        margin: 0;
        letter-spacing: -0.03em;
        background: var(--grad-text, linear-gradient(135deg, #22C55E 0%, #38BDF8 100%));
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        position: relative;
        z-index: 2;
        animation: popIn .6s cubic-bezier(.34,1.56,.64,1) both;
    }

    @keyframes popIn {
        0% { transform: scale(.6); opacity: 0; }
        100% { transform: scale(1); opacity: 1; }
    }

    .error-title {
        font-family: 'Poppins', sans-serif;
        font-weight: 800;
        color: var(--eco-dark);
        font-size: clamp(1.25rem, 3.5vw, 1.75rem);
        margin: .25rem 0 .75rem;
        position: relative;
        z-index: 2;
        animation: fadeUp .6s ease .1s both;
    }

    .error-message {
        max-width: 480px;
        color: var(--eco-text);
        font-size: 1.02rem;
        margin: 0 auto 2rem;
        position: relative;
        z-index: 2;
        animation: fadeUp .6s ease .2s both;
    }

    @keyframes fadeUp {
        0% { opacity: 0; transform: translateY(14px); }
        100% { opacity: 1; transform: translateY(0); }
    }

    .error-actions {
        display: flex;
        flex-wrap: wrap;
        gap: .85rem;
        justify-content: center;
        position: relative;
        z-index: 2;
        animation: fadeUp .6s ease .3s both;
    }

    .btn-eco {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        padding: .8rem 1.75rem;
        border-radius: 50px;
        font-weight: 700;
        font-size: .95rem;
        text-decoration: none;
        transition: transform .25s ease, box-shadow .25s ease;
    }
    .btn-eco-primary {
        background: var(--grad-text, linear-gradient(135deg, #22C55E 0%, #38BDF8 100%));
        color: #fff;
        box-shadow: 0 10px 24px rgba(34,197,94,.28);
    }
    .btn-eco-outline {
        background: #fff;
        color: var(--eco-dark);
        border: 2px solid #E2E8F0;
    }
    .btn-eco:hover {
        transform: translateY(-3px);
        box-shadow: 0 14px 28px rgba(15,23,42,.16);
    }

    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after {
            animation-duration: .001ms !important;
            animation-iteration-count: 1 !important;
        }
    }
</style>
