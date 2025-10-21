<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ElectionTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure idempotent seeding
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('election_types')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $electionTypes = [
            [
                'id' => 1,
                'name' => 'Présidentielle',
                'slug' => 'presidentielle',
                'description' => 'Élection du Président de la République',
                'is_active' => 1,
                'created_at' => '2025-10-09 23:47:39',
                'updated_at' => '2025-10-09 23:47:39'
            ],
            [
                'id' => 2,
                'name' => 'Législative',
                'slug' => 'legislative',
                'description' => 'Élection des députés à l\'Assemblée Nationale',
                'is_active' => 1,
                'created_at' => '2025-10-09 23:47:39',
                'updated_at' => '2025-10-09 23:47:39'
            ],
            [
                'id' => 3,
                'name' => 'Municipale',
                'slug' => 'municipale',
                'description' => 'Élection des conseillers municipaux et maires',
                'is_active' => 1,
                'created_at' => '2025-10-09 23:47:39',
                'updated_at' => '2025-10-09 23:47:39'
            ],
        ];

        DB::table('election_types')->insert($electionTypes);
    }
}
