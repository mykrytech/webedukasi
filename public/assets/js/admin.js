/**
 * ADMIN.JS - Dashboard Admin Petualangan Si Eco
 * Dimuat di layouts/admin.blade.php. File ini sebelumnya dirujuk tapi tidak ada
 * di project (menyebabkan tombol toggle sidebar mobile tidak berfungsi).
 */

document.addEventListener('DOMContentLoaded', function () {

    // ===== Toggle sidebar untuk tampilan mobile =====
    const sidebar = document.getElementById('adminSidebar');
    const btnToggle = document.getElementById('sidebarToggle');

    if (sidebar && btnToggle) {
        btnToggle.addEventListener('click', function () {
            sidebar.classList.toggle('show');
        });

        // Tutup sidebar saat klik di luar area sidebar (mobile)
        document.addEventListener('click', function (e) {
            const isMobile = window.innerWidth < 992;
            if (isMobile && sidebar.classList.contains('show')) {
                if (!sidebar.contains(e.target) && e.target !== btnToggle && !btnToggle.contains(e.target)) {
                    sidebar.classList.remove('show');
                }
            }
        });
    }

    // ===== Ciutkan/perluas sidebar (desktop) =====
    const wrapper = document.getElementById('adminWrapper');
    const btnCollapse = document.getElementById('sidebarCollapseToggle');
    if (wrapper && btnCollapse) {
        if (localStorage.getItem('eco-admin-sidebar-collapsed') === '1') {
            wrapper.classList.add('sidebar-collapsed');
        }
        btnCollapse.addEventListener('click', function () {
            wrapper.classList.toggle('sidebar-collapsed');
            localStorage.setItem('eco-admin-sidebar-collapsed', wrapper.classList.contains('sidebar-collapsed') ? '1' : '0');
        });
    }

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

    // ===== Cegah submit ganda (tombol Simpan di-klik berkali-kali / spam) =====
    // Tanpa ini, klik cepat berulang pada tombol submit (mis. "Simpan Artikel")
    // bisa mengirim beberapa request sebelum halaman sempat pindah, sehingga
    // data yang sama tersimpan berkali-kali (duplikat).
    document.querySelectorAll('form').forEach(form => {
        // Form hapus sudah punya alur konfirmasi sendiri, biarkan apa adanya.
        if (form.classList.contains('form-delete-confirm')) return;

        form.addEventListener('submit', function (e) {
            if (form.dataset.submitting === '1') {
                e.preventDefault();
                return;
            }

            // Biarkan validasi bawaan browser (required, dll) tetap jalan;
            // kalau form belum valid, jangan kunci tombolnya.
            if (typeof form.checkValidity === 'function' && !form.checkValidity()) {
                return;
            }

            form.dataset.submitting = '1';

            form.querySelectorAll('button[type="submit"], button:not([type])').forEach(btn => {
                btn.disabled = true;
                if (!btn.dataset.originalHtml) {
                    btn.dataset.originalHtml = btn.innerHTML;
                }
                btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Menyimpan...';
            });
        });
    });

    // ===== Auto-hide alert setelah beberapa detik =====
    document.querySelectorAll('.alert-auto-dismiss').forEach(alertEl => {
        setTimeout(() => {
            alertEl.style.transition = 'opacity 0.4s ease';
            alertEl.style.opacity = '0';
            setTimeout(() => alertEl.remove(), 400);
        }, 4000);
    });

    // ===== Preview gambar sebelum upload (input file dengan class .input-preview-image) =====
    // Sebelumnya kode ini tidak pernah terpasang ke form manapun (tidak ada
    // input yang memakai class/attribute ini), sehingga gambar yang baru
    // dipilih tidak pernah terlihat sebelum maupun sesudah submit.
    document.querySelectorAll('.input-preview-image').forEach(input => {
        const previewTarget = document.getElementById(input.dataset.previewTarget);
        const previewWrap = input.dataset.previewWrap ? document.getElementById(input.dataset.previewWrap) : previewTarget;
        if (!previewTarget) return;

        input.addEventListener('change', function () {
            const file = this.files[0];
            if (!file) return;

            if (!file.type.startsWith('image/')) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({ icon: 'error', title: 'File bukan gambar', text: 'Silakan pilih file gambar (JPG, PNG, atau WEBP).' });
                }
                this.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = (e) => {
                previewTarget.src = e.target.result;
                previewTarget.classList.remove('d-none');
                if (previewWrap) previewWrap.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        });
    });

    // ===== Fallback gambar rusak (mis. symlink storage belum dibuat di server) =====
    // Menampilkan kotak abu-abu berikon daripada ikon "gambar rusak" bawaan browser.
    document.querySelectorAll('img').forEach(img => {
        img.addEventListener('error', function () {
            if (this.dataset.fallbackApplied) return;
            this.dataset.fallbackApplied = '1';
            this.classList.add('img-broken-fallback');
        }, { once: true });
    });

    // ===== Skeleton loading: hilangkan efek shimmer begitu gambar lazy-load selesai dimuat =====
    document.querySelectorAll('img[loading="lazy"]').forEach(img => {
        if (img.complete && img.naturalWidth > 0) {
            img.classList.add('is-loaded');
            return;
        }
        img.addEventListener('load', () => img.classList.add('is-loaded'), { once: true });
        img.addEventListener('error', () => img.classList.add('is-loaded'), { once: true });
    });
});
