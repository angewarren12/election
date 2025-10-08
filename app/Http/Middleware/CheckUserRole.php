<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckUserRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Admin a accès à tout
        if ($user->isAdmin()) {
            return $next($request);
        }

        // Vérifier si l'utilisateur a au moins un des rôles requis
        $hasRequiredRole = false;
        $electionId = $this->getElectionIdFromRequest($request);

        foreach ($roles as $role) {
            if ($user->hasRole($role, $electionId)) {
                $hasRequiredRole = true;
                break;
            }
        }

        if (!$hasRequiredRole) {
            abort(403, 'Accès non autorisé. Vous n\'avez pas les permissions nécessaires.');
        }

        return $next($request);
    }

    /**
     * Extract election ID from the request
     */
    private function getElectionIdFromRequest(Request $request): ?int
    {
        // Essayer de récupérer l'election_id depuis les paramètres de route
        $electionId = $request->route('election');
        
        if ($electionId) {
            return is_object($electionId) ? $electionId->id : (int) $electionId;
        }

        // Essayer depuis les paramètres de requête
        if ($request->has('election_id')) {
            return (int) $request->get('election_id');
        }

        return null;
    }
}
