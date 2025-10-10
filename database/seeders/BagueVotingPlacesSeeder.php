<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Region;
use App\Models\Department;
use App\Models\Commune;
use App\Models\SousPrefecture;
use App\Models\Election;
use App\Models\VotingPlace;
use App\Models\VotingOffice;

class BagueVotingPlacesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupérer ou créer l'élection active
        $election = Election::where('is_active', true)->first();
        if (!$election) {
            $election = Election::create([
                'name' => 'Élection Présidentielle 2024',
                'description' => 'Élection présidentielle de la République de Côte d\'Ivoire',
                'start_date' => now()->addDays(7),
                'end_date' => now()->addDays(8),
                'status' => 'active',
                'is_active' => true,
                'election_type_id' => 1, // Présidentielle
            ]);
            $this->command->info('Élection active créée.');
        }

        // Récupérer la région de la BAGOUE
        $region = Region::where('name', 'LIKE', '%BAGOUE%')->first();
        if (!$region) {
            $this->command->error('Région BAGOUE non trouvée.');
            return;
        }

        // Récupérer le département de BOUNDIALI
        $department = Department::where('name', 'LIKE', '%BOUNDIALI%')
            ->where('region_id', $region->id)
            ->first();
        if (!$department) {
            $this->command->error('Département BOUNDIALI non trouvé dans la région BAGOUE.');
            return;
        }

        // Récupérer ou créer la SOUS-PRÉFECTURE de BOUNDIALI
        $sousPrefecture = SousPrefecture::where('name', 'LIKE', '%BOUNDIALI%')
            ->where('department_id', $department->id)
            ->first();
        
        if (!$sousPrefecture) {
            $sousPrefecture = SousPrefecture::create([
                'name' => 'BOUNDIALI',
                'code' => 'BND-SP',
                'department_id' => $department->id,
                'is_active' => true,
            ]);
            $this->command->info('Sous-préfecture BOUNDIALI créée.');
        }

        // Récupérer ou créer la COMMUNE de BOUNDIALI
        $commune = Commune::where('name', 'LIKE', '%BOUNDIALI%')
            ->where('department_id', $department->id)
            ->first();
        
        if (!$commune) {
            $commune = Commune::create([
                'name' => 'BOUNDIALI',
                'code' => 'BND-CM',
                'department_id' => $department->id,
                'is_active' => true,
            ]);
            $this->command->info('Commune BOUNDIALI créée.');
        }

        // Créer des lieux de vote pour la SOUS-PRÉFECTURE de BOUNDIALI
        $this->createVotingPlacesForSousPrefecture($election, $sousPrefecture);

        // Créer des lieux de vote pour la COMMUNE de BOUNDIALI
        $this->createVotingPlacesForCommune($election, $commune);

        $this->command->info('Seeder BagueVotingPlacesSeeder terminé avec succès !');
    }

    private function createVotingPlacesForSousPrefecture($election, $sousPrefecture)
    {
        $votingPlacesData = [
            [
                'name' => 'École Primaire BOUNDIALI Centre',
                'address' => 'Centre-ville BOUNDIALI',
                'description' => 'École primaire du centre-ville de BOUNDIALI (Sous-préfecture)',
                'capacity' => 500,
                'voting_offices' => [
                    ['name' => 'Bureau 1 - École Primaire BOUNDIALI Centre', 'capacity' => 250],
                    ['name' => 'Bureau 2 - École Primaire BOUNDIALI Centre', 'capacity' => 250],
                ]
            ],
            [
                'name' => 'Lycée BOUNDIALI',
                'address' => 'Quartier Lycée, BOUNDIALI',
                'description' => 'Lycée de BOUNDIALI (Sous-préfecture)',
                'capacity' => 600,
                'voting_offices' => [
                    ['name' => 'Bureau 1 - Lycée BOUNDIALI', 'capacity' => 300],
                    ['name' => 'Bureau 2 - Lycée BOUNDIALI', 'capacity' => 300],
                ]
            ],
            [
                'name' => 'Centre Communautaire BOUNDIALI',
                'address' => 'Quartier Centre Communautaire, BOUNDIALI',
                'description' => 'Centre communautaire de BOUNDIALI (Sous-préfecture)',
                'capacity' => 400,
                'voting_offices' => [
                    ['name' => 'Bureau 1 - Centre Communautaire BOUNDIALI', 'capacity' => 200],
                    ['name' => 'Bureau 2 - Centre Communautaire BOUNDIALI', 'capacity' => 200],
                ]
            ]
        ];

        foreach ($votingPlacesData as $placeData) {
            $votingPlace = VotingPlace::create([
                'name' => $placeData['name'],
                'address' => $placeData['address'],
                'description' => $placeData['description'],
                'election_id' => $election->id,
                'sous_prefecture_id' => $sousPrefecture->id,
                'is_active' => true,
            ]);

            // Créer les bureaux de vote pour ce lieu
            foreach ($placeData['voting_offices'] as $officeData) {
                VotingOffice::create([
                    'name' => $officeData['name'],
                    'code' => strtoupper(substr($officeData['name'], 0, 10)) . '_' . rand(100, 999),
                    'max_voters' => $officeData['capacity'],
                    'voting_place_id' => $votingPlace->id,
                    'is_active' => true,
                ]);
            }

            $this->command->info("Lieu de vote '{$placeData['name']}' créé pour la sous-préfecture BOUNDIALI avec " . count($placeData['voting_offices']) . " bureaux.");
        }
    }

    private function createVotingPlacesForCommune($election, $commune)
    {
        $votingPlacesData = [
            [
                'name' => 'École Primaire BOUNDIALI Commune',
                'address' => 'Quartier Commune, BOUNDIALI',
                'description' => 'École primaire de la commune de BOUNDIALI',
                'capacity' => 450,
                'voting_offices' => [
                    ['name' => 'Bureau 1 - École Primaire BOUNDIALI Commune', 'capacity' => 225],
                    ['name' => 'Bureau 2 - École Primaire BOUNDIALI Commune', 'capacity' => 225],
                ]
            ],
            [
                'name' => 'Collège BOUNDIALI',
                'address' => 'Quartier Collège, BOUNDIALI',
                'description' => 'Collège de la commune de BOUNDIALI',
                'capacity' => 550,
                'voting_offices' => [
                    ['name' => 'Bureau 1 - Collège BOUNDIALI', 'capacity' => 275],
                    ['name' => 'Bureau 2 - Collège BOUNDIALI', 'capacity' => 275],
                ]
            ],
            [
                'name' => 'Mairie de BOUNDIALI',
                'address' => 'Hôtel de Ville, BOUNDIALI',
                'description' => 'Mairie de la commune de BOUNDIALI',
                'capacity' => 350,
                'voting_offices' => [
                    ['name' => 'Bureau 1 - Mairie de BOUNDIALI', 'capacity' => 175],
                    ['name' => 'Bureau 2 - Mairie de BOUNDIALI', 'capacity' => 175],
                ]
            ],
            [
                'name' => 'Centre de Santé BOUNDIALI',
                'address' => 'Quartier Santé, BOUNDIALI',
                'description' => 'Centre de santé de la commune de BOUNDIALI',
                'capacity' => 300,
                'voting_offices' => [
                    ['name' => 'Bureau 1 - Centre de Santé BOUNDIALI', 'capacity' => 150],
                    ['name' => 'Bureau 2 - Centre de Santé BOUNDIALI', 'capacity' => 150],
                ]
            ]
        ];

        foreach ($votingPlacesData as $placeData) {
            $votingPlace = VotingPlace::create([
                'name' => $placeData['name'],
                'address' => $placeData['address'],
                'description' => $placeData['description'],
                'election_id' => $election->id,
                'commune_id' => $commune->id,
                'is_active' => true,
            ]);

            // Créer les bureaux de vote pour ce lieu
            foreach ($placeData['voting_offices'] as $officeData) {
                VotingOffice::create([
                    'name' => $officeData['name'],
                    'code' => strtoupper(substr($officeData['name'], 0, 10)) . '_' . rand(100, 999),
                    'max_voters' => $officeData['capacity'],
                    'voting_place_id' => $votingPlace->id,
                    'is_active' => true,
                ]);
            }

            $this->command->info("Lieu de vote '{$placeData['name']}' créé pour la commune BOUNDIALI avec " . count($placeData['voting_offices']) . " bureaux.");
        }
    }
}