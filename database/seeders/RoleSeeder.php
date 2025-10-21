<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure idempotent seeding
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('roles')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $roles = [
            ['id' => 1, 'name' => 'admin', 'display_name' => 'Administrateur', 'description' => 'Accès complet au système', 'level' => 1, 'is_active' => 1, 'created_at' => '2025-10-09 23:47:33', 'updated_at' => '2025-10-09 23:47:33'],
            ['id' => 2, 'name' => 'region_supervisor', 'display_name' => 'Superviseur Régional', 'description' => 'Supervise une ou plusieurs régions', 'level' => 2, 'is_active' => 1, 'created_at' => '2025-10-09 23:47:33', 'updated_at' => '2025-10-09 23:47:39'],
            ['id' => 3, 'name' => 'department_supervisor', 'display_name' => 'Superviseur Départemental', 'description' => 'Supervise un ou plusieurs départements', 'level' => 3, 'is_active' => 1, 'created_at' => '2025-10-09 23:47:33', 'updated_at' => '2025-10-09 23:47:39'],
            ['id' => 4, 'name' => 'sous_prefecture_supervisor', 'display_name' => 'Superviseur Sous-Préfecture', 'description' => 'Supervise une ou plusieurs sous-préfectures', 'level' => 4, 'is_active' => 1, 'created_at' => '2025-10-09 23:47:33', 'updated_at' => '2025-10-09 23:47:39'],
            ['id' => 5, 'name' => 'commune_supervisor', 'display_name' => 'Superviseur Communal', 'description' => 'Supervise une ou plusieurs communes', 'level' => 5, 'is_active' => 1, 'created_at' => '2025-10-09 23:47:33', 'updated_at' => '2025-10-09 23:47:39'],
            ['id' => 6, 'name' => 'voting_place_supervisor', 'display_name' => 'Superviseur de Lieu de Vote', 'description' => 'Supervise un ou plusieurs lieux de vote', 'level' => 6, 'is_active' => 1, 'created_at' => '2025-10-09 23:47:33', 'updated_at' => '2025-10-09 23:47:39'],
            ['id' => 7, 'name' => 'voting_office_supervisor', 'display_name' => 'Superviseur de Bureau de Vote', 'description' => 'Supervise un ou plusieurs bureaux de vote', 'level' => 7, 'is_active' => 1, 'created_at' => '2025-10-09 23:47:33', 'updated_at' => '2025-10-09 23:47:39'],
        ];

        DB::table('roles')->insert($roles);
    }
}
