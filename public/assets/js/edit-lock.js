/**
 * Menjaga pessimistic lock ("sedang diedit oleh ...") tetap hidup selama
 * halaman edit admin terbuka, dan melepasnya saat form disimpan atau tab
 * ditutup. Cari elemen ber-atribut data-lock-type di halaman; kalau tidak
 * ada, tidak melakukan apa-apa (halaman ini bukan halaman edit yang
 * dilindungi lock).
 *
 * Lihat app/Http/Controllers/Concerns/HandlesConcurrentEditing.php untuk
 * penjelasan konsep lock-nya, dan app/Http/Controllers/Admin/EditLockController.php
 * untuk endpoint yang dipanggil di sini.
 */
(function () {
    'use strict';

    var HEARTBEAT_INTERVAL_MS = 60 * 1000; // 1 menit (TTL lock di server: 5 menit)

    document.addEventListener('DOMContentLoaded', function () {
        var el = document.querySelector('[data-lock-type]');
        if (!el) return;

        var type = el.getAttribute('data-lock-type');
        var id = el.getAttribute('data-lock-id');
        var heartbeatUrl = el.getAttribute('data-lock-heartbeat');
        var releaseUrl = el.getAttribute('data-lock-release');
        var csrfMeta = document.querySelector('meta[name="csrf-token"]');
        if (!type || !id || !heartbeatUrl || !releaseUrl || !csrfMeta) return;
        var csrfToken = csrfMeta.getAttribute('content');

        var released = false;

        function sendHeartbeat() {
            fetch(heartbeatUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                },
                body: JSON.stringify({ type: type, id: id }),
                keepalive: true,
            }).catch(function () {
                // Diamkan saja kalau gagal (mis. koneksi putus) — bukan hal
                // fatal, cuma berarti admin lain tidak melihat lock terbaru.
            });
        }

        function releaseLock() {
            if (released) return;
            released = true;
            clearInterval(timer);
            fetch(releaseUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                },
                body: JSON.stringify({ type: type, id: id }),
                keepalive: true,
            }).catch(function () {});
        }

        // Ambil lock begitu halaman dibuka, lalu perpanjang tiap 1 menit.
        sendHeartbeat();
        var timer = setInterval(sendHeartbeat, HEARTBEAT_INTERVAL_MS);

        // Lepas lock saat tab ditutup / pindah halaman.
        window.addEventListener('pagehide', releaseLock);

        // Lepas lock juga saat form disubmit (server akan re-acquire kalau
        // ternyata gagal validasi dan admin tetap di halaman yang sama).
        var form = el.querySelector('form');
        if (form) {
            form.addEventListener('submit', function () {
                clearInterval(timer);
                released = true; // biarkan server yang urus lock setelah submit
            });
        }
    });
})();
