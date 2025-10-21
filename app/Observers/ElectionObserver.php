<?php

namespace App\Observers;

use App\Models\Election;
use App\Models\CountSession;

class ElectionObserver
{
    /**
     * Handle the Election "created" event.
     */
    public function created(Election $election): void
    {
        // Créer automatiquement UNE session de comptage pour cette élection
        CountSession::create([
            'election_id' => $election->id,
            'session_name' => 'Session ' . $election->name,
            'start_time' => $election->start_date ?? now(),
            'status' => 'active',
            'description' => 'Session de comptage pour ' . $election->name,
        ]);
    }

    /**
     * Handle the Election "updated" event.
     */
    public function updated(Election $election): void
    {
        // Commenté: Pour une élection d'un jour, pas besoin de terminer automatiquement la session
        // La session reste active et peut être consultée/utilisée même après l'élection
        
        // if ($election->status === 'completed' && $election->wasChanged('status')) {
        //     $session = CountSession::where('election_id', $election->id)->first();
        //     if ($session && $session->status === 'active') {
        //         $session->completeWithElection();
        //     }
        // }
    }

    /**
     * Handle the Election "deleted" event.
     */
    public function deleted(Election $election): void
    {
        // La session sera supprimée automatiquement via cascade dans la migration
    }
}

