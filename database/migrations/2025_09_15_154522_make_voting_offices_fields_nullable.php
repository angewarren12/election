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
        Schema::table('voting_offices', function (Blueprint $table) {
            $table->integer('max_voters')->nullable()->change();
            $table->integer('registered_voters')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('voting_offices', function (Blueprint $table) {
            $table->integer('max_voters')->default(500)->change();
            $table->integer('registered_voters')->default(0)->change();
        });
    }
};