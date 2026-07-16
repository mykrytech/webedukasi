/**
 * APP.JS - Website Edukasi Petualangan Si Eco
 * Dimuat di layouts/app.blade.php. File ini sebelumnya dirujuk tapi tidak ada
 * di project (menyebabkan seluruh interaksi navbar, animasi, dan scroll-top rusak).
 */

document.addEventListener('DOMContentLoaded', function () {

    // ===== AOS Animation =====
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 700,
            once: true,
            offset: 60,
        });
    }

    // ===== Navbar berubah style saat discroll =====
    const navbar = document.getElementById('mainNavbar');
    if (navbar) {
        const onScroll = () => {
            if (window.scrollY > 30) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        };
        window.addEventListener('scroll', onScroll);
        onScroll();
    }

    // ===== Tombol Scroll to Top =====
    const btnScrollTop = document.getElementById('btnScrollTop');
    if (btnScrollTop) {
        window.addEventListener('scroll', function () {
            if (window.scrollY > 400) {
                btnScrollTop.classList.add('show');
            } else {
                btnScrollTop.classList.remove('show');
            }
        });
        btnScrollTop.addEventListener('click', function (e) {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // ===== Smooth scroll untuk anchor link =====
    document.querySelectorAll('a[href^="#"]:not([href="#"]):not([href="#top"])').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });

    // ===== Konfirmasi hapus (form dengan class .form-delete-confirm) =====
    document.querySelectorAll('.form-delete-confirm').forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const namaItem = form.dataset.itemName || 'data ini';

            if (typeof Swal === 'undefined') {
                if (confirm('Yakin ingin menghapus ' + namaItem + '?')) form.submit();
                return;
            }

            Swal.fire({
                title: 'Hapus Data?',
                text: namaItem + ' akan dihapus secara permanen.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#EF4444',
                cancelButtonColor: '#64748B',
            }).then((result) => {
                if (result.isConfirmed) form.submit();
            });
        });
    });

    // ===== Counter statistik animasi (beranda) =====
    const counters = document.querySelectorAll('.stat-value');
    if (counters.length > 0) {
        const runCounter = (el) => {
            const target = +el.getAttribute('data-count') || 0;
            const duration = 1200;
            const startTime = performance.now();

            const tick = (now) => {
                const progress = Math.min((now - startTime) / duration, 1);
                el.innerText = Math.floor(progress * target).toLocaleString('id-ID');
                if (progress < 1) requestAnimationFrame(tick);
                else el.innerText = target.toLocaleString('id-ID');
            };
            requestAnimationFrame(tick);
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    runCounter(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        counters.forEach(el => observer.observe(el));
    }

    // ===== Fallback gambar rusak (mis. symlink storage belum dibuat di server) =====
    document.querySelectorAll('img').forEach(img => {
        img.addEventListener('error', function () {
            if (this.dataset.fallbackApplied) return;
            this.dataset.fallbackApplied = '1';
            this.classList.add('img-broken-fallback');
        }, { once: true });
    });
});
