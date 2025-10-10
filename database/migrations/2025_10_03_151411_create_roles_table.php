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
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // admin, region_supervisor, department_supervisor, etc.
            $table->string('display_name'); // Admin, Superviseur Région, etc.
            $table->text('description')->nullable();
            $table->integer('level')->default(1); // Niveau hiérarchique (1=admin, 2=region, etc.)
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Insérer les rôles par défaut
        DB::table('roles')->insert([
            [
                'name' => 'admin',
                'display_name' => 'Administrateur',
                'description' => 'Accès complet au système',
                'level' => 1,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'region_supervisor',
                'display_name' => 'Superviseur Région',
                'description' => 'Supervise une ou plusieurs régions pour une élection',
                'level' => 2,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'department_supervisor',
                'display_name' => 'Superviseur Département',
                'description' => 'Supervise un ou plusieurs départements pour une élection',
                'level' => 3,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'sous_prefecture_supervisor',
                'display_name' => 'Superviseur Sous-Préfecture',
                'description' => 'Supervise une ou plusieurs sous-préfectures pour une élection',
                'level' => 4,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'commune_supervisor',
                'display_name' => 'Superviseur Commune',
                'description' => 'Supervise une ou plusieurs communes pour une élection',
                'level' => 5,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'voting_place_supervisor',
                'display_name' => 'Superviseur Lieu de Vote',
                'description' => 'Supervise un ou plusieurs lieux de vote pour une élection',
                'level' => 6,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'voting_office_supervisor',
                'display_name' => 'Superviseur Bureau de Vote',
                'description' => 'Supervise un ou plusieurs bureaux de vote pour une élection',
                'level' => 7,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
