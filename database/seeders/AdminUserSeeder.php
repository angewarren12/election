<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use App\Models\UserGeographicAssignment;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer l'administrateur
        $admin = User::updateOrCreate(
            ['email' => 'admin@election-ci.ci'],
            [
                'name' => 'Administrateur',
                'password' => Hash::make('password'),
                'phone' => '+225 20 30 40 50',
                'address' => 'Abidjan, Côte d\'Ivoire',
                'is_active' => true,
            ]
        );

        // Assigner le rôle admin via user_geographic_assignments
        $adminRole = Role::where('name', 'admin')->first();
        if ($adminRole) {
            // Récupérer ou créer une élection par défaut
            $election = \App\Models\Election::where('is_active', true)->first();
            if (!$election) {
                $election = \App\Models\Election::create([
                    'name' => 'Élection Présidentielle 2024',
                    'description' => 'Élection présidentielle de la République de Côte d\'Ivoire',
                    'start_date' => now()->addDays(7),
                    'end_date' => now()->addDays(8),
                    'status' => 'active',
                    'is_active' => true,
                    'election_type_id' => 1,
                ]);
            }

            // Créer l'assignation géographique pour l'admin
            UserGeographicAssignment::create([
                'user_id' => $admin->id,
                'election_id' => $election->id,
                'role_id' => $adminRole->id,
                'region_id' => null,
                'department_id' => null,
                'commune_id' => null,
                'sous_prefecture_id' => null,
                'voting_place_id' => null,
                'voting_office_id' => null,
                'is_active' => true,
                'assigned_at' => now(),
                'assigned_by' => 1,
            ]);
        }

        $this->command->info('Administrateur créé : admin@election-ci.ci (mot de passe: password)');
    }
}
