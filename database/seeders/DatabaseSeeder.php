<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // Exécuter les seeders pour les données de base
        $this->call([
            RoleSeeder::class,
            ElectionTypeSeeder::class,
            CompleteHierarchySeeder::class,
            AdminUserSeeder::class,
            BagueVotingPlacesSeeder::class,
            TestSupervisorsSeeder::class,
            UpdateVotingOfficesPopulationSeeder::class,
        ]);
    }
}
