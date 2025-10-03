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
        // Étape 1: Ajouter sous_prefecture_id à la table communes
        Schema::table('communes', function (Blueprint $table) {
            $table->foreignId('sous_prefecture_id')->nullable()->after('department_id')->constrained()->onDelete('cascade');
        });

        // Étape 2: Supprimer sous_prefecture_id de la table voting_places
        Schema::table('voting_places', function (Blueprint $table) {
            $table->dropForeign(['sous_prefecture_id']);
            $table->dropColumn('sous_prefecture_id');
        });

        // Étape 3: Ajouter election_id à voting_places si elle n'existe pas déjà
        if (!Schema::hasColumn('voting_places', 'election_id')) {
            Schema::table('voting_places', function (Blueprint $table) {
                $table->foreignId('election_id')->nullable()->after('id')->constrained()->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Rollback: Remettre sous_prefecture_id dans voting_places
        Schema::table('voting_places', function (Blueprint $table) {
            $table->foreignId('sous_prefecture_id')->nullable()->constrained()->onDelete('cascade');
        });

        // Rollback: Supprimer sous_prefecture_id de communes
        Schema::table('communes', function (Blueprint $table) {
            $table->dropForeign(['sous_prefecture_id']);
            $table->dropColumn('sous_prefecture_id');
        });
    }
};