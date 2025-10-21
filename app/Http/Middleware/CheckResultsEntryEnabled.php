<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckResultsEntryEnabled
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Récupérer l'élection depuis la route
        $election = $request->route('election');
        
        if (!$election) {
            // Si pas d'élection dans la route, essayer de récupérer l'élection active
            $election = \App\Models\Election::where('is_active', true)->first();
        }
        
        if ($election && !$election->isResultsEntryEnabled()) {
            // Si la saisie des résultats est désactivée, rediriger avec un message
            return redirect()->back()->with('error', 'La saisie des résultats est actuellement désactivée par l\'administrateur.');
        }
        
        return $next($request);
    }
}