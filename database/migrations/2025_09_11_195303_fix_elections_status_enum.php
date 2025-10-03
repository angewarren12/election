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
            // Modifier la colonne status pour inclure toutes les valeurs
            $table->enum('status', ['draft', 'active', 'completed', 'archived'])
                  ->default('draft')
                  ->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('elections', function (Blueprint $table) {
            // Revenir à l'ancien ENUM
            $table->enum('status', ['draft', 'active'])
                  ->default('draft')
                  ->change();
        });
    }
};
