<footer class="footer-eco">
    <div class="footer-wave">
        <svg viewBox="0 0 1440 100" preserveAspectRatio="none"><path d="M0,40 C360,100 1080,0 1440,50 L1440,100 L0,100 Z" fill="#0F172A"></path></svg>
    </div>

    <div class="container">
        <div class="row gy-4">
            <div class="col-lg-4">
                <div class="footer-brand">
                    @php $siteLogoFooter = \App\Models\Setting::get('site_logo'); @endphp
                    <img src="{{ $siteLogoFooter ? asset('storage/' . $siteLogoFooter) : asset('assets/images/mascot-eco.png') }}" alt="{{ \App\Models\Setting::get('site_name', 'Si Eco') }}" loading="lazy" onerror="this.style.display='none'">
                    <span>{{ \App\Models\Setting::get('site_name', 'Petualangan Si Eco') }}</span>
                </div>
                <p class="footer-desc">
                    Website edukasi pengelolaan sampah berbasis digital.
                    Sebuah program kerja Kuliah Kerja Nyata (KKN Cikampek Kota) untuk mewujudkan generasi peduli lingkungan.
                </p>
                <div class="footer-social">
                    <a href="https://www.instagram.com/kkn_dcikampekkota?igsh=enY4MWdub2pieWx2" aria-label="Instagram kami"><i class="fa-brands fa-instagram"></i></a>
                    <a href="https://www.tiktok.com/@kkn.cikampek.kota?_r=1&_t=ZS-984u58unzij" aria-label="Facebook kami"><i class="fa-brands fa-tiktok"></i></a>
                </div>
            </div>

            <div class="col-lg-2 col-6">
                <h6 class="footer-title">Belajar</h6>
                <ul class="footer-links">
                    <li><a href="{{ route('belajar.index') }}">Jenis Sampah</a></li>
                    <li><a href="{{ route('belajar.cara-memilah') }}">Cara Memilah</a></li>
                    <li><a href="{{ route('belajar.3r') }}">Konsep 3R</a></li>
                    <li><a href="{{ route('video.index') }}">Video Edukasi</a></li>
                </ul>
            </div>

            <div class="col-lg-2 col-6">
                <h6 class="footer-title">Bermain</h6>
                <ul class="footer-links">
                    <li><a href="{{ route('quiz.index') }}">Quiz Edukasi</a></li>
                    <li><a href="{{ route('game.index') }}">Game Edukasi</a></li>
                    <li><a href="{{ route('galeri.index') }}">Galeri Kegiatan</a></li>
                </ul>
            </div>

            <div class="col-lg-4">
                <h6 class="footer-title">Hubungi Kami</h6>
                <ul class="footer-contact">
                    <li><i class="fa-solid fa-location-dot"></i> {{ \App\Models\Setting::get('address', 'Desa Contoh, Kecamatan Contoh, Indonesia') }}</li>
                    <li><i class="fa-solid fa-envelope"></i> {{ \App\Models\Setting::get('email', '[email protected]') }}</li>
                    <li><i class="fa-solid fa-phone"></i> {{ \App\Models\Setting::get('phone', '0812-3456-7890') }}</li>
                </ul>
            </div>
        </div>

        <hr class="footer-divider">

        <div class="footer-bottom">
            <p>&copy; {{ date('Y') }} {{ \App\Models\Setting::get('site_name', 'Petualangan Si Eco') }}. Program Kerja KKN Cikampek Kota.</p>
        </div>
    </div>
</footer>
