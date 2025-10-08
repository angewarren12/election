<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectByRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Si l'utilisateur accède au dashboard principal, rediriger selon son rôle
        if ($request->routeIs('dashboard')) {
            return $this->redirectByRole($user);
        }

        return $next($request);
    }

    /**
     * Rediriger l'utilisateur selon son rôle principal
     */
    private function redirectByRole($user): Response
    {
        // Utiliser la nouvelle méthode du modèle User
        $redirectUrl = $user->getRedirectUrl();
        
        // Vérifier s'il y a des problèmes d'assignation
        $assignedElections = $user->getAssignedElections();
        
        if ($assignedElections->isEmpty()) {
            return redirect()->route('dashboard')->with('warning', 'Aucune élection ne vous est assignée.');
        }

        $election = $assignedElections->first();
        $primaryRole = $user->getPrimaryRole($election->id);

        if (!$primaryRole) {
            return redirect()->route('dashboard')->with('warning', 'Aucun rôle actif pour cette élection.');
        }

        // Rediriger vers l'URL appropriée
        return redirect($redirectUrl);
    }
}
