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
        Schema::table('trend_records', function (Blueprint $table) {
            // Informations sur le niveau hiérarchique de l'enregistreur
            $table->string('recorder_role')->after('recorded_by')->nullable(); // 'region_supervisor', 'department_supervisor', etc.
            $table->unsignedBigInteger('recorder_zone_id')->nullable()->after('recorder_role'); // ID de la zone (region_id, department_id, etc.)
            $table->string('recorder_zone_type')->nullable()->after('recorder_zone_id'); // 'region', 'department', 'sous_prefecture', 'commune', 'voting_place', 'voting_office'
            
            // Niveau hiérarchique numérique pour comparaison (1 = région, 6 = bureau)
            $table->tinyInteger('hierarchy_level')->after('recorder_zone_type')->default(6);
            // 1 = region_supervisor
            // 2 = department_supervisor
            // 3 = sous_prefecture_supervisor
            // 4 = commune_supervisor
            // 5 = voting_place_supervisor
            // 6 = voting_office_supervisor
            
            // Traçabilité des modifications
            $table->timestamp('last_updated_at')->nullable()->after('recorded_at');
            $table->unsignedBigInteger('last_updated_by')->nullable()->after('last_updated_at');
            $table->string('last_updater_role')->nullable()->after('last_updated_by');
            $table->tinyInteger('last_updater_hierarchy_level')->nullable()->after('last_updater_role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trend_records', function (Blueprint $table) {
            $table->dropColumn([
                'recorder_role',
                'recorder_zone_id',
                'recorder_zone_type',
                'hierarchy_level',
                'last_updated_at',
                'last_updated_by',
                'last_updater_role',
                'last_updater_hierarchy_level'
            ]);
        });
    }
};
