<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('voting_results', function (Blueprint $table) {
            // Colonnes de consolidation attendues par l'app
            if (!Schema::hasColumn('voting_results', 'total_registered_voters')) {
                $table->integer('total_registered_voters')->default(0)->after('votes_received');
            }
            if (!Schema::hasColumn('voting_results', 'total_voters')) {
                $table->integer('total_voters')->default(0)->after('total_registered_voters');
            }
            if (!Schema::hasColumn('voting_results', 'total_valid_votes')) {
                $table->integer('total_valid_votes')->default(0)->after('total_voters');
            }
            if (!Schema::hasColumn('voting_results', 'blank_votes')) {
                $table->integer('blank_votes')->default(0)->after('total_valid_votes');
            }
            if (!Schema::hasColumn('voting_results', 'total_invalid_votes')) {
                $table->integer('total_invalid_votes')->default(0)->after('blank_votes');
            }

            // Indexes utiles aux agrégations
            $table->index(['election_id']);
            $table->index(['voting_office_id']);
            $table->index(['candidate_id']);
            $table->index(['voting_office_id', 'candidate_id', 'created_at'], 'vr_office_candidate_created_idx');
        });
    }

    public function down(): void
    {
        Schema::table('voting_results', function (Blueprint $table) {
            // On ne drop pas les colonnes pour éviter perte de données; on supprime uniquement les indexes ajoutés
            $table->dropIndex(['election_id']);
            $table->dropIndex(['voting_office_id']);
            $table->dropIndex(['candidate_id']);
            $table->dropIndex('vr_office_candidate_created_idx');
        });
    }
};


