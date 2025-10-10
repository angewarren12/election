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
        Schema::table('voting_places', function (Blueprint $table) {
            $table->foreignId('sous_prefecture_id')->nullable()->after('commune_id')->constrained()->onDelete('cascade');
        });
        
        // Add a check constraint to ensure either commune_id or sous_prefecture_id is set, but not both
        DB::statement('ALTER TABLE voting_places ADD CONSTRAINT check_commune_or_sous_prefecture CHECK ((commune_id IS NOT NULL AND sous_prefecture_id IS NULL) OR (commune_id IS NULL AND sous_prefecture_id IS NOT NULL))');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop the check constraint first
        DB::statement('ALTER TABLE voting_places DROP CONSTRAINT check_commune_or_sous_prefecture');
        
        Schema::table('voting_places', function (Blueprint $table) {
            $table->dropForeign(['sous_prefecture_id']);
            $table->dropColumn('sous_prefecture_id');
        });
    }
};