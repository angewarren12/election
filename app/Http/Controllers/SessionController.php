<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SessionController extends Controller
{
    /**
     * Vérifie l'état de la session
     * 
     * Route API pour vérifier si la session est toujours active
     */
    public function checkSession(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'active' => false,
                'message' => 'Session expirée',
                'session_expired' => true
            ], 401);
        }

        // Mettre à jour l'activité de la session
        session(['last_activity' => time()]);

        return response()->json([
            'active' => true,
            'user' => [
                'id' => Auth::id(),
                'name' => Auth::user()->name,
                'email' => Auth::user()->email,
            ],
            'session_lifetime' => config('session.lifetime') * 60, // en secondes
            'last_activity' => session('last_activity')
        ]);
    }

    /**
     * Rafraîchit la session
     * 
     * Permet de prolonger la session sans recharger la page
     */
    public function refreshSession(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Session expirée',
                'session_expired' => true
            ], 401);
        }

        // Régénérer la session pour la sécurité
        $request->session()->regenerate();
        session(['last_activity' => time()]);

        return response()->json([
            'success' => true,
            'message' => 'Session rafraîchie avec succès',
            'session_lifetime' => config('session.lifetime') * 60
        ]);
    }

    /**
     * Prolonge la session
     * 
     * Endpoint appelé automatiquement par l'activité utilisateur
     */
    public function keepAlive(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'session_expired' => true
            ], 401);
        }

        session(['last_activity' => time()]);

        return response()->json([
            'success' => true,
            'timestamp' => time()
        ]);
    }
}


