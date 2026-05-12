<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\AnneeAcademique;

class AcademicYearMiddleware
{



    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next)
{
    if (!AnneeAcademique::where('active', true)->exists()) {
        $year = date('Y');
        AnneeAcademique::create([
            'libelle' => $year . '-' . ($year + 1),
            'active'  => true,
        ]);
    }

    return $next($request);
}
}
