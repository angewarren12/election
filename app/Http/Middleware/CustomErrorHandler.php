<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CustomErrorHandler
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Si la réponse est une erreur 404, rediriger vers notre page personnalisée
        if ($response->getStatusCode() === 404) {
            return response()->view('errors.404', [], 404);
        }

        // Si la réponse est une erreur 500, rediriger vers notre page personnalisée
        if ($response->getStatusCode() === 500) {
            return response()->view('errors.500', [], 500);
        }

        // Si la réponse est une erreur 403, rediriger vers notre page personnalisée
        if ($response->getStatusCode() === 403) {
            return response()->view('errors.403', [], 403);
        }

        // Si la réponse est une erreur 419 (CSRF), rediriger vers notre page personnalisée
        if ($response->getStatusCode() === 419) {
            return response()->view('errors.419', [], 419);
        }

        // Si la réponse est une erreur 429 (Too Many Requests), rediriger vers notre page personnalisée
        if ($response->getStatusCode() === 429) {
            return response()->view('errors.429', [], 429);
        }

        return $response;
    }
}