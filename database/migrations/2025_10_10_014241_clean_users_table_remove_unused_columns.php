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
        // Vérifier et supprimer les contraintes de clés étrangères si elles existent
        $foreignKeys = [
            'users_region_id_foreign',
            'users_department_id_foreign', 
            'users_commune_id_foreign',
            'users_sous_prefecture_id_foreign'
        ];
        
        foreach ($foreignKeys as $foreignKey) {
            try {
                DB::statement("ALTER TABLE users DROP FOREIGN KEY {$foreignKey}");
            } catch (Exception $e) {
                // La contrainte n'existe pas, on continue
            }
        }
        
        Schema::table('users', function (Blueprint $table) {
            // Supprimer les colonnes
            $columnsToDrop = [];
            
            // Vérifier quelles colonnes existent avant de les supprimer
            $existingColumns = Schema::getColumnListing('users');
            
            $possibleColumns = [
                'role', 'region_id', 'department_id', 'commune_id', 
                'sous_prefecture_id', 'address', 'first_name', 'last_name'
            ];
            
            foreach ($possibleColumns as $column) {
                if (in_array($column, $existingColumns)) {
                    $columnsToDrop[] = $column;
                }
            }
            
            if (!empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Recréer les colonnes si nécessaire (pour rollback)
            $table->enum('role', ['admin', 'superviseur', 'agent'])->nullable();
            $table->unsignedBigInteger('region_id')->nullable();
            $table->unsignedBigInteger('department_id')->nullable();
            $table->unsignedBigInteger('commune_id')->nullable();
            $table->unsignedBigInteger('sous_prefecture_id')->nullable();
            $table->text('address')->nullable();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
        });
    }
};