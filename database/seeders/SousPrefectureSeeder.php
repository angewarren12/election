<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SousPrefectureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('sous_prefectures')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $sousPrefectures = [
            ['id' => 4, 'name' => 'BLESSEGUE', 'code' => 'BL02', 'department_id' => 1, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 10:58:03', 'updated_at' => '2025-10-11 10:58:03'],
            ['id' => 5, 'name' => 'SIANHALA', 'code' => 'SHL02', 'department_id' => 1, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 10:58:22', 'updated_at' => '2025-10-11 10:58:22'],
            ['id' => 6, 'name' => 'BOUNDIALI SOUS PREFECTURE', 'code' => 'BOUN002', 'department_id' => 2, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 10:59:48', 'updated_at' => '2025-10-11 10:59:48'],
            ['id' => 9, 'name' => 'GANAONI SOUS PREFECTURE', 'code' => 'GAN002', 'department_id' => 2, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 11:03:54', 'updated_at' => '2025-10-11 11:03:54'],
            ['id' => 12, 'name' => 'DEBETE', 'code' => 'DEB002', 'department_id' => 3, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 12:26:12', 'updated_at' => '2025-10-11 12:26:12'],
            ['id' => 13, 'name' => 'PAPARA', 'code' => 'PAP002', 'department_id' => 3, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 12:26:52', 'updated_at' => '2025-10-11 12:26:52'],
            ['id' => 14, 'name' => 'KASSERE SOUS PREFECTURE', 'code' => 'KAS001', 'department_id' => 2, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 18:33:19', 'updated_at' => '2025-10-12 07:40:49'],
            ['id' => 15, 'name' => 'BAYA', 'code' => 'BAY001', 'department_id' => 2, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 18:33:41', 'updated_at' => '2025-10-11 18:33:41'],
            ['id' => 16, 'name' => 'SIEMPURGO', 'code' => 'SPG001', 'department_id' => 2, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 18:34:09', 'updated_at' => '2025-10-11 18:34:09'],
        ];

        DB::table('sous_prefectures')->insert($sousPrefectures);
    }
}

