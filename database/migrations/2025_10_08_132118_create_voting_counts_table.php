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
        Schema::create('voting_counts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('voting_office_id')->constrained('voting_offices')->onDelete('cascade');
            $table->foreignId('counted_by')->constrained('users')->onDelete('cascade');
            $table->integer('count_value')->default(1); // nombre de votants comptés (toujours 1 pour chaque clic)
            $table->timestamp('counted_at'); // heure exacte du comptage
            $table->text('notes')->nullable(); // observations optionnelles
            $table->foreignId('count_session_id')->nullable()->constrained('count_sessions')->onDelete('set null');
            $table->timestamps();
            
            // Index pour les requêtes fréquentes
            $table->index(['voting_office_id', 'counted_at']);
            $table->index(['counted_by', 'counted_at']);
            $table->index('counted_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('voting_counts');
    }
};