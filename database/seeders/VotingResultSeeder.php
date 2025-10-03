<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\VotingResult;
use App\Models\Election;
use App\Models\VotingOffice;
use App\Models\Candidate;

class VotingResultSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Trouver l'élection avec l'ID 4
        $election = Election::find(4);
        
        if (!$election) {
            $this->command->error('Élection avec ID 4 non trouvée');
            return;
        }

        // Trouver le premier bureau de vote
        $votingOffice = VotingOffice::first();
        
        if (!$votingOffice) {
            $this->command->error('Aucun bureau de vote trouvé');
            return;
        }

        $this->command->info('Création des résultats de test pour le bureau: ' . $votingOffice->name);

        // Récupérer les candidats de l'élection
        $candidates = Candidate::where('election_id', $election->id)->get();
        
        if ($candidates->count() == 0) {
            $this->command->error('Aucun candidat trouvé pour cette élection');
            return;
        }

        // Supprimer les anciens résultats s'ils existent
        VotingResult::where('voting_office_id', $votingOffice->id)->delete();

        // Données de test
        $totalRegisteredVoters = 500;
        $totalVoters = 450;
        $totalValidVotes = 400;
        $totalInvalidVotes = 50;

        // Répartition des voix entre les candidats
        $votesDistribution = [
            0 => 150, // Premier candidat
            1 => 120, // Deuxième candidat
            2 => 80,  // Troisième candidat
            3 => 50   // Quatrième candidat
        ];

        // Créer les résultats pour chaque candidat
        foreach ($candidates as $index => $candidate) {
            $votesReceived = $votesDistribution[$index] ?? 0;
            
            VotingResult::create([
                'election_id' => $election->id,
                'voting_office_id' => $votingOffice->id,
                'candidate_id' => $candidate->id,
                'votes_received' => $votesReceived,
                'total_registered_voters' => $totalRegisteredVoters,
                'total_voters' => $totalVoters,
                'total_valid_votes' => $totalValidVotes,
                'total_invalid_votes' => $totalInvalidVotes,
                'notes' => 'Résultats de test générés automatiquement',
                'created_by' => 1 // ID de l'utilisateur admin
            ]);

            $this->command->info("Résultat créé pour {$candidate->first_name} {$candidate->last_name}: {$votesReceived} voix");
        }

        // Mettre à jour le bureau de vote avec les statistiques
        // $votingOffice->update([
        //     'registered_voters' => $totalRegisteredVoters,
        //     'total_voters' => $totalVoters,
        //     'valid_votes' => $totalValidVotes,
        //     'invalid_votes' => $totalInvalidVotes,
        // ]);

        $this->command->info('Résultats de test créés avec succès !');
        $this->command->info("Statistiques: {$totalRegisteredVoters} inscrits, {$totalVoters} votants, {$totalValidVotes} suffrages exprimés, {$totalInvalidVotes} bulletins nuls");
    }
}