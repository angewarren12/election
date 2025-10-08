<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'admin',
                'display_name' => 'Administrateur',
                'description' => 'Accès complet au système',
                'level' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'region_supervisor',
                'display_name' => 'Superviseur Régional',
                'description' => 'Supervise une ou plusieurs régions',
                'level' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'department_supervisor',
                'display_name' => 'Superviseur Départemental',
                'description' => 'Supervise un ou plusieurs départements',
                'level' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'commune_supervisor',
                'display_name' => 'Superviseur Communal',
                'description' => 'Supervise une ou plusieurs communes',
                'level' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'voting_place_supervisor',
                'display_name' => 'Superviseur de Lieu de Vote',
                'description' => 'Supervise un ou plusieurs lieux de vote',
                'level' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'voting_office_supervisor',
                'display_name' => 'Superviseur de Bureau de Vote',
                'description' => 'Supervise un ou plusieurs bureaux de vote',
                'level' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($roles as $roleData) {
            Role::updateOrCreate(
                ['name' => $roleData['name']],
                $roleData
            );
        }
    }
}
                'display_name' => 'Administrateur',
                'description' => 'Accès complet au système',
                'level' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'region_supervisor',
                'display_name' => 'Superviseur Régional',
                'description' => 'Supervise une ou plusieurs régions',
                'level' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'department_supervisor',
                'display_name' => 'Superviseur Départemental',
                'description' => 'Supervise un ou plusieurs départements',
                'level' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'commune_supervisor',
                'display_name' => 'Superviseur Communal',
                'description' => 'Supervise une ou plusieurs communes',
                'level' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'voting_place_supervisor',
                'display_name' => 'Superviseur de Lieu de Vote',
                'description' => 'Supervise un ou plusieurs lieux de vote',
                'level' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'voting_office_supervisor',
                'display_name' => 'Superviseur de Bureau de Vote',
                'description' => 'Supervise un ou plusieurs bureaux de vote',
                'level' => 6,
                'is_active' => true,
            ],
        ];
        foreach ($roles as $roleData) {
            Role::updateOrCreate(
                ['name' => $roleData['name']],
                $roleData
            );
        }
    }
}
