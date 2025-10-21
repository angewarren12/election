<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckSessionExpiration
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Si l'utilisateur est authentifié, vérifier l'activité de la session
        if (Auth::check()) {
            $lastActivity = session('last_activity');
            $sessionLifetime = config('session.lifetime') * 60; // Convertir en secondes

            // Si last_activity existe et que le temps écoulé dépasse la durée de vie de la session
            if ($lastActivity && (time() - $lastActivity > $sessionLifetime)) {
                // Déconnecter l'utilisateur
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                // Si c'est une requête AJAX
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'message' => 'Votre session a expiré. Veuillez vous reconnecter.',
                        'session_expired' => true,
                        'redirect' => route('login')
                    ], 401);
                }

                // Redirection avec message pour les requêtes normales
                return redirect()->route('login')
                    ->with('warning', 'Votre session a expiré en raison d\'une inactivité prolongée. Veuillez vous reconnecter.')
                    ->with('session_expired', true);
            }

            // Mettre à jour le timestamp de la dernière activité
            session(['last_activity' => time()]);
        }

        return $next($request);
    }
}


