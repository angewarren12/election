<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\VotingOffice;
use Faker\Factory as Faker;

class UpdateVotingOfficesPopulationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('fr_FR');
        
        echo "📊 Mise à jour de la population électorale des bureaux de vote...\n";
        
        $votingOffices = VotingOffice::all();
        $updatedCount = 0;
        
        foreach ($votingOffices as $office) {
            // Générer une population électorale réaliste entre 200 et 800 électeurs
            $registeredVoters = $faker->numberBetween(200, 800);
            
            // Assurer que le nombre d'électeurs enregistrés est cohérent avec max_voters
            if ($office->max_voters > 0 && $registeredVoters > $office->max_voters) {
                $registeredVoters = $office->max_voters;
            }
            
            $office->update([
                'registered_voters' => $registeredVoters
            ]);
            
            $updatedCount++;
            echo "   ✅ Bureau '{$office->name}': {$registeredVoters} électeurs\n";
        }
        
        echo "\n🎉 Mise à jour terminée !\n";
        echo "   📈 {$updatedCount} bureaux de vote mis à jour\n";
        echo "   👥 Population électorale totale: " . $votingOffices->sum('registered_voters') . " électeurs\n";
        
        // Afficher quelques statistiques
        $avgPopulation = $votingOffices->avg('registered_voters');
        $minPopulation = $votingOffices->min('registered_voters');
        $maxPopulation = $votingOffices->max('registered_voters');
        
        echo "\n📊 Statistiques de population électorale:\n";
        echo "   📊 Moyenne: " . round($avgPopulation, 1) . " électeurs\n";
        echo "   📉 Minimum: {$minPopulation} électeurs\n";
        echo "   📈 Maximum: {$maxPopulation} électeurs\n";
    }
}



