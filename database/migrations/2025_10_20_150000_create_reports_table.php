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
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('election_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('type'); // synthesis, detailed, geographic, comparative, participation, anomalies, executive
            $table->string('format'); // pdf, excel, csv, word
            $table->json('filters')->nullable(); // Filtres appliqués
            $table->string('file_path'); // Chemin vers le fichier généré
            $table->integer('file_size')->nullable(); // Taille en bytes
            $table->enum('status', ['pending', 'completed', 'failed'])->default('pending');
            $table->timestamp('generated_at')->nullable();
            $table->timestamps();
            
            // Index pour optimiser les requêtes
            $table->index(['election_id', 'user_id']);
            $table->index('status');
            $table->index(['type', 'format']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
