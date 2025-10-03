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
            // Renommer les champs existants
            $table->renameColumn('valid_votes', 'total_valid_votes');
            $table->renameColumn('invalid_votes', 'total_invalid_votes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('voting_results', function (Blueprint $table) {
            // Remettre les anciens noms
            $table->renameColumn('total_valid_votes', 'valid_votes');
            $table->renameColumn('total_invalid_votes', 'invalid_votes');
        });
    }
};