<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    // mendaftarkan alias middleware di sini
    ->withMiddleware(function (Middleware $middleware): void {

        // TAMBAHKAN BARIS INI: Agar Laravel mempercayai Proxy dari EthioDeploy
        // Ini wajib agar URL aset dan request API menggunakan HTTPS
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'auth.manual' => \App\Http\Middleware\AuthMiddleware::class,
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);

        // Kecualikan endpoint webhook Midtrans dari pengecekan CSRF Token
        // Karena notifikasi dikirimkan dari server Midtrans ke sistem kita
        $middleware->validateCsrfTokens(except: [
            'midtrans/webhook',
            'webhook_midtrans.php',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
