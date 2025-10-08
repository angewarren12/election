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
        // Supprimer les anciennes tables de tendances dans l'ordre correct (contraintes de clés étrangères)
        Schema::dropIfExists('trend_record_history');
        Schema::dropIfExists('trend_records');
        Schema::dropIfExists('trend_notifications');
        Schema::dropIfExists('trend_requests');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // En cas de rollback, recréer les tables (simplifié)
        Schema::create('trend_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('requested_by')->constrained('users')->onDelete('cascade');
            $table->date('target_date');
            $table->time('target_hour');
            $table->text('description')->nullable();
            $table->enum('status', ['active', 'completed'])->default('active');
            $table->timestamps();
        });

        Schema::create('trend_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('request_id')->constrained('trend_requests')->onDelete('cascade');
            $table->foreignId('recorded_by')->constrained('users')->onDelete('cascade');
            $table->foreignId('voting_office_id')->constrained('voting_offices')->onDelete('cascade');
            $table->timestamp('recorded_at');
            $table->integer('voters_count');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('trend_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('request_id')->constrained('trend_requests')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('title');
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->timestamp('sent_at');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }
};