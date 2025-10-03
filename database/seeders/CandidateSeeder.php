<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Candidate;
use App\Models\Election;

class CandidateSeeder extends Seeder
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

        $this->command->info('Création des candidats pour l\'élection: ' . $election->name);

        $candidates = [
            [
                'first_name' => 'Jean',
                'last_name' => 'Kouassi',
                'nickname' => 'JK',
                'gender' => 'male',
                'birth_date' => '1975-03-15',
                'political_party' => 'PDCI',
                'phone' => '077123456',
                'email' => 'jean.kouassi@example.com',
                'address' => 'Abidjan, Côte d\'Ivoire',
                'biography' => 'Ancien ministre, expérience de 20 ans en politique',
                'election_id' => $election->id,
                'is_active' => true
            ],
            [
                'first_name' => 'Marie',
                'last_name' => 'Traoré',
                'nickname' => 'MT',
                'gender' => 'female',
                'birth_date' => '1980-07-22',
                'political_party' => 'FPI',
                'phone' => '077234567',
                'email' => 'marie.traore@example.com',
                'address' => 'Yamoussoukro, Côte d\'Ivoire',
                'biography' => 'Avocate, défenseure des droits de l\'homme',
                'election_id' => $election->id,
                'is_active' => true
            ],
            [
                'first_name' => 'Paul',
                'last_name' => 'Bamba',
                'nickname' => 'PB',
                'gender' => 'male',
                'birth_date' => '1972-11-08',
                'political_party' => null, // Indépendant
                'phone' => '077345678',
                'email' => 'paul.bamba@example.com',
                'address' => 'Bouaké, Côte d\'Ivoire',
                'biography' => 'Entrepreneur, candidat indépendant',
                'election_id' => $election->id,
                'is_active' => true
            ],
            [
                'first_name' => 'Fatou',
                'last_name' => 'Diabaté',
                'nickname' => 'FD',
                'gender' => 'female',
                'birth_date' => '1985-05-12',
                'political_party' => 'RHDP',
                'phone' => '077456789',
                'email' => 'fatou.diabate@example.com',
                'address' => 'San-Pédro, Côte d\'Ivoire',
                'biography' => 'Ingénieure, spécialiste en développement durable',
                'election_id' => $election->id,
                'is_active' => true
            ]
        ];

        foreach ($candidates as $candidateData) {
            $candidate = Candidate::create($candidateData);
            $this->command->info('Candidat créé: ' . $candidate->first_name . ' ' . $candidate->last_name);
        }

        $this->command->info('Candidats créés avec succès !');
    }
}