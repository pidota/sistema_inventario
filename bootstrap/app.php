<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Routing\Exceptions\InvalidSignatureException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
            'roles' => \App\Http\Middleware\AnyRoleMiddleware::class,
            'municipal_traspaso' => \App\Http\Middleware\MunicipalTraspasoRoleMiddleware::class,
        ]);

        // Agregar middleware global para establecer idioma español
        $middleware->append(\App\Http\Middleware\SetLocale::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (InvalidSignatureException $e) {
            if (! request()->is('bien-patrimonial', 'bien-patrimonial/*')) {
                return null;
            }

            return response()
                ->view('qr.producto-no-encontrado', [], 404);
        });
    })->create();
