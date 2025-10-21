<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $elections = \App\Models\Election::all();
        
        foreach ($elections as $election) {
            // Vérifier si l'élection a déjà une session
            $hasSession = \App\Models\CountSession::where('election_id', $election->id)->exists();
            
            if (!$hasSession) {
                \App\Models\CountSession::create([
                    'election_id' => $election->id,
                    'session_name' => 'Session ' . $election->name,
                    'start_time' => $election->start_date ?? $election->created_at,
                    'end_time' => $election->status === 'completed' ? ($election->end_date ?? now()) : null,
                    'status' => $election->status === 'completed' ? 'completed' : 'active',
                    'description' => 'Session de comptage pour ' . $election->name,
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Ne rien faire - on ne supprime pas les sessions créées
        // car elles peuvent contenir des données de comptage importantes
    }
};
