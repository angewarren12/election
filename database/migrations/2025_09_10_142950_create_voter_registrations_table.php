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
        Schema::create('voter_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('voting_office_id')->constrained()->onDelete('cascade');
            $table->integer('total_registered');
            $table->integer('male_voters');
            $table->integer('female_voters');
            $table->integer('total_voted')->default(0);
            $table->integer('male_voted')->default(0);
            $table->integer('female_voted')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('voter_registrations');
    }
};
