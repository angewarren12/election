<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CandidateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('candidates')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $candidates = [
            [
                'id' => 1,
                'first_name' => 'Alassane',
                'last_name' => 'OUATARRA',
                'nickname' => null,
                'gender' => 'male',
                'birth_date' => null,
                'political_party' => 'RHDP',
                'phone' => null,
                'email' => null,
                'address' => null,
                'party_logo' => null,
                'photo' => '1760890476_Le-president-de-la-Republique-Alassane-Ouattara.jpg',
                'biography' => null,
                'election_id' => 1,
                'voting_office_id' => null,
                'candidate_number' => null,
                'is_active' => 1,
                'created_at' => '2025-10-11 12:59:51',
                'updated_at' => '2025-10-19 14:14:36'
            ],
            [
                'id' => 2,
                'first_name' => 'Simone épouse GBAGBO',
                'last_name' => 'EHIVET',
                'nickname' => null,
                'gender' => 'female',
                'birth_date' => null,
                'political_party' => 'MGC',
                'phone' => null,
                'email' => null,
                'address' => null,
                'party_logo' => null,
                'photo' => '1760188389_WhatsApp Image 2025-10-11 à 13.05.05_f381d9ba.jpg',
                'biography' => null,
                'election_id' => 1,
                'voting_office_id' => null,
                'candidate_number' => null,
                'is_active' => 1,
                'created_at' => '2025-10-11 13:13:09',
                'updated_at' => '2025-10-11 13:13:09'
            ],
            [
                'id' => 3,
                'first_name' => 'Adjoua Henriette',
                'last_name' => 'LAGOU',
                'nickname' => null,
                'gender' => 'female',
                'birth_date' => null,
                'political_party' => 'GP-PAIX',
                'phone' => null,
                'email' => null,
                'address' => null,
                'party_logo' => null,
                'photo' => '1760188430_WhatsApp Image 2025-10-11 à 13.05.25_5cee1491.jpg',
                'biography' => null,
                'election_id' => 1,
                'voting_office_id' => null,
                'candidate_number' => null,
                'is_active' => 1,
                'created_at' => '2025-10-11 13:13:50',
                'updated_at' => '2025-10-11 13:13:50'
            ],
            [
                'id' => 4,
                'first_name' => 'Jean-Louis Eugene',
                'last_name' => 'BILLON',
                'nickname' => null,
                'gender' => 'male',
                'birth_date' => null,
                'political_party' => 'CODE',
                'phone' => null,
                'email' => null,
                'address' => null,
                'party_logo' => null,
                'photo' => '1760188482_WhatsApp Image 2025-10-11 à 13.04.47_e510f0a9.jpg',
                'biography' => null,
                'election_id' => 1,
                'voting_office_id' => null,
                'candidate_number' => null,
                'is_active' => 1,
                'created_at' => '2025-10-11 13:14:42',
                'updated_at' => '2025-10-11 13:14:42'
            ],
            [
                'id' => 5,
                'first_name' => 'Senin Ahoua Jacob',
                'last_name' => 'DON-MELO',
                'nickname' => null,
                'gender' => 'male',
                'birth_date' => null,
                'political_party' => 'INDEPENDANT',
                'phone' => null,
                'email' => null,
                'address' => null,
                'party_logo' => null,
                'photo' => '1760188533_WhatsApp Image 2025-10-11 à 13.04.26_930fd0c7.jpg',
                'biography' => null,
                'election_id' => 1,
                'voting_office_id' => null,
                'candidate_number' => null,
                'is_active' => 1,
                'created_at' => '2025-10-11 13:15:33',
                'updated_at' => '2025-10-11 13:15:33'
            ],
        ];

        DB::table('candidates')->insert($candidates);
    }
}
