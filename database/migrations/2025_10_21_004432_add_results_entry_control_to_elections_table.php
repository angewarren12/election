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
            $table->boolean('results_entry_enabled')->default(false)->after('is_active');
            $table->timestamp('results_entry_enabled_at')->nullable()->after('results_entry_enabled');
            $table->unsignedBigInteger('results_entry_enabled_by')->nullable()->after('results_entry_enabled_at');
            
            $table->foreign('results_entry_enabled_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('elections', function (Blueprint $table) {
            $table->dropForeign(['results_entry_enabled_by']);
            $table->dropColumn(['results_entry_enabled', 'results_entry_enabled_at', 'results_entry_enabled_by']);
        });
    }
};