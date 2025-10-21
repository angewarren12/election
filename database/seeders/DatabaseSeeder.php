<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Exécuter les seeders dans l'ordre des dépendances
        $this->call([
            ElectionTypeSeeder::class,
            RegionSeeder::class,
            DepartmentSeeder::class,
            SousPrefectureSeeder::class,
            CommuneSeeder::class,
            ElectionSeeder::class,
            RoleSeeder::class,
            UserSeeder::class,
            VotingPlaceSeeder::class,
            VotingOfficeSeeder::class,
            CandidateSeeder::class,
            UserGeographicAssignmentSeeder::class,
            CountSessionSeeder::class,
            VotingResultSeeder::class,
            VotingCountSeeder::class,
        ]);
    }
}
