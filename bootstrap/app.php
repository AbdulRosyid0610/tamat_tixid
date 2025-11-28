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
        //mendaftarkan middleware agar daoat digunakan di route
        $middleware->alias([
            //nama => alamat
            'isAdmin' => \App\http\Middleware\isAdmin::class,
            'isGuest' => \App\http\Middleware\isGuest::class,
            'isStraff' => \App\http\Middleware\isStaff::class,
            'isUser' => \App\Http\Middleware\isUser::class,

        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
