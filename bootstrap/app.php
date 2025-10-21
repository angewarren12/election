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
        $middleware->alias([
            'role' => \App\Http\Middleware\CheckUserRole::class,
            'redirect.role' => \App\Http\Middleware\RedirectByRole::class,
            'permission' => \App\Http\Middleware\CheckPermissions::class,
            'results.entry.enabled' => \App\Http\Middleware\CheckResultsEntryEnabled::class,
        ]);
        
        // Middleware de gestion de session
        $middleware->web(append: [
            \App\Http\Middleware\SessionActivity::class,
            \App\Http\Middleware\CheckSessionExpiration::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

