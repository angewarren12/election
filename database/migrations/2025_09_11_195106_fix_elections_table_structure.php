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
        // Vérifier si la table existe et corriger sa structure
        if (Schema::hasTable('elections')) {
            // Supprimer les colonnes qui n'existent peut-être pas
            if (Schema::hasColumn('elections', 'title')) {
                Schema::table('elections', function (Blueprint $table) {
                    $table->dropColumn('title');
                });
            }
            
            if (Schema::hasColumn('elections', 'election_date')) {
                Schema::table('elections', function (Blueprint $table) {
                    $table->dropColumn('election_date');
                });
            }
            
            if (Schema::hasColumn('elections', 'start_time')) {
                Schema::table('elections', function (Blueprint $table) {
                    $table->dropColumn('start_time');
                });
            }
            
            if (Schema::hasColumn('elections', 'end_time')) {
                Schema::table('elections', function (Blueprint $table) {
                    $table->dropColumn('end_time');
                });
            }
            
            // Ajouter les colonnes manquantes
            if (!Schema::hasColumn('elections', 'name')) {
                Schema::table('elections', function (Blueprint $table) {
                    $table->string('name')->after('id');
                });
            }
            
            if (!Schema::hasColumn('elections', 'start_date')) {
                Schema::table('elections', function (Blueprint $table) {
                    $table->date('start_date')->after('election_type_id');
                });
            }
            
            if (!Schema::hasColumn('elections', 'end_date')) {
                Schema::table('elections', function (Blueprint $table) {
                    $table->date('end_date')->after('start_date');
                });
            }
            
            // Colonne status: rendre la migration compatible SQLite/MySQL sans requêtes SHOW
            if (!Schema::hasColumn('elections', 'status')) {
                Schema::table('elections', function (Blueprint $table) {
                    // enum est accepté par Laravel; sur SQLite il sera mappé en TEXT
                    $table->enum('status', ['draft', 'active', 'completed', 'archived'])->default('draft')->after('end_date');
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Restaurer la structure originale si nécessaire
        if (Schema::hasTable('elections')) {
            Schema::table('elections', function (Blueprint $table) {
                if (Schema::hasColumn('elections', 'name')) {
                    $table->dropColumn('name');
                }
                if (Schema::hasColumn('elections', 'start_date')) {
                    $table->dropColumn('start_date');
                }
                if (Schema::hasColumn('elections', 'end_date')) {
                    $table->dropColumn('end_date');
                }
            });
            
            Schema::table('elections', function (Blueprint $table) {
                $table->string('title')->after('id');
                $table->date('election_date')->after('election_type_id');
                $table->time('start_time')->default('08:00:00')->after('election_date');
                $table->time('end_time')->default('18:00:00')->after('start_time');
            });
        }
    }
};
