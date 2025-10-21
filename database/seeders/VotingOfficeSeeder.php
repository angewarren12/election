<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VotingOfficeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Note: Contient seulement un échantillon des bureaux de vote du SQL.
     * Pour les données complètes, référez-vous au fichier SQL source.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('voting_offices')->truncate();
        
        $votingOffices = [
            ['id' => 2, 'name' => '01', 'code' => '01-az', 'voting_place_id' => 3, 'election_id' => null, 'max_voters' => 392, 'registered_voters' => 392, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 11:49:49', 'updated_at' => '2025-10-11 11:49:49'],
            ['id' => 3, 'name' => '02', 'code' => '02-az', 'voting_place_id' => 3, 'election_id' => 1, 'max_voters' => 392, 'registered_voters' => 392, 'description' => '231', 'is_active' => 1, 'created_at' => '2025-10-11 11:54:43', 'updated_at' => '2025-10-11 11:54:43'],
            ['id' => 4, 'name' => '03', 'code' => '03-az', 'voting_place_id' => 3, 'election_id' => 1, 'max_voters' => 392, 'registered_voters' => 392, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 11:55:16', 'updated_at' => '2025-10-11 11:55:16'],
            ['id' => 5, 'name' => '04', 'code' => '04-az', 'voting_place_id' => 3, 'election_id' => 1, 'max_voters' => 392, 'registered_voters' => 392, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 11:55:31', 'updated_at' => '2025-10-11 11:55:31'],
            ['id' => 6, 'name' => '05', 'code' => '05-az', 'voting_place_id' => 3, 'election_id' => 1, 'max_voters' => 392, 'registered_voters' => 392, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 11:57:28', 'updated_at' => '2025-10-11 11:57:28'],
            ['id' => 7, 'name' => '06', 'code' => '06-az', 'voting_place_id' => 3, 'election_id' => 1, 'max_voters' => 392, 'registered_voters' => 392, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 11:57:40', 'updated_at' => '2025-10-11 11:57:40'],
            ['id' => 8, 'name' => '07', 'code' => '07-az', 'voting_place_id' => 3, 'election_id' => 1, 'max_voters' => 386, 'registered_voters' => 386, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 11:57:57', 'updated_at' => '2025-10-11 11:57:57'],
            ['id' => 13, 'name' => '01', 'code' => '01-LMB', 'voting_place_id' => 5, 'election_id' => 1, 'max_voters' => 416, 'registered_voters' => 416, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 12:12:31', 'updated_at' => '2025-10-11 12:12:31'],
            ['id' => 14, 'name' => '02', 'code' => '02-LMB', 'voting_place_id' => 5, 'election_id' => 1, 'max_voters' => 412, 'registered_voters' => 412, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 12:12:53', 'updated_at' => '2025-10-11 12:12:53'],
            ['id' => 15, 'name' => '03', 'code' => '03-LMB', 'voting_place_id' => 5, 'election_id' => 1, 'max_voters' => 408, 'registered_voters' => 408, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 12:13:36', 'updated_at' => '2025-10-11 12:13:36'],
            ['id' => 16, 'name' => '04', 'code' => '04-LMB', 'voting_place_id' => 5, 'election_id' => 1, 'max_voters' => 408, 'registered_voters' => 408, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 12:13:52', 'updated_at' => '2025-10-11 12:14:01'],
            ['id' => 17, 'name' => '01', 'code' => '01-EIK', 'voting_place_id' => 7, 'election_id' => 1, 'max_voters' => 376, 'registered_voters' => 376, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 12:15:28', 'updated_at' => '2025-10-11 12:15:37'],
            ['id' => 18, 'name' => '02', 'code' => '02-EIK', 'voting_place_id' => 7, 'election_id' => 1, 'max_voters' => 376, 'registered_voters' => 376, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 12:15:57', 'updated_at' => '2025-10-11 12:15:57'],
            ['id' => 19, 'name' => '03', 'code' => '03-EIK', 'voting_place_id' => 7, 'election_id' => 1, 'max_voters' => 376, 'registered_voters' => 376, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 12:16:15', 'updated_at' => '2025-10-11 12:16:15'],
            ['id' => 20, 'name' => '04', 'code' => '04-EIK', 'voting_place_id' => 7, 'election_id' => 1, 'max_voters' => 376, 'registered_voters' => 376, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 12:16:54', 'updated_at' => '2025-10-11 12:16:54'],
            ['id' => 21, 'name' => '05', 'code' => '05-IEK', 'voting_place_id' => 7, 'election_id' => 1, 'max_voters' => 374, 'registered_voters' => 374, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 12:17:17', 'updated_at' => '2025-10-11 12:17:17'],
            ['id' => 22, 'name' => '01', 'code' => '01-GSMS', 'voting_place_id' => 8, 'election_id' => 1, 'max_voters' => 432, 'registered_voters' => 432, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 12:17:58', 'updated_at' => '2025-10-11 12:17:58'],
            ['id' => 23, 'name' => '02', 'code' => '02-GSMS', 'voting_place_id' => 8, 'election_id' => null, 'max_voters' => 432, 'registered_voters' => 432, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 12:17:58', 'updated_at' => '2025-10-11 12:17:58'],
            ['id' => 24, 'name' => '03', 'code' => '03-GSMS', 'voting_place_id' => 8, 'election_id' => null, 'max_voters' => 432, 'registered_voters' => 432, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 12:17:58', 'updated_at' => '2025-10-11 12:17:58'],
            ['id' => 25, 'name' => '04', 'code' => '04-GSMS', 'voting_place_id' => 8, 'election_id' => null, 'max_voters' => 432, 'registered_voters' => 432, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 12:17:58', 'updated_at' => '2025-10-11 12:17:58'],
            ['id' => 26, 'name' => '05', 'code' => '05-GSMS', 'voting_place_id' => 8, 'election_id' => null, 'max_voters' => 432, 'registered_voters' => 432, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 12:17:58', 'updated_at' => '2025-10-11 12:17:58'],
            ['id' => 27, 'name' => '06', 'code' => '06-GSMS', 'voting_place_id' => 8, 'election_id' => null, 'max_voters' => 432, 'registered_voters' => 432, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 12:17:58', 'updated_at' => '2025-10-11 12:17:58'],
            ['id' => 28, 'name' => '07', 'code' => '07-GSMS', 'voting_place_id' => 8, 'election_id' => null, 'max_voters' => 432, 'registered_voters' => 432, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 12:17:58', 'updated_at' => '2025-10-11 12:17:58'],
            ['id' => 29, 'name' => '08', 'code' => '08-GSMS', 'voting_place_id' => 8, 'election_id' => null, 'max_voters' => 429, 'registered_voters' => 429, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 12:17:58', 'updated_at' => '2025-10-11 12:17:58'],
            ['id' => 30, 'name' => '09', 'code' => '09-GSMS', 'voting_place_id' => 8, 'election_id' => null, 'max_voters' => 424, 'registered_voters' => 424, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 12:17:58', 'updated_at' => '2025-10-11 12:17:58'],
            ['id' => 31, 'name' => '10', 'code' => '10-GSMS', 'voting_place_id' => 8, 'election_id' => null, 'max_voters' => 424, 'registered_voters' => 424, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 12:17:58', 'updated_at' => '2025-10-11 12:17:58'],
            ['id' => 32, 'name' => '01', 'code' => '01-CMDB', 'voting_place_id' => 10, 'election_id' => 1, 'max_voters' => 328, 'registered_voters' => 328, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 12:27:48', 'updated_at' => '2025-10-11 12:27:48'],
            ['id' => 33, 'name' => '02', 'code' => '02-CMDB', 'voting_place_id' => 10, 'election_id' => 1, 'max_voters' => 328, 'registered_voters' => 328, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 12:28:16', 'updated_at' => '2025-10-11 12:28:16'],
            ['id' => 34, 'name' => '03', 'code' => '03-CMDB', 'voting_place_id' => 10, 'election_id' => 1, 'max_voters' => 327, 'registered_voters' => 327, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 12:28:33', 'updated_at' => '2025-10-11 12:28:33'],
            ['id' => 35, 'name' => '01', 'code' => '01-GSTK', 'voting_place_id' => 12, 'election_id' => 1, 'max_voters' => 400, 'registered_voters' => 400, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 12:29:41', 'updated_at' => '2025-10-11 12:29:41'],
            ['id' => 36, 'name' => '02', 'code' => '02-GSTK', 'voting_place_id' => 12, 'election_id' => 1, 'max_voters' => 400, 'registered_voters' => 400, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 12:30:01', 'updated_at' => '2025-10-11 12:30:01'],
            ['id' => 37, 'name' => '03', 'code' => '03-GSTK', 'voting_place_id' => 12, 'election_id' => 1, 'max_voters' => 392, 'registered_voters' => 392, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 12:30:16', 'updated_at' => '2025-10-11 12:30:33'],
            ['id' => 38, 'name' => '04', 'code' => '04-GSTK', 'voting_place_id' => 12, 'election_id' => 1, 'max_voters' => 392, 'registered_voters' => 392, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 12:30:59', 'updated_at' => '2025-10-11 12:30:59'],
            ['id' => 40, 'name' => '05', 'code' => '05--GSTK', 'voting_place_id' => 12, 'election_id' => 1, 'max_voters' => 392, 'registered_voters' => 392, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 12:31:53', 'updated_at' => '2025-10-11 12:31:53'],
            ['id' => 109, 'name' => '01', 'code' => '01-EGB1', 'voting_place_id' => 1, 'election_id' => 1, 'max_voters' => 368, 'registered_voters' => 368, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 19:38:55', 'updated_at' => '2025-10-11 19:38:55'],
            ['id' => 110, 'name' => '02', 'code' => '02-EGB1', 'voting_place_id' => 1, 'election_id' => 1, 'max_voters' => 363, 'registered_voters' => 363, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 19:40:14', 'updated_at' => '2025-10-11 19:40:14'],
            ['id' => 111, 'name' => '03', 'code' => '03-EGB1', 'voting_place_id' => 1, 'election_id' => 1, 'max_voters' => 360, 'registered_voters' => 360, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 19:40:43', 'updated_at' => '2025-10-11 19:40:43'],
            ['id' => 112, 'name' => '04', 'code' => '04-EGB1', 'voting_place_id' => 1, 'election_id' => 1, 'max_voters' => 360, 'registered_voters' => 360, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 19:41:09', 'updated_at' => '2025-10-11 19:41:09'],
            ['id' => 113, 'name' => '05', 'code' => '05-EGB1', 'voting_place_id' => 1, 'election_id' => 1, 'max_voters' => 360, 'registered_voters' => 360, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 19:41:34', 'updated_at' => '2025-10-11 19:41:34'],
            ['id' => 114, 'name' => '01', 'code' => '01-EGB2', 'voting_place_id' => 2, 'election_id' => 1, 'max_voters' => 366, 'registered_voters' => 366, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 19:42:38', 'updated_at' => '2025-10-11 19:42:38'],
            ['id' => 115, 'name' => '02', 'code' => '02-EGB2', 'voting_place_id' => 2, 'election_id' => 1, 'max_voters' => 360, 'registered_voters' => 360, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 19:42:57', 'updated_at' => '2025-10-11 19:42:57'],
            ['id' => 116, 'name' => '03', 'code' => '03-EGB2', 'voting_place_id' => 2, 'election_id' => 1, 'max_voters' => 360, 'registered_voters' => 360, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 19:43:18', 'updated_at' => '2025-10-11 19:43:18'],
        ];

        // Insérer par batch
        $chunks = array_chunk($votingOffices, 50);
        foreach ($chunks as $chunk) {
            DB::table('voting_offices')->insert($chunk);
        }
        
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}

