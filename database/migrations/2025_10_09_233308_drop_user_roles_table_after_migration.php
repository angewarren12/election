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
        // Supprimer la table user_roles après migration des données
        Schema::dropIfExists('user_roles');
        
        // Table user_roles supprimée - système simplifié vers user_geographic_assignments uniquement
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Recréer la table user_roles (structure de base)
        Schema::create('user_roles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('role_id')->constrained()->onDelete('cascade');
            $table->foreignId('election_id')->nullable()->constrained()->onDelete('cascade');
            $table->boolean('is_active')->default(true);
            $table->timestamp('assigned_at')->useCurrent();
            $table->foreignId('assigned_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            
            $table->index(['user_id', 'role_id', 'election_id']);
            $table->index(['user_id', 'is_active']);
        });
        
        // Table user_roles recréée (vide) - migration rollback
    }
};