<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ElectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('elections')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $elections = [
            [
                'id' => 1,
                'name' => 'Élection Présidentielle 2025',
                'election_type_id' => 1,
                'start_date' => '2025-10-25',
                'end_date' => '2025-10-25',
                'status' => 'active',
                'description' => 'Élection présidentielle de la République de Côte d\'Ivoire',
                'is_active' => 1,
                'created_at' => '2025-10-09 23:47:40',
                'updated_at' => '2025-10-09 23:47:40'
            ],
        ];

        DB::table('elections')->insert($elections);
    }
}

