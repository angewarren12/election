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
        Schema::create('count_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('election_id')->constrained('elections')->onDelete('cascade');
            $table->string('session_name'); // ex: "Session Matin", "Session Après-midi"
            $table->datetime('start_time');
            $table->datetime('end_time')->nullable();
            $table->enum('status', ['active', 'completed'])->default('active');
            $table->text('description')->nullable();
            $table->timestamps();
            
            $table->index(['election_id', 'status']);
            $table->index('start_time');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('count_sessions');
    }
};