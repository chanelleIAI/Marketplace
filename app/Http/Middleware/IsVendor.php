<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsVendor
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Vérifie que l'utilisateur est connecté ET est vendeur
        if (!auth()->check() || !auth()->user()->isVendor()) {
            return redirect()->route('dashboard')
                ->with('error', 'Accès réservé aux vendeurs.');
        }

        // Si oui → on le laisse passer
        return $next($request);
    }
}
