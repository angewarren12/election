<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use App\Models\Election;
use App\Models\Region;
use App\Models\Department;
use App\Models\Commune;
use App\Models\SousPrefecture;
use App\Models\VotingPlace;
use App\Models\VotingOffice;
use App\Models\UserGeographicAssignment;

class TestSupervisorsSeeder extends Seeder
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

        // Récupérer la région BAGOUE et le département BOUNDIALI
        $region = Region::where('name', 'LIKE', '%BAGOUE%')->first();
        $department = Department::where('name', 'LIKE', '%BOUNDIALI%')->where('region_id', $region->id)->first();
        $commune = Commune::where('name', 'LIKE', '%BOUNDIALI%')->where('department_id', $department->id)->first();
        $sousPrefecture = SousPrefecture::where('name', 'LIKE', '%BOUNDIALI%')->where('department_id', $department->id)->first();

        if (!$region || !$department || !$commune || !$sousPrefecture) {
            $this->command->error('Données géographiques manquantes pour BAGOUE/BOUNDIALI.');
            return;
        }

        // Créer les superviseurs de test
        $supervisors = [
            // 1. Superviseur Régional - BAGOUE
            [
                'name' => 'Superviseur Régional BAGOUE',
                'email' => 'region.supervisor@test.com',
                'role' => 'region_supervisor',
                'region_id' => $region->id,
                'department_id' => null,
                'commune_id' => null,
                'sous_prefecture_id' => null,
                'voting_place_id' => null,
                'voting_office_id' => null,
            ],
            
            // 2. Superviseur Départemental - BOUNDIALI
            [
                'name' => 'Superviseur Départemental BOUNDIALI',
                'email' => 'department.supervisor@test.com',
                'role' => 'department_supervisor',
                'region_id' => null,
                'department_id' => $department->id,
                'commune_id' => null,
                'sous_prefecture_id' => null,
                'voting_place_id' => null,
                'voting_office_id' => null,
            ],
            
            // 3. Superviseur Sous-Préfecture - BOUNDIALI
            [
                'name' => 'Superviseur Sous-Préfecture BOUNDIALI',
                'email' => 'sousprefecture.supervisor@test.com',
                'role' => 'sous_prefecture_supervisor',
                'region_id' => null,
                'department_id' => null,
                'commune_id' => null,
                'sous_prefecture_id' => $sousPrefecture->id,
                'voting_place_id' => null,
                'voting_office_id' => null,
            ],
            
            // 4. Superviseur Communal - BOUNDIALI
            [
                'name' => 'Superviseur Communal BOUNDIALI',
                'email' => 'commune.supervisor@test.com',
                'role' => 'commune_supervisor',
                'region_id' => null,
                'department_id' => null,
                'commune_id' => $commune->id,
                'sous_prefecture_id' => null,
                'voting_place_id' => null,
                'voting_office_id' => null,
            ],
            
            // 5. Superviseur Lieu de Vote - École Primaire Centre
            [
                'name' => 'Superviseur École Primaire Centre',
                'email' => 'votingplace.supervisor@test.com',
                'role' => 'voting_place_supervisor',
                'region_id' => null,
                'department_id' => null,
                'commune_id' => null,
                'sous_prefecture_id' => null,
                'voting_place_id' => null, // Sera défini plus tard
                'voting_office_id' => null,
            ],
            
            // 6. Superviseur Bureau de Vote
            [
                'name' => 'Superviseur Bureau de Vote',
                'email' => 'votingoffice.supervisor@test.com',
                'role' => 'voting_office_supervisor',
                'region_id' => null,
                'department_id' => null,
                'commune_id' => null,
                'sous_prefecture_id' => null,
                'voting_place_id' => null,
                'voting_office_id' => null, // Sera défini plus tard
            ]
        ];

        foreach ($supervisors as $supervisorData) {
            // Créer l'utilisateur
            $user = User::updateOrCreate(
                ['email' => $supervisorData['email']],
                [
                    'name' => $supervisorData['name'],
                    'password' => bcrypt('password123'),
                    'is_active' => true,
                ]
            );

            // Récupérer le rôle
            $role = Role::where('name', $supervisorData['role'])->first();
            if (!$role) {
                continue; // Passer au suivant si le rôle n'existe pas
            }

            // Créer l'assignation géographique
            $assignmentData = [
                'user_id' => $user->id,
                'election_id' => $election->id,
                'role_id' => $role->id,
                'region_id' => $supervisorData['region_id'],
                'department_id' => $supervisorData['department_id'],
                'commune_id' => $supervisorData['commune_id'],
                'sous_prefecture_id' => $supervisorData['sous_prefecture_id'],
                'voting_place_id' => $supervisorData['voting_place_id'],
                'voting_office_id' => $supervisorData['voting_office_id'],
                'is_active' => true,
                'assigned_at' => now(),
                'assigned_by' => 1, // Admin
            ];

            // Pour les superviseurs de lieu de vote et bureau de vote, récupérer les IDs
            if ($supervisorData['role'] === 'voting_place_supervisor' && !$supervisorData['voting_place_id']) {
                $votingPlace = VotingPlace::where('election_id', $election->id)->first();
                if ($votingPlace) {
                    $assignmentData['voting_place_id'] = $votingPlace->id;
                }
            }

            if ($supervisorData['role'] === 'voting_office_supervisor' && !$supervisorData['voting_office_id']) {
                $votingOffice = VotingOffice::whereHas('votingPlace', function($q) use ($election) {
                    $q->where('election_id', $election->id);
                })->first();
                if ($votingOffice) {
                    $assignmentData['voting_office_id'] = $votingOffice->id;
                }
            }

            UserGeographicAssignment::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'election_id' => $election->id,
                    'role_id' => $role->id,
                ],
                $assignmentData
            );

            $this->command->info("Superviseur créé : {$supervisorData['name']} ({$supervisorData['role']}) - {$supervisorData['email']}");
        }

        $this->command->info('Tous les superviseurs de test ont été créés avec succès !');
        $this->command->info('Mot de passe pour tous : password123');
        
        // Afficher un résumé
        $this->command->info("\n=== RÉSUMÉ DES SUPERVISEURS CRÉÉS ===");
        $this->command->info("1. Superviseur Régional BAGOUE - region.supervisor@test.com");
        $this->command->info("2. Superviseur Départemental BOUNDIALI - department.supervisor@test.com");
        $this->command->info("3. Superviseur Sous-Préfecture BOUNDIALI - sousprefecture.supervisor@test.com");
        $this->command->info("4. Superviseur Communal BOUNDIALI - commune.supervisor@test.com");
        $this->command->info("5. Superviseur Lieu de Vote - votingplace.supervisor@test.com");
        $this->command->info("6. Superviseur Bureau de Vote - votingoffice.supervisor@test.com");
    }
}