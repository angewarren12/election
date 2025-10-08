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
        Schema::create('trend_record_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trend_record_id')->constrained('trend_records')->onDelete('cascade');
            $table->foreignId('trend_request_id')->constrained('trend_requests')->onDelete('cascade');
            $table->foreignId('voting_office_id')->constrained()->onDelete('cascade');
            
            // Qui a fait la modification
            $table->foreignId('modified_by')->constrained('users')->onDelete('cascade');
            $table->string('modifier_role'); // Role de celui qui modifie
            $table->unsignedBigInteger('modifier_zone_id')->nullable();
            $table->string('modifier_zone_type')->nullable();
            $table->tinyInteger('hierarchy_level'); // Niveau hiérarchique
            
            // Données enregistrées
            $table->timestamp('recorded_at');
            $table->integer('voters_count');
            $table->text('notes')->nullable();
            
            // Type de modification
            $table->enum('action_type', ['created', 'updated'])->default('created');
            
            // Valeurs précédentes (pour update)
            $table->integer('previous_voters_count')->nullable();
            $table->text('previous_notes')->nullable();
            
            $table->timestamp('created_at')->useCurrent();
            
            // Index pour performance
            $table->index('trend_record_id');
            $table->index('voting_office_id');
            $table->index('modified_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trend_record_history');
    }
};
