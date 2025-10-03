<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Commune;
use App\Models\SousPrefecture;
use App\Models\VotingPlace;
use Illuminate\Support\Facades\DB;

class MigrateHierarchyData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'hierarchy:migrate-data';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrate existing data to the new hierarchy structure';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🚀 Starting hierarchy data migration...');
        
        try {
            DB::beginTransaction();
            
            // Étape 1: Assigner les communes aux sous-préfectures
            $this->migrateCommunesToSousPrefectures();
            
            // Étape 2: Nettoyer les relations voting_places
            $this->cleanVotingPlacesRelations();
            
            DB::commit();
            
            $this->info('✅ Hierarchy data migration completed successfully!');
            
        } catch (\Exception $e) {
            DB::rollback();
            $this->error('❌ Migration failed: ' . $e->getMessage());
            return 1;
        }
        
        return 0;
    }
    
    /**
     * Migrate communes to sous-prefectures
     */
    private function migrateCommunesToSousPrefectures()
    {
        $this->info('📋 Migrating communes to sous-prefectures...');
        
        // Récupérer toutes les communes qui n'ont pas encore de sous-préfecture
        $communesWithoutSousPrefecture = Commune::whereNull('sous_prefecture_id')->get();
        
        $this->info("Found {$communesWithoutSousPrefecture->count()} communes without sous-prefecture");
        
        foreach ($communesWithoutSousPrefecture as $commune) {
            // Trouver une sous-préfecture dans le même département
            $sousPrefecture = SousPrefecture::where('department_id', $commune->department_id)->first();
            
            if ($sousPrefecture) {
                $commune->update(['sous_prefecture_id' => $sousPrefecture->id]);
                $this->line("  ✓ Assigned commune '{$commune->name}' to sous-prefecture '{$sousPrefecture->name}'");
            } else {
                $this->warn("  ⚠ No sous-prefecture found for commune '{$commune->name}' in department '{$commune->department->name}'");
            }
        }
        
        $this->info('✅ Commune migration completed');
    }
    
    /**
     * Clean voting places relations
     */
    private function cleanVotingPlacesRelations()
    {
        $this->info('🧹 Cleaning voting places relations...');
        
        // Vérifier que toutes les communes ont une sous-préfecture
        $communesWithoutSousPrefecture = Commune::whereNull('sous_prefecture_id')->count();
        
        if ($communesWithoutSousPrefecture > 0) {
            $this->warn("⚠ {$communesWithoutSousPrefecture} communes still don't have a sous-prefecture assigned");
        } else {
            $this->info('✅ All communes have been assigned to sous-prefectures');
        }
        
        // Vérifier que toutes les communes ont une commune assignée
        $votingPlacesWithoutCommune = VotingPlace::whereNull('commune_id')->count();
        
        if ($votingPlacesWithoutCommune > 0) {
            $this->warn("⚠ {$votingPlacesWithoutCommune} voting places don't have a commune assigned");
        } else {
            $this->info('✅ All voting places have been assigned to communes');
        }
    }
}