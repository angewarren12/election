<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermissions
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Admin a tous les droits
        if ($user->isAdmin()) {
            return $next($request);
        }

        // Vérifier les permissions selon le type
        switch ($permission) {
            case 'admin_only':
                // Seuls les admins peuvent accéder
                abort(403, 'Accès refusé. Seuls les administrateurs peuvent accéder à cette fonctionnalité.');
                break;

            case 'create_entities':
                // Seuls les admins peuvent créer des entités structurelles
                abort(403, 'Accès refusé. Seuls les administrateurs peuvent créer des entités.');
                break;

            case 'edit_entities':
                // Seuls les admins peuvent modifier des entités structurelles
                abort(403, 'Accès refusé. Seuls les administrateurs peuvent modifier des entités.');
                break;

            case 'delete_entities':
                // Seuls les admins peuvent supprimer des entités structurelles
                abort(403, 'Accès refusé. Seuls les administrateurs peuvent supprimer des entités.');
                break;

            case 'view_assigned':
                // Les superviseurs peuvent voir leurs zones assignées
                return $next($request);
                break;

            case 'manage_results':
                // Les superviseurs peuvent gérer les résultats dans leurs zones
                return $next($request);
                break;

            default:
                // Permission non reconnue
                abort(403, 'Permission non reconnue.');
        }

        return $next($request);
    }
}