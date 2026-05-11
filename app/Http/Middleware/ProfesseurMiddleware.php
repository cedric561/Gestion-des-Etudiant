<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ProfesseurMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || !auth()->user()->isProfesseur()) {
            abort(403, 'Accès refusé. Vous devez être professeur.');
        }

        return $next($request);
    }
}
