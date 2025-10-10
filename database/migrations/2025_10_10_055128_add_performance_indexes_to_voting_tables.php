<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Index pour voting_results - requêtes les plus fréquentes
        Schema::table('voting_results', function (Blueprint $table) {
            // Index composite pour les requêtes par bureau de vote
            $table->index(['voting_office_id', 'created_at'], 'idx_voting_results_office_created');
            
            // Index pour les requêtes par élection
            $table->index(['election_id', 'votes_received'], 'idx_voting_results_election_votes');
            
            // Index pour les requêtes par candidat
            $table->index(['candidate_id', 'created_at'], 'idx_voting_results_candidate_created');
            
            // Index pour les statistiques générales (votes > 0)
            $table->index(['voting_office_id', 'votes_received'], 'idx_voting_results_office_votes');
        });

        // Index pour voting_offices
        Schema::table('voting_offices', function (Blueprint $table) {
            // Index pour les requêtes par lieu de vote
            $table->index(['voting_place_id', 'is_active'], 'idx_voting_offices_place_active');
            
            // Index pour les requêtes avec registered_voters
            $table->index(['registered_voters'], 'idx_voting_offices_registered_voters');
        });

        // Index pour voting_places
        Schema::table('voting_places', function (Blueprint $table) {
            // Index pour les requêtes par élection
            $table->index(['election_id'], 'idx_voting_places_election');
            
            // Index pour les requêtes par commune
            $table->index(['commune_id'], 'idx_voting_places_commune');
            
            // Index pour les requêtes par sous-préfecture
            $table->index(['sous_prefecture_id'], 'idx_voting_places_sous_prefecture');
        });

        // Index pour candidates
        Schema::table('candidates', function (Blueprint $table) {
            // Index pour les requêtes par élection
            $table->index(['election_id'], 'idx_candidates_election');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('voting_results', function (Blueprint $table) {
            $table->dropIndex('idx_voting_results_office_created');
            $table->dropIndex('idx_voting_results_election_votes');
            $table->dropIndex('idx_voting_results_candidate_created');
            $table->dropIndex('idx_voting_results_office_votes');
        });

        Schema::table('voting_offices', function (Blueprint $table) {
            $table->dropIndex('idx_voting_offices_place_active');
            $table->dropIndex('idx_voting_offices_registered_voters');
        });

        Schema::table('voting_places', function (Blueprint $table) {
            $table->dropIndex('idx_voting_places_election');
            $table->dropIndex('idx_voting_places_commune');
            $table->dropIndex('idx_voting_places_sous_prefecture');
        });

        Schema::table('candidates', function (Blueprint $table) {
            $table->dropIndex('idx_candidates_election');
        });
    }
};