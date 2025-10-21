<?php

namespace App\Http\Controllers;

use App\Models\Election;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ResultsAccessController extends Controller
{
    /**
     * Enable results entry for an election (Admin only).
     */
    public function enable(Election $election)
    {
        if (!Auth::user()->isAdmin()) {
            return response()->json(['error' => 'Accès non autorisé'], 403);
        }

        $election->enableResultsEntry();
        
        return response()->json([
            'success' => true,
            'message' => 'Saisie des résultats activée pour l\'élection ' . $election->name,
            'enabled_at' => $election->results_entry_enabled_at->format('d/m/Y H:i:s'),
            'enabled_by' => Auth::user()->name
        ]);
    }

    /**
     * Disable results entry for an election (Admin only).
     */
    public function disable(Election $election)
    {
        if (!Auth::user()->isAdmin()) {
            return response()->json(['error' => 'Accès non autorisé'], 403);
        }

        $election->disableResultsEntry();
        
        return response()->json([
            'success' => true,
            'message' => 'Saisie des résultats désactivée pour l\'élection ' . $election->name
        ]);
    }

    /**
     * Toggle results entry status for an election (Admin only).
     */
    public function toggle(Election $election)
    {
        if (!Auth::user()->isAdmin()) {
            return response()->json(['error' => 'Accès non autorisé'], 403);
        }

        if ($election->isResultsEntryEnabled()) {
            $election->disableResultsEntry();
            $message = 'Saisie des résultats désactivée';
            $enabled = false;
        } else {
            $election->enableResultsEntry();
            $message = 'Saisie des résultats activée';
            $enabled = true;
        }
        
        return response()->json([
            'success' => true,
            'message' => $message . ' pour l\'élection ' . $election->name,
            'enabled' => $enabled,
            'enabled_at' => $election->results_entry_enabled_at?->format('d/m/Y H:i:s'),
            'enabled_by' => $election->resultsEntryEnabledBy?->name
        ]);
    }

    /**
     * Get the current status of results entry for an election.
     */
    public function status(Election $election)
    {
        return response()->json([
            'enabled' => $election->isResultsEntryEnabled(),
            'enabled_at' => $election->results_entry_enabled_at?->format('d/m/Y H:i:s'),
            'enabled_by' => $election->resultsEntryEnabledBy?->name
        ]);
    }
}