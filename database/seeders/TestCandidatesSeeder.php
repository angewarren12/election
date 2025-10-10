<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Election;
use App\Models\Candidate;

class TestCandidatesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupérer l'élection active
        $election = Election::where('is_active', true)->first();
        if (!$election) {
            $this->command->error('Aucune élection active trouvée.');
            return;
        }

        // Créer des candidats de test
        $candidates = [
            [
                'first_name' => 'Alassane',
                'last_name' => 'Ouattara',
                'political_party' => 'RHDP',
                'biography' => 'Candidat du Rassemblement des Houphouëtistes pour la Démocratie et la Paix',
                'candidate_number' => '01',
            ],
            [
                'first_name' => 'Henri Konan',
                'last_name' => 'Bédié',
                'political_party' => 'PDCI-RDA',
                'biography' => 'Candidat du Parti Démocratique de Côte d\'Ivoire - Rassemblement Démocratique Africain',
                'candidate_number' => '02',
            ],
            [
                'first_name' => 'Pascal Affi',
                'last_name' => 'N\'Guessan',
                'political_party' => 'FPI',
                'biography' => 'Candidat du Front Populaire Ivoirien',
                'candidate_number' => '03',
            ],
            [
                'first_name' => 'Kouadio Konan',
                'last_name' => 'Bertin',
                'political_party' => 'Indépendant',
                'biography' => 'Candidat indépendant',
                'candidate_number' => '04',
            ],
            [
                'first_name' => 'Marcel',
                'last_name' => 'Amon-Tanoh',
                'political_party' => 'Indépendant',
                'biography' => 'Candidat indépendant',
                'candidate_number' => '05',
            ],
            [
                'first_name' => 'Blé Goudé',
                'last_name' => 'Charles',
                'political_party' => 'Indépendant',
                'biography' => 'Candidat indépendant',
                'candidate_number' => '06',
            ]
        ];

        // Récupérer le premier bureau de vote pour assigner les candidats
        $votingOffice = \App\Models\VotingOffice::whereHas('votingPlace', function($q) use ($election) {
            $q->where('election_id', $election->id);
        })->first();

        foreach ($candidates as $candidateData) {
            Candidate::create([
                'first_name' => $candidateData['first_name'],
                'last_name' => $candidateData['last_name'],
                'political_party' => $candidateData['political_party'],
                'biography' => $candidateData['biography'],
                'candidate_number' => $candidateData['candidate_number'],
                'election_id' => $election->id,
                'voting_office_id' => $votingOffice ? $votingOffice->id : null,
                'is_active' => true,
            ]);

            $this->command->info("Candidat créé : {$candidateData['first_name']} {$candidateData['last_name']} ({$candidateData['political_party']})");
        }

        $this->command->info('Tous les candidats de test ont été créés avec succès !');
    }
}