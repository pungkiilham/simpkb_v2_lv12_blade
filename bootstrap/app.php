<?php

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
        // P0 fix 15-12-2026: server-side menu privilege enforcement
        // Promo 22 Des 2026: auto-logout di luar jam kerja (window 17:00-06:00 WIB)
        $middleware->alias([
            'menuPrivilege' => \App\Http\Middleware\EnsureMenuPrivilege::class,
            'jamkerja' => \App\Http\Middleware\CekJamKerja::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
