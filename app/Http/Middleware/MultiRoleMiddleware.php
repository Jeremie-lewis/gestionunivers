<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class MultiRoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Ajoutez ici votre logique de vérification de rôles multiples
        return $next($request);
    }
}
