<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use App\Models\Election;
use App\Models\UserRole;
use App\Models\UserGeographicAssignment;

class UserRoleAssignmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupérer les rôles
        $adminRole = Role::where('name', 'admin')->first();
        $votingOfficeSupervisorRole = Role::where('name', 'voting_office_supervisor')->first();
        $votingPlaceSupervisorRole = Role::where('name', 'voting_place_supervisor')->first();
        $communeSupervisorRole = Role::where('name', 'commune_supervisor')->first();

        // Récupérer la première élection
        $election = Election::first();
        
        if (!$election) {
            $this->command->warn('Aucune élection trouvée. Créez d\'abord une élection.');
            return;
        }

        // Assigner le rôle admin à l'utilisateur admin existant
        $adminUser = User::where('email', 'admin@election.ci')->first();
        if ($adminUser && $adminRole) {
            UserRole::updateOrCreate(
                [
                    'user_id' => $adminUser->id,
                    'role_id' => $adminRole->id,
                    'election_id' => $election->id,
                ],
                [
                    'is_active' => true,
                    'assigned_by' => $adminUser->id,
                ]
            );
        }

        // Créer un superviseur de bureau de vote
        $votingOfficeSupervisor = User::updateOrCreate(
            ['email' => 'superviseur.bureau@election.ci'],
            [
                'name' => 'Superviseur Bureau de Vote',
                'password' => bcrypt('password'),
                'is_active' => true,
            ]
        );

        if ($votingOfficeSupervisorRole) {
            // Assigner le rôle
            $userRole = UserRole::updateOrCreate(
                [
                    'user_id' => $votingOfficeSupervisor->id,
                    'role_id' => $votingOfficeSupervisorRole->id,
                    'election_id' => $election->id,
                ],
                [
                    'is_active' => true,
                    'assigned_by' => $adminUser ? $adminUser->id : 1,
                ]
            );

            // Assigner à un bureau de vote spécifique (le premier disponible)
            $votingOffice = \App\Models\VotingOffice::whereHas('votingPlace', function($query) use ($election) {
                $query->where('election_id', $election->id);
            })->first();

            if ($votingOffice) {
                UserGeographicAssignment::updateOrCreate(
                    [
                        'user_id' => $votingOfficeSupervisor->id,
                        'election_id' => $election->id,
                        'voting_office_id' => $votingOffice->id,
                    ],
                    [
                        'role_id' => $votingOfficeSupervisorRole->id,
                        'is_active' => true,
                        'assigned_by' => $adminUser ? $adminUser->id : 1,
                    ]
                );
            }
        }

        // Créer un superviseur de lieu de vote
        $votingPlaceSupervisor = User::updateOrCreate(
            ['email' => 'superviseur.lieu@election.ci'],
            [
                'name' => 'Superviseur Lieu de Vote',
                'password' => bcrypt('password'),
                'is_active' => true,
            ]
        );

        if ($votingPlaceSupervisorRole) {
            // Assigner le rôle
            UserRole::updateOrCreate(
                [
                    'user_id' => $votingPlaceSupervisor->id,
                    'role_id' => $votingPlaceSupervisorRole->id,
                    'election_id' => $election->id,
                ],
                [
                    'is_active' => true,
                    'assigned_by' => $adminUser ? $adminUser->id : 1,
                ]
            );

            // Assigner à un lieu de vote spécifique (le premier disponible)
            $votingPlace = \App\Models\VotingPlace::where('election_id', $election->id)->first();

            if ($votingPlace) {
                UserGeographicAssignment::updateOrCreate(
                    [
                        'user_id' => $votingPlaceSupervisor->id,
                        'election_id' => $election->id,
                        'voting_place_id' => $votingPlace->id,
                    ],
                    [
                        'role_id' => $votingPlaceSupervisorRole->id,
                        'is_active' => true,
                        'assigned_by' => $adminUser ? $adminUser->id : 1,
                    ]
                );
            }
        }

        // Créer un superviseur communal
        $communeSupervisor = User::updateOrCreate(
            ['email' => 'superviseur.commune@election.ci'],
            [
                'name' => 'Superviseur Communal',
                'password' => bcrypt('password'),
                'is_active' => true,
            ]
        );

        if ($communeSupervisorRole) {
            // Assigner le rôle
            UserRole::updateOrCreate(
                [
                    'user_id' => $communeSupervisor->id,
                    'role_id' => $communeSupervisorRole->id,
                    'election_id' => $election->id,
                ],
                [
                    'is_active' => true,
                    'assigned_by' => $adminUser ? $adminUser->id : 1,
                ]
            );

            // Assigner à une commune spécifique (la première disponible)
            $commune = \App\Models\Commune::first();

            if ($commune) {
                UserGeographicAssignment::updateOrCreate(
                    [
                        'user_id' => $communeSupervisor->id,
                        'election_id' => $election->id,
                        'commune_id' => $commune->id,
                    ],
                    [
                        'role_id' => $communeSupervisorRole->id,
                        'is_active' => true,
                        'assigned_by' => $adminUser ? $adminUser->id : 1,
                    ]
                );
            }
        }

        $this->command->info('Assignations de rôles créées avec succès !');
        $this->command->info('Utilisateurs créés :');
        $this->command->info('- superviseur.bureau@election.ci (mot de passe: password)');
        $this->command->info('- superviseur.lieu@election.ci (mot de passe: password)');
        $this->command->info('- superviseur.commune@election.ci (mot de passe: password)');
    }
}
