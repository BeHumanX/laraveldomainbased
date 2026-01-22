<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        // Map the main domain's routes directly here
        web: __DIR__ . '/../routes/main.php', 
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
        then: function () {
            // Only use 'then' for the additional subdomain mapping
            Route::middleware('web')
                ->domain(env('APP_DOMAIN2'))
                ->group(base_path('routes/subdomain.php'));
        }
    )
    ->withMiddleware(function (Middleware $middleware) {
        //
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->create();