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
        // Étape 1: Migrer les données de user_roles vers user_geographic_assignments
        // pour les utilisateurs qui n'ont pas encore d'assignation géographique
        
        // Migration des données user_roles vers user_geographic_assignments
        
        // Récupérer tous les user_roles qui n'ont pas d'assignation géographique correspondante
        $userRolesWithoutGeo = DB::table('user_roles')
            ->leftJoin('user_geographic_assignments', function($join) {
                $join->on('user_roles.user_id', '=', 'user_geographic_assignments.user_id')
                     ->on('user_roles.role_id', '=', 'user_geographic_assignments.role_id')
                     ->on('user_roles.election_id', '=', 'user_geographic_assignments.election_id');
            })
            ->whereNull('user_geographic_assignments.id')
            ->select('user_roles.*')
            ->get();

        foreach ($userRolesWithoutGeo as $userRole) {
            // Créer une assignation géographique pour ce rôle
            DB::table('user_geographic_assignments')->insert([
                'user_id' => $userRole->user_id,
                'election_id' => $userRole->election_id ?? 1, // Utiliser l'élection 1 par défaut
                'role_id' => $userRole->role_id,
                'region_id' => null,
                'department_id' => null,
                'commune_id' => null,
                'sous_prefecture_id' => null,
                'voting_place_id' => null,
                'voting_office_id' => null,
                'is_active' => $userRole->is_active,
                'assigned_at' => $userRole->assigned_at,
                'assigned_by' => $userRole->assigned_by,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Migration des données terminée
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // En cas de rollback, on ne peut pas restaurer facilement
        // car on perdrait les données géographiques
        // Rollback non supporté - les données géographiques seraient perdues
    }
};