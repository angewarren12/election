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
        Schema::table('voting_results', function (Blueprint $table) {
            // Ajouter le champ total_registered_voters
            $table->integer('total_registered_voters')->default(0)->after('votes_received');
            
            // Supprimer le champ abstentions
            $table->dropColumn('abstentions');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('voting_results', function (Blueprint $table) {
            // Supprimer le champ total_registered_voters
            $table->dropColumn('total_registered_voters');
            
            // Remettre le champ abstentions
            $table->integer('abstentions')->default(0);
        });
    }
};