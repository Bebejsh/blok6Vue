<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',//добавили для использования api //без нее laravel игнорил бы файл с api роутами
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // отключаем проверку токена для API маршрутов
        $middleware->validateCsrfTokens(except: [
            '/guestbook',
            '/guestbook/*',
        ]);
    })//чекаем ключи у всех кроме этих
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();