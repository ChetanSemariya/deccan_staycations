<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\AdminAuth;
use App\Http\Middleware\WatchmenAuth;
use App\Http\Middleware\SalesAuth;
use App\Http\Middleware\SetLocale;
use App\Http\Middleware\LocalizationMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->prependtoGroup('adminAuth', [
            AdminAuth::class,
            SetLocale::class
        ]);

        $middleware->prependtoGroup('watchmenAuth', [
            WatchmenAuth::class
        ]);

        $middleware->prependtoGroup('salesAuth', [
            SalesAuth::class
        ]);
        
        $middleware->prependtoGroup('set-Locale', [
            LocalizationMiddleware::class
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
