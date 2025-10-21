<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VotingResultSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Note: Contient un échantillon des résultats de vote du SQL.
     * Pour les données complètes, référez-vous au fichier SQL source.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('voting_results')->truncate();
        
        $votingResults = [
            ['id' => 1, 'election_id' => 1, 'voting_office_id' => 2, 'candidate_id' => 1, 'votes_received' => 251, 'total_registered_voters' => 392, 'total_voters' => 324, 'total_valid_votes' => 314, 'total_invalid_votes' => 5, 'blank_votes' => 5, 'pv_photo' => null, 'notes' => 'Résultats bureau 01-GSSK - OUATTARA: 80%', 'created_by' => 1, 'created_at' => '2025-10-19 16:49:16', 'updated_at' => '2025-10-19 16:49:16'],
            ['id' => 2, 'election_id' => 1, 'voting_office_id' => 2, 'candidate_id' => 2, 'votes_received' => 16, 'total_registered_voters' => 392, 'total_voters' => 324, 'total_valid_votes' => 314, 'total_invalid_votes' => 5, 'blank_votes' => 5, 'pv_photo' => null, 'notes' => 'Résultats bureau 01-GSSK - EHIVET: 5%', 'created_by' => 1, 'created_at' => '2025-10-19 16:49:16', 'updated_at' => '2025-10-19 16:49:16'],
            ['id' => 3, 'election_id' => 1, 'voting_office_id' => 2, 'candidate_id' => 3, 'votes_received' => 16, 'total_registered_voters' => 392, 'total_voters' => 324, 'total_valid_votes' => 314, 'total_invalid_votes' => 5, 'blank_votes' => 5, 'pv_photo' => null, 'notes' => 'Résultats bureau 01-GSSK - LAGOU: 5%', 'created_by' => 1, 'created_at' => '2025-10-19 16:49:16', 'updated_at' => '2025-10-19 16:49:16'],
            ['id' => 4, 'election_id' => 1, 'voting_office_id' => 2, 'candidate_id' => 4, 'votes_received' => 16, 'total_registered_voters' => 392, 'total_voters' => 324, 'total_valid_votes' => 314, 'total_invalid_votes' => 5, 'blank_votes' => 5, 'pv_photo' => null, 'notes' => 'Résultats bureau 01-GSSK - BILLON: 5%', 'created_by' => 1, 'created_at' => '2025-10-19 16:49:16', 'updated_at' => '2025-10-19 16:49:16'],
            ['id' => 5, 'election_id' => 1, 'voting_office_id' => 2, 'candidate_id' => 5, 'votes_received' => 15, 'total_registered_voters' => 392, 'total_voters' => 324, 'total_valid_votes' => 314, 'total_invalid_votes' => 5, 'blank_votes' => 5, 'pv_photo' => null, 'notes' => 'Résultats bureau 01-GSSK - DON-MELO: 5%', 'created_by' => 1, 'created_at' => '2025-10-19 16:49:16', 'updated_at' => '2025-10-19 16:49:16'],
            ['id' => 6, 'election_id' => 1, 'voting_office_id' => 3, 'candidate_id' => 1, 'votes_received' => 258, 'total_registered_voters' => 392, 'total_voters' => 333, 'total_valid_votes' => 323, 'total_invalid_votes' => 5, 'blank_votes' => 5, 'pv_photo' => null, 'notes' => 'Résultats bureau 02-GSSK - OUATTARA: 80%', 'created_by' => 1, 'created_at' => '2025-10-19 16:49:16', 'updated_at' => '2025-10-19 16:49:16'],
            ['id' => 7, 'election_id' => 1, 'voting_office_id' => 3, 'candidate_id' => 2, 'votes_received' => 16, 'total_registered_voters' => 392, 'total_voters' => 333, 'total_valid_votes' => 323, 'total_invalid_votes' => 5, 'blank_votes' => 5, 'pv_photo' => null, 'notes' => 'Résultats bureau 02-GSSK - EHIVET: 5%', 'created_by' => 1, 'created_at' => '2025-10-19 16:49:16', 'updated_at' => '2025-10-19 16:49:16'],
            ['id' => 8, 'election_id' => 1, 'voting_office_id' => 3, 'candidate_id' => 3, 'votes_received' => 16, 'total_registered_voters' => 392, 'total_voters' => 333, 'total_valid_votes' => 323, 'total_invalid_votes' => 5, 'blank_votes' => 5, 'pv_photo' => null, 'notes' => 'Résultats bureau 02-GSSK - LAGOU: 5%', 'created_by' => 1, 'created_at' => '2025-10-19 16:49:16', 'updated_at' => '2025-10-19 16:49:16'],
            ['id' => 9, 'election_id' => 1, 'voting_office_id' => 3, 'candidate_id' => 4, 'votes_received' => 16, 'total_registered_voters' => 392, 'total_voters' => 333, 'total_valid_votes' => 323, 'total_invalid_votes' => 5, 'blank_votes' => 5, 'pv_photo' => null, 'notes' => 'Résultats bureau 02-GSSK - BILLON: 5%', 'created_by' => 1, 'created_at' => '2025-10-19 16:49:16', 'updated_at' => '2025-10-19 16:49:16'],
            ['id' => 10, 'election_id' => 1, 'voting_office_id' => 3, 'candidate_id' => 5, 'votes_received' => 17, 'total_registered_voters' => 392, 'total_voters' => 333, 'total_valid_votes' => 323, 'total_invalid_votes' => 5, 'blank_votes' => 5, 'pv_photo' => null, 'notes' => 'Résultats bureau 02-GSSK - DON-MELO: 5%', 'created_by' => 1, 'created_at' => '2025-10-19 16:49:16', 'updated_at' => '2025-10-19 16:49:16'],
        ];

        // Insérer par batch
        $chunks = array_chunk($votingResults, 50);
        foreach ($chunks as $chunk) {
            DB::table('voting_results')->insert($chunk);
        }
        
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
