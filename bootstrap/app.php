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
    ->withMiddleware(function (Middleware $middleware): void {
        //mendaftar middleware -> middleware->alias()
        $middleware->alias([
            //nama => alamat
            'isAdmin' => \App\Http\Middleware\isAdmin::class,
            'isStaff' => \App\Http\Middleware\isStaff::class,
            'isUser' => \App\Http\Middleware\isUser::class,
            'isGuest' => \App\Http\Middleware\isGuest::class

        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
