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
        Schema::table('candidates', function (Blueprint $table) {
            $table->string('nickname')->nullable()->after('last_name');
            $table->enum('gender', ['male', 'female'])->nullable()->after('nickname');
            $table->date('birth_date')->nullable()->after('gender');
            $table->string('political_party')->nullable()->after('birth_date');
            $table->string('phone')->nullable()->after('political_party');
            $table->string('email')->nullable()->after('phone');
            $table->text('address')->nullable()->after('email');
            
            // Renommer party_name en political_party si elle existe
            if (Schema::hasColumn('candidates', 'party_name')) {
                $table->dropColumn('party_name');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('candidates', function (Blueprint $table) {
            $table->dropColumn([
                'nickname',
                'gender', 
                'birth_date',
                'political_party',
                'phone',
                'email',
                'address'
            ]);
            
            // Restaurer party_name si nécessaire
            $table->string('party_name')->nullable();
        });
    }
};