<?php

use App\Http\Middleware\AdminMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Alias middleware 'admin' agar bisa dipakai di routes/web.php
        // Contoh: Route::middleware(['auth', 'admin'])
        $middleware->alias([
            'admin' => AdminMiddleware::class,
        ]);

        // Livewire membutuhkan middleware web group standar (sudah termasuk default Laravel)
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Jaring pengaman: jika ada data duplikat lolos validasi form (mis. race
        // condition submit ganda) dan baru ketahuan saat query ke database,
        // jangan tampilkan halaman error mentah — redirect balik dengan pesan ramah.
        $exceptions->render(function (\Illuminate\Database\UniqueConstraintViolationException $e, $request) {
            if (! $request->expectsJson()) {
                return back()
                    ->withInput()
                    ->with('error', 'Data yang Anda simpan bentrok dengan data yang sudah ada (duplikat). Silakan periksa kembali isian Anda, lalu coba simpan ulang.');
            }
        });
    })->create();
