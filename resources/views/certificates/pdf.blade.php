<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Sertifikat {{ $certificate->participant_name }}</title>
    <style>
        @page {
            margin: 0;
        }
        html, body {
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Helvetica', Arial, sans-serif;
            background-color: #ffffff;
        }

        /* ============ OUTER WRAPPER (whitespace dari tepi kertas) ============ */
        .cert-page {
            margin: 26px 36px;
            position: relative;
        }

        /* ============ DOUBLE BORDER: hijau (luar) + emas (dalam) ============ */
        .border-outer {
            border: 8px solid #16A34A;
            padding: 6px;
        }
        .border-inner {
            border: 2px solid #FACC15;
            padding: 0;
            position: relative;
        }
        .cert-content {
            position: relative;
            padding: 30px 55px 26px 55px;
            text-align: center;
        }

        /* Semua teks & elemen isi sertifikat ditaruh di lapisan paling
           depan (z-index tinggi) supaya tidak pernah tertutup watermark
           atau ornamen dekoratif yang posisinya absolute. */
        .cert-body {
            position: relative;
            z-index: 2;
        }

        /* ============ WATERMARK (daun transparan, dibuat pucat tanpa opacity) ============ */
        .watermark-leaf {
            position: absolute;
            z-index: 0;
            top: 130px;
            left: 361px;
            width: 340px;
            height: 220px;
            background-color: #F1FBF4;
            border-radius: 0 170px 0 170px;
        }
        .watermark-leaf-2 {
            position: absolute;
            z-index: 0;
            top: 210px;
            left: 421px;
            width: 220px;
            height: 140px;
            background-color: #FCFDF3;
            border-radius: 110px 0 110px 0;
        }

        /* ============ ORNAMEN SUDUT ============ */
        .corner {
            position: absolute;
            z-index: 1;
            width: 34px;
            height: 34px;
        }
        .corner-tl { top: 10px; left: 10px; border-top: 3px solid #FACC15; border-left: 3px solid #FACC15; }
        .corner-tr { top: 10px; right: 10px; border-top: 3px solid #FACC15; border-right: 3px solid #FACC15; }
        .corner-bl { bottom: 10px; left: 10px; border-bottom: 3px solid #FACC15; border-left: 3px solid #FACC15; }
        .corner-br { bottom: 10px; right: 10px; border-bottom: 3px solid #FACC15; border-right: 3px solid #FACC15; }
        .corner-dot {
            position: absolute;
            width: 6px;
            height: 6px;
            background-color: #16A34A;
            border-radius: 50%;
        }
        .corner-tl .corner-dot { top: -3px; left: -3px; }
        .corner-tr .corner-dot { top: -3px; right: -3px; }
        .corner-bl .corner-dot { bottom: -3px; left: -3px; }
        .corner-br .corner-dot { bottom: -3px; right: -3px; }

        /* ============ HEADER: emblem daun ============ */
        .emblem-wrap {
            margin: 0 auto 8px auto;
            width: 68px;
            height: 68px;
            border: 2px solid #FACC15;
            border-radius: 50%;
            background-color: #F0FDF4;
            text-align: center;
        }
        .emblem-inner {
            margin: 7px auto 0 auto;
            width: 50px;
            height: 50px;
            background-color: #22C55E;
            border-radius: 50%;
            position: relative;
        }
        .emblem-leaf {
            position: absolute;
            top: 13px;
            left: 13px;
            width: 24px;
            height: 24px;
            background-color: #ffffff;
            border-radius: 0 12px 0 12px;
        }

        .subtitle {
            font-size: 15px;
            color: #16A34A;
            letter-spacing: 5px;
            text-transform: uppercase;
            font-weight: bold;
            margin-top: 4px;
        }

        .divider {
            margin: 10px auto 8px auto;
            width: 220px;
            font-size: 0;
        }
        .divider-line {
            display: inline-block;
            width: 88px;
            height: 1px;
            background-color: #FACC15;
            vertical-align: middle;
        }
        .divider-dot {
            display: inline-block;
            width: 7px;
            height: 7px;
            background-color: #22C55E;
            border-radius: 50%;
            vertical-align: middle;
            margin: 0 8px;
        }

        .title {
            font-size: 38px;
            font-weight: bold;
            color: #15803D;
            margin: 0;
            letter-spacing: 1px;
        }
        .title-program {
            font-size: 13px;
            color: #6B7280;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-top: 4px;
        }

        .given-to {
            font-size: 13px;
            color: #6B7280;
            margin-top: 26px;
        }

        .participant-name {
            font-size: 40px;
            font-weight: bold;
            color: #111827;
            margin: 12px 0 0 0;
            padding: 0 10px;
        }
        .name-underline {
            margin: 8px auto 0 auto;
            width: 320px;
            height: 3px;
            background-color: #FACC15;
        }
        .name-underline-thin {
            margin: 3px auto 0 auto;
            width: 180px;
            height: 1px;
            background-color: #22C55E;
        }

        .description {
            font-size: 13.5px;
            color: #444444;
            margin: 22px auto 0 auto;
            width: 620px;
            line-height: 1.8;
        }

        .score-box {
            display: inline-block;
            margin-top: 22px;
            padding: 12px 40px;
            background-color: #F0FDF4;
            border: 2px solid #FACC15;
            border-radius: 40px;
        }
        .score-label {
            font-size: 11px;
            color: #16A34A;
            letter-spacing: 3px;
            font-weight: bold;
            vertical-align: middle;
        }
        .score-value {
            font-size: 26px;
            font-weight: bold;
            color: #15803D;
            margin-left: 10px;
            vertical-align: middle;
        }
        .score-max {
            font-size: 13px;
            color: #6B7280;
            vertical-align: middle;
        }

        .footer-divider {
            margin: 30px auto 0 auto;
            width: 100%;
            height: 1px;
            background-color: #E5E7EB;
        }

        .footer-row {
            width: 100%;
            margin-top: 18px;
        }
        .footer-col {
            display: inline-block;
            width: 46%;
            vertical-align: top;
            font-size: 12px;
            color: #555555;
        }
        .footer-left {
            text-align: left;
        }
        .footer-right {
            text-align: right;
        }
        .footer-label {
            font-size: 11px;
            color: #9CA3AF;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .footer-value {
            font-size: 13px;
            color: #1F2937;
            font-weight: bold;
            margin-top: 3px;
        }
        .cert-number {
            font-size: 11px;
            color: #9CA3AF;
            margin-top: 6px;
        }
        .signature-rule {
            width: 170px;
            height: 1px;
            background-color: #9CA3AF;
            margin: 0 0 6px auto;
        }
    </style>
</head>
<body>
    <div class="cert-page">
        <div class="border-outer">
            <div class="border-inner">
                <div class="cert-content">

                    <!-- Watermark daun (dibuat sangat pucat, bukan lewat opacity, agar aman di DomPDF) -->
                    <div class="watermark-leaf"></div>
                    <div class="watermark-leaf-2"></div>

                    <!-- Ornamen sudut -->
                    <div class="corner corner-tl"><div class="corner-dot"></div></div>
                    <div class="corner corner-tr"><div class="corner-dot"></div></div>
                    <div class="corner corner-bl"><div class="corner-dot"></div></div>
                    <div class="corner corner-br"><div class="corner-dot"></div></div>

                    <div class="cert-body">
                    <!-- Header -->
                    <div class="emblem-wrap">
                        <div class="emblem-inner">
                            <div class="emblem-leaf"></div>
                        </div>
                    </div>

                    <div class="subtitle">Sertifikat Penghargaan</div>

                    <div class="divider">
                        <span class="divider-line"></span><span class="divider-dot"></span><span class="divider-line"></span>
                    </div>

                    <div class="title">PETUALANGAN SI ECO</div>
                    <div class="title-program">Program Edukasi Pengelolaan Sampah Digital</div>

                    <div class="given-to">Dengan bangga diberikan kepada:</div>
                    <div class="participant-name">{{ $certificate->participant_name }}</div>
                    <div class="name-underline"></div>
                    <div class="name-underline-thin"></div>

                    <div class="description">
                        Atas keberhasilannya menyelesaikan Kuis Edukasi Pengelolaan Sampah
                        "{{ $quizResult->quizCategory->name }}" pada program edukasi digital
                        pengelolaan sampah "Petualangan Si Eco".
                    </div>

                    <div class="score-box">
                        <span class="score-label">NILAI AKHIR</span><span class="score-value">{{ number_format($certificate->score, 0) }}</span><span class="score-max"> / 100</span>
                    </div>

                    <div class="footer-divider"></div>

                    <div class="footer-row">
                        <div class="footer-col footer-left">
                            <div class="footer-label">Diterbitkan pada</div>
                            <div class="footer-value">{{ $certificate->issued_at->translatedFormat('d F Y') }}</div>
                            <div class="cert-number">No. Sertifikat: {{ $certificate->certificate_number }}</div>
                        </div>
                        <div class="footer-col footer-right">
                            <div class="signature-rule"></div>
                            <div class="footer-value">Tim KKN Cikampek Kota</div>
                            <div class="footer-label">Program Edukasi Pengelolaan Sampah</div>
                        </div>
                    </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</body>
</html>
