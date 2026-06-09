<?php

use App\Http\Middleware\CheckPermissions;
use App\Http\Middleware\EnsureIsAdmin;
use App\Http\Middleware\EnsureIsCustomer;
use App\Http\Middleware\EnsureIsDelivery;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Register Middleware in app
        $middleware->alias([
            'isAdmin'=> EnsureIsAdmin::class,
            'isCustomer'=> EnsureIsCustomer::class,
            'isDelivery'=> EnsureIsDelivery::class,
            'checkPermission' => CheckPermissions::class

        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
