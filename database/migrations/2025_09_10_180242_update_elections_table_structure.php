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
        Schema::table('elections', function (Blueprint $table) {
            // Supprimer les anciennes colonnes
            $table->dropColumn(['title', 'election_date', 'start_time', 'end_time']);
            
            // Ajouter les nouvelles colonnes
            $table->string('name')->after('id');
            $table->date('start_date')->after('election_type_id');
            $table->date('end_date')->after('start_date');
            
            // Mettre à jour le statut pour inclure 'archived'
            $table->dropColumn('status');
        });
        
        Schema::table('elections', function (Blueprint $table) {
            $table->enum('status', ['draft', 'active', 'completed', 'archived'])->default('draft')->after('end_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('elections', function (Blueprint $table) {
            // Restaurer les anciennes colonnes
            $table->dropColumn(['name', 'start_date', 'end_date', 'status']);
            
            $table->string('title')->after('id');
            $table->date('election_date')->after('election_type_id');
            $table->time('start_time')->default('08:00:00')->after('election_date');
            $table->time('end_time')->default('18:00:00')->after('start_time');
            $table->enum('status', ['draft', 'active', 'completed', 'cancelled'])->default('draft')->after('end_time');
        });
    }
};