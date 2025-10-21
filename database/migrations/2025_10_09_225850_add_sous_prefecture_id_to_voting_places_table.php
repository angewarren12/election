<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('voting_places', function (Blueprint $table) {
            $table->foreignId('sous_prefecture_id')->nullable()->after('commune_id')->constrained()->onDelete('cascade');
        });
        
        // Compatibilité SQLite: pas de CHECK via ALTER TABLE portable.
        // La contrainte est validée applicativement (modèle/validation). On évite les statements bruts pour les tests SQLite.
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Rien à supprimer côté SQLite (pas de contrainte ajoutée).
        
        Schema::table('voting_places', function (Blueprint $table) {
            $table->dropForeign(['sous_prefecture_id']);
            $table->dropColumn('sous_prefecture_id');
        });
    }
};