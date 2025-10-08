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
        Schema::create('trend_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('request_id')->constrained('trend_requests')->onDelete('cascade');
            $table->foreignId('recorded_by')->constrained('users')->onDelete('cascade');
            $table->foreignId('voting_office_id')->constrained('voting_offices')->onDelete('cascade');
            $table->datetime('recorded_at');
            $table->integer('voters_count');
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->index(['request_id', 'voting_office_id']);
            $table->index(['recorded_by', 'recorded_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trend_records');
    }
};
