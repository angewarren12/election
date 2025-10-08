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
        Schema::create('user_geographic_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('election_id')->constrained()->onDelete('cascade');
            $table->foreignId('role_id')->constrained()->onDelete('cascade');
            
            // Assignations géographiques (une seule peut être non-null selon le rôle)
            $table->foreignId('region_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('department_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('commune_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('sous_prefecture_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('voting_place_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('voting_office_id')->nullable()->constrained()->onDelete('cascade');
            
            $table->boolean('is_active')->default(true);
            $table->timestamp('assigned_at')->useCurrent();
            $table->foreignId('assigned_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            
            // Index pour optimiser les requêtes
            $table->index(['user_id', 'election_id', 'role_id']);
            $table->index(['user_id', 'is_active']);
            $table->index(['election_id', 'region_id']);
            $table->index(['election_id', 'department_id']);
            $table->index(['election_id', 'commune_id']);
            $table->index(['election_id', 'voting_place_id']);
            $table->index(['election_id', 'voting_office_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_geographic_assignments');
    }
};
