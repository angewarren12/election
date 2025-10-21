<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CommuneSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('communes')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $communes = [
            ['id' => 1, 'name' => 'GBON COMMUNE', 'code' => 'GB01', 'department_id' => 1, 'sous_prefecture_id' => null, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 10:53:15', 'updated_at' => '2025-10-11 10:53:15'],
            ['id' => 2, 'name' => 'KOLIA COMMUNE', 'code' => 'KO01', 'department_id' => 1, 'sous_prefecture_id' => null, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 10:53:35', 'updated_at' => '2025-10-11 10:53:35'],
            ['id' => 3, 'name' => 'KOUTO COMMUNE', 'code' => 'KOT01', 'department_id' => 1, 'sous_prefecture_id' => null, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 10:53:59', 'updated_at' => '2025-10-11 10:53:59'],
            ['id' => 4, 'name' => 'BOUNDIALI COMMUNE', 'code' => 'BOUN000', 'department_id' => 2, 'sous_prefecture_id' => null, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 10:54:09', 'updated_at' => '2025-10-11 10:54:09'],
            ['id' => 12, 'name' => 'TENGRELA COMMUNE', 'code' => 'TEN001', 'department_id' => 3, 'sous_prefecture_id' => null, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 12:25:25', 'updated_at' => '2025-10-11 12:25:25'],
            ['id' => 15, 'name' => 'KANAKONO COMMUNE', 'code' => 'KNKNO001', 'department_id' => 3, 'sous_prefecture_id' => null, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 21:09:36', 'updated_at' => '2025-10-11 21:09:36'],
            ['id' => 16, 'name' => 'KASSERE COMMUNE', 'code' => 'KAS002', 'department_id' => 2, 'sous_prefecture_id' => null, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-12 07:41:19', 'updated_at' => '2025-10-12 07:41:19'],
        ];

        DB::table('communes')->insert($communes);
    }
}

