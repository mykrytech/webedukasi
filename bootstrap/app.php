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

        // Jaring pengaman: jika database tidak bisa dihubungi (mis. server MySQL
        // mati/ditolak) atau query lain gagal, jangan tampilkan halaman error
        // mentah (stack trace) — tampilkan halaman error kustom yang ramah,
        // baik saat APP_DEBUG aktif maupun tidak.
        $exceptions->render(function (\Illuminate\Database\QueryException $e, $request) {
            if ($request->expectsJson()) {
                return null;
            }

            $message = $e->getMessage();
            $isConnectionError = str_contains($message, 'Connection refused')
                || str_contains($message, 'No connection could be made')
                || str_contains($message, 'Unknown database')
                || str_contains($message, 'Access denied for user')
                || str_contains($message, 'server has gone away')
                || str_contains($message, 'timed out');

            if ($isConnectionError) {
                return response()->view('errors.503', [], 503);
            }

            return response()->view('errors.500', [], 500);
        });
    })->create();
