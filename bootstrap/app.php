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

        // === Enregistrement de tes middlewares personnalisés ===
        $middleware->alias([
            'admin'          => \App\Http\Middleware\AdminMiddleware::class,
            'professeur'     => \App\Http\Middleware\ProfesseurMiddleware::class,
            'etudiant'       => \App\Http\Middleware\EtudiantMiddleware::class,
            'academic_year'  => \App\Http\Middleware\AcademicYearMiddleware::class,   // ← Celui qu'on vient de créer
        ]);

    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
