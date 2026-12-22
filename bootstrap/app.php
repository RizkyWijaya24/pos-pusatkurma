<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            // Halaman shop diaktifkan kembali dengan perisai anti-bot & stateless session
            \Illuminate\Support\Facades\Route::middleware([\App\Http\Middleware\ProtectPublicShop::class, 'web'])
                ->group(base_path('routes/shop.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
            'shop.enabled' => \App\Http\Middleware\EnsureShopIsEnabled::class,
            'shop.protect' => \App\Http\Middleware\ProtectPublicShop::class,
        ]);

        // Chatbot & checkout WhatsApp publik berjalan stateless tanpa bergantung pada session DB
        $middleware->validateCsrfTokens(except: [
            'shop/chatbot/query',
            'shop/checkout',
            'shop/promo/validate',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
