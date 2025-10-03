<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Administrateur',
            'email' => 'admin@election-ci.ci',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '+225 20 30 40 50',
            'address' => 'Abidjan, Côte d\'Ivoire',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Superviseur Test',
            'email' => 'superviseur@election-ci.ci',
            'password' => Hash::make('password'),
            'role' => 'superviseur',
            'phone' => '+225 20 30 40 51',
            'address' => 'Abidjan, Côte d\'Ivoire',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Agent Test',
            'email' => 'agent@election-ci.ci',
            'password' => Hash::make('password'),
            'role' => 'agent',
            'phone' => '+225 20 30 40 52',
            'address' => 'Abidjan, Côte d\'Ivoire',
            'is_active' => true,
        ]);
    }
}
