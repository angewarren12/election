<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CountSessionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('count_sessions')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $countSessions = [
            ['id' => 1, 'election_id' => 1, 'session_name' => 'Session du 11/10/2025', 'start_time' => '2025-10-11 00:00:00', 'end_time' => null, 'status' => 'active', 'description' => 'Session de comptage automatique pour 11/10/2025', 'created_at' => '2025-10-11 14:07:35', 'updated_at' => '2025-10-11 14:07:35'],
            ['id' => 2, 'election_id' => 1, 'session_name' => 'Session du 12/10/2025', 'start_time' => '2025-10-12 00:00:00', 'end_time' => null, 'status' => 'active', 'description' => 'Session de comptage automatique pour 12/10/2025', 'created_at' => '2025-10-12 07:44:13', 'updated_at' => '2025-10-12 07:44:13'],
            ['id' => 3, 'election_id' => 1, 'session_name' => 'Session du 16/10/2025', 'start_time' => '2025-10-16 00:00:00', 'end_time' => null, 'status' => 'active', 'description' => 'Session de comptage automatique pour 16/10/2025', 'created_at' => '2025-10-16 14:28:09', 'updated_at' => '2025-10-16 14:28:09'],
            ['id' => 4, 'election_id' => 1, 'session_name' => 'Session du 17/10/2025', 'start_time' => '2025-10-17 00:00:00', 'end_time' => null, 'status' => 'active', 'description' => 'Session de comptage automatique pour 17/10/2025', 'created_at' => '2025-10-17 07:18:14', 'updated_at' => '2025-10-17 07:18:14'],
            ['id' => 5, 'election_id' => 1, 'session_name' => 'Session du 19/10/2025', 'start_time' => '2025-10-19 00:00:00', 'end_time' => null, 'status' => 'active', 'description' => 'Session de comptage automatique pour 19/10/2025', 'created_at' => '2025-10-19 13:52:46', 'updated_at' => '2025-10-19 13:52:46'],
        ];

        DB::table('count_sessions')->insert($countSessions);
    }
}

