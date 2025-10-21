<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserGeographicAssignmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('user_geographic_assignments')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $assignments = [
            ['id' => 1, 'user_id' => 1, 'election_id' => 1, 'role_id' => 1, 'region_id' => null, 'department_id' => null, 'commune_id' => null, 'sous_prefecture_id' => null, 'voting_place_id' => null, 'voting_office_id' => null, 'is_active' => 1, 'assigned_at' => '2025-10-09 23:47:40', 'assigned_by' => 1, 'created_at' => '2025-10-09 23:47:40', 'updated_at' => '2025-10-09 23:47:40'],
            ['id' => 2, 'user_id' => 15, 'election_id' => 1, 'role_id' => 1, 'region_id' => null, 'department_id' => null, 'commune_id' => null, 'sous_prefecture_id' => null, 'voting_place_id' => null, 'voting_office_id' => null, 'is_active' => 1, 'assigned_at' => '2025-10-09 23:47:40', 'assigned_by' => 1, 'created_at' => '2025-10-09 23:47:40', 'updated_at' => '2025-10-09 23:47:40'],
            ['id' => 4, 'user_id' => 18, 'election_id' => 1, 'role_id' => 5, 'region_id' => null, 'department_id' => null, 'commune_id' => 4, 'sous_prefecture_id' => null, 'voting_place_id' => null, 'voting_office_id' => null, 'is_active' => 1, 'assigned_at' => '2025-10-11 16:47:36', 'assigned_by' => null, 'created_at' => '2025-10-11 14:47:36', 'updated_at' => '2025-10-11 14:47:36'],
            ['id' => 5, 'user_id' => 19, 'election_id' => 1, 'role_id' => 4, 'region_id' => null, 'department_id' => null, 'commune_id' => null, 'sous_prefecture_id' => 6, 'voting_place_id' => null, 'voting_office_id' => null, 'is_active' => 1, 'assigned_at' => '2025-10-11 16:49:27', 'assigned_by' => null, 'created_at' => '2025-10-11 14:49:27', 'updated_at' => '2025-10-11 14:49:27'],
            ['id' => 6, 'user_id' => 20, 'election_id' => 1, 'role_id' => 6, 'region_id' => 3, 'department_id' => 2, 'commune_id' => 4, 'sous_prefecture_id' => null, 'voting_place_id' => 3, 'voting_office_id' => null, 'is_active' => 1, 'assigned_at' => '2025-10-12 08:03:33', 'assigned_by' => null, 'created_at' => '2025-10-12 06:03:33', 'updated_at' => '2025-10-12 06:03:33'],
            ['id' => 7, 'user_id' => 21, 'election_id' => 1, 'role_id' => 5, 'region_id' => null, 'department_id' => null, 'commune_id' => 4, 'sous_prefecture_id' => null, 'voting_place_id' => null, 'voting_office_id' => null, 'is_active' => 1, 'assigned_at' => '2025-10-12 08:45:19', 'assigned_by' => null, 'created_at' => '2025-10-12 06:45:19', 'updated_at' => '2025-10-12 06:45:19'],
        ];

        DB::table('user_geographic_assignments')->insert($assignments);
    }
}

