<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VotingCountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Note: Contient un échantillon des comptages de vote du SQL.
     * Pour les données complètes, référez-vous au fichier SQL source.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('voting_counts')->truncate();
        
        $votingCounts = [
            ['id' => 1, 'voting_office_id' => 2, 'counted_by' => 1, 'count_value' => 1, 'counted_at' => '2025-10-11 16:33:54', 'notes' => null, 'count_session_id' => 1, 'created_at' => '2025-10-11 16:33:54', 'updated_at' => '2025-10-11 16:33:54'],
            ['id' => 2, 'voting_office_id' => 2, 'counted_by' => 1, 'count_value' => 5, 'counted_at' => '2025-10-11 16:33:58', 'notes' => null, 'count_session_id' => 1, 'created_at' => '2025-10-11 16:33:58', 'updated_at' => '2025-10-11 16:33:58'],
            ['id' => 3, 'voting_office_id' => 5, 'counted_by' => 1, 'count_value' => 5, 'counted_at' => '2025-10-11 16:45:26', 'notes' => null, 'count_session_id' => 1, 'created_at' => '2025-10-11 16:45:26', 'updated_at' => '2025-10-11 16:45:26'],
            ['id' => 4, 'voting_office_id' => 109, 'counted_by' => 1, 'count_value' => 1, 'counted_at' => '2025-10-12 07:44:26', 'notes' => null, 'count_session_id' => 2, 'created_at' => '2025-10-12 07:44:26', 'updated_at' => '2025-10-12 07:44:26'],
            ['id' => 5, 'voting_office_id' => 109, 'counted_by' => 1, 'count_value' => 5, 'counted_at' => '2025-10-12 07:44:28', 'notes' => null, 'count_session_id' => 2, 'created_at' => '2025-10-12 07:44:28', 'updated_at' => '2025-10-12 07:44:28'],
            ['id' => 6, 'voting_office_id' => 109, 'counted_by' => 1, 'count_value' => 10, 'counted_at' => '2025-10-12 07:44:31', 'notes' => null, 'count_session_id' => 2, 'created_at' => '2025-10-12 07:44:31', 'updated_at' => '2025-10-12 07:44:31'],
            ['id' => 7, 'voting_office_id' => 109, 'counted_by' => 1, 'count_value' => 25, 'counted_at' => '2025-10-12 07:44:47', 'notes' => null, 'count_session_id' => 2, 'created_at' => '2025-10-12 07:44:47', 'updated_at' => '2025-10-12 07:44:47'],
            ['id' => 8, 'voting_office_id' => 109, 'counted_by' => 1, 'count_value' => 50, 'counted_at' => '2025-10-12 07:44:50', 'notes' => null, 'count_session_id' => 2, 'created_at' => '2025-10-12 07:44:50', 'updated_at' => '2025-10-12 07:44:50'],
            ['id' => 9, 'voting_office_id' => 109, 'counted_by' => 1, 'count_value' => 50, 'counted_at' => '2025-10-12 07:44:51', 'notes' => null, 'count_session_id' => 2, 'created_at' => '2025-10-12 07:44:51', 'updated_at' => '2025-10-12 07:44:51'],
            ['id' => 10, 'voting_office_id' => 109, 'counted_by' => 1, 'count_value' => 50, 'counted_at' => '2025-10-12 07:44:58', 'notes' => null, 'count_session_id' => 2, 'created_at' => '2025-10-12 07:44:58', 'updated_at' => '2025-10-12 07:44:58'],
            ['id' => 11, 'voting_office_id' => 110, 'counted_by' => 1, 'count_value' => 25, 'counted_at' => '2025-10-12 07:45:17', 'notes' => null, 'count_session_id' => 2, 'created_at' => '2025-10-12 07:45:17', 'updated_at' => '2025-10-12 07:45:17'],
            ['id' => 12, 'voting_office_id' => 110, 'counted_by' => 1, 'count_value' => 50, 'counted_at' => '2025-10-12 07:45:19', 'notes' => null, 'count_session_id' => 2, 'created_at' => '2025-10-12 07:45:19', 'updated_at' => '2025-10-12 07:45:19'],
            ['id' => 13, 'voting_office_id' => 113, 'counted_by' => 1, 'count_value' => 50, 'counted_at' => '2025-10-12 07:45:42', 'notes' => null, 'count_session_id' => 2, 'created_at' => '2025-10-12 07:45:42', 'updated_at' => '2025-10-12 07:45:42'],
            ['id' => 14, 'voting_office_id' => 112, 'counted_by' => 1, 'count_value' => 50, 'counted_at' => '2025-10-12 07:45:50', 'notes' => null, 'count_session_id' => 2, 'created_at' => '2025-10-12 07:45:50', 'updated_at' => '2025-10-12 07:45:50'],
            ['id' => 15, 'voting_office_id' => 112, 'counted_by' => 1, 'count_value' => 25, 'counted_at' => '2025-10-12 07:45:57', 'notes' => null, 'count_session_id' => 2, 'created_at' => '2025-10-12 07:45:57', 'updated_at' => '2025-10-12 07:45:57'],
            ['id' => 71, 'voting_office_id' => 109, 'counted_by' => 1, 'count_value' => 5, 'counted_at' => '2025-10-19 14:16:55', 'notes' => null, 'count_session_id' => 5, 'created_at' => '2025-10-19 14:16:55', 'updated_at' => '2025-10-19 14:16:55'],
            ['id' => 72, 'voting_office_id' => 109, 'counted_by' => 1, 'count_value' => 10, 'counted_at' => '2025-10-19 14:17:11', 'notes' => null, 'count_session_id' => 5, 'created_at' => '2025-10-19 14:17:11', 'updated_at' => '2025-10-19 14:17:11'],
            ['id' => 73, 'voting_office_id' => 2, 'counted_by' => 1, 'count_value' => 5, 'counted_at' => '2025-10-19 15:32:16', 'notes' => null, 'count_session_id' => 5, 'created_at' => '2025-10-19 15:32:16', 'updated_at' => '2025-10-19 15:32:16'],
            ['id' => 74, 'voting_office_id' => 2, 'counted_by' => 1, 'count_value' => 10, 'counted_at' => '2025-10-19 15:32:35', 'notes' => null, 'count_session_id' => 5, 'created_at' => '2025-10-19 15:32:35', 'updated_at' => '2025-10-19 15:32:35'],
            ['id' => 75, 'voting_office_id' => 2, 'counted_by' => 1, 'count_value' => 1, 'counted_at' => '2025-10-19 15:32:39', 'notes' => null, 'count_session_id' => 5, 'created_at' => '2025-10-19 15:32:39', 'updated_at' => '2025-10-19 15:32:39'],
            ['id' => 76, 'voting_office_id' => 3, 'counted_by' => 1, 'count_value' => 10, 'counted_at' => '2025-10-19 15:32:41', 'notes' => null, 'count_session_id' => 5, 'created_at' => '2025-10-19 15:32:41', 'updated_at' => '2025-10-19 15:32:41'],
        ];

        // Insérer par batch
        $chunks = array_chunk($votingCounts, 50);
        foreach ($chunks as $chunk) {
            DB::table('voting_counts')->insert($chunk);
        }
        
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}

