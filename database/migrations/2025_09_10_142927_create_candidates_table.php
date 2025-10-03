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
        Schema::create('candidates', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('party_name')->nullable();
            $table->string('party_logo')->nullable();
            $table->string('photo')->nullable();
            $table->text('biography')->nullable();
            $table->foreignId('election_id')->constrained()->onDelete('cascade');
            $table->foreignId('voting_office_id')->constrained()->onDelete('cascade');
            $table->string('candidate_number')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidates');
    }
};
