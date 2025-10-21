<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SessionActivity
{
    /**
     * Handle an incoming request.
     * 
     * Ce middleware enregistre l'activité de l'utilisateur pour gérer
     * automatiquement l'expiration de session.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            // Initialiser last_activity si elle n'existe pas
            if (!session()->has('last_activity')) {
                session(['last_activity' => time()]);
            }

            // Stocker des informations supplémentaires pour le suivi
            session([
                'last_page' => $request->fullUrl(),
                'user_agent' => $request->userAgent(),
                'ip_address' => $request->ip(),
            ]);
        }

        return $next($request);
    }
}


