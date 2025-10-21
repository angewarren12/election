<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('departments')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $departments = [
            ['id' => 1, 'name' => 'KOUTO', 'code' => 'KOUTO01', 'region_id' => 3, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 10:51:00', 'updated_at' => '2025-10-11 10:51:00'],
            ['id' => 2, 'name' => 'BOUNDIALI', 'code' => 'BOUN001', 'region_id' => 3, 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-11 10:51:00', 'updated_at' => '2025-10-11 10:51:00'],
            ['id' => 3, 'name' => 'TENGRELA', 'code' => 'TEN001', 'region_id' => 3, 'description' => 'Région de la Bagoué', 'is_active' => 1, 'created_at' => '2025-10-11 11:59:15', 'updated_at' => '2025-10-11 11:59:15'],
        ];

        DB::table('departments')->insert($departments);
    }
}

