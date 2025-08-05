<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class PaymentStatusMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Ajoutez ici votre logique de vérification du statut de paiement
        return $next($request);
    }
}
