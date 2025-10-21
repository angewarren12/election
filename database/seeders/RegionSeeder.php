<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RegionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('regions')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $regions = [
            ['id' => 1, 'name' => 'Agnéby-Tiassa', 'code' => 'AGNT', 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-09 23:47:39', 'updated_at' => '2025-10-09 23:47:39'],
            ['id' => 2, 'name' => 'Bafing', 'code' => 'BAF', 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-09 23:47:39', 'updated_at' => '2025-10-09 23:47:39'],
            ['id' => 3, 'name' => 'Bagoué', 'code' => 'BAG', 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-09 23:47:39', 'updated_at' => '2025-10-09 23:47:39'],
            ['id' => 4, 'name' => 'Bélier', 'code' => 'BEL', 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-09 23:47:39', 'updated_at' => '2025-10-09 23:47:39'],
            ['id' => 5, 'name' => 'Bounkani', 'code' => 'BOU', 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-09 23:47:39', 'updated_at' => '2025-10-09 23:47:39'],
            ['id' => 6, 'name' => 'Cavally', 'code' => 'CAV', 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-09 23:47:39', 'updated_at' => '2025-10-09 23:47:39'],
            ['id' => 7, 'name' => 'Folon', 'code' => 'FOL', 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-09 23:47:39', 'updated_at' => '2025-10-09 23:47:39'],
            ['id' => 8, 'name' => 'Gboklé', 'code' => 'GBO', 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-09 23:47:39', 'updated_at' => '2025-10-09 23:47:39'],
            ['id' => 9, 'name' => 'Gôh', 'code' => 'GOH', 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-09 23:47:39', 'updated_at' => '2025-10-09 23:47:39'],
            ['id' => 10, 'name' => 'Grands Ponts', 'code' => 'GRDP', 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-09 23:47:39', 'updated_at' => '2025-10-09 23:47:39'],
            ['id' => 11, 'name' => 'Guémon', 'code' => 'GUEM', 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-09 23:47:39', 'updated_at' => '2025-10-09 23:47:39'],
            ['id' => 12, 'name' => 'Hambol', 'code' => 'HAM', 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-09 23:47:39', 'updated_at' => '2025-10-09 23:47:39'],
            ['id' => 13, 'name' => 'Iffou', 'code' => 'IFF', 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-09 23:47:39', 'updated_at' => '2025-10-09 23:47:39'],
            ['id' => 14, 'name' => 'Indénié-Djuablin', 'code' => 'INDJ', 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-09 23:47:39', 'updated_at' => '2025-10-09 23:47:39'],
            ['id' => 15, 'name' => 'Kabadougou', 'code' => 'KAB', 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-09 23:47:39', 'updated_at' => '2025-10-09 23:47:39'],
            ['id' => 16, 'name' => 'La Mé', 'code' => 'LAM', 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-09 23:47:39', 'updated_at' => '2025-10-09 23:47:39'],
            ['id' => 17, 'name' => 'Lacs', 'code' => 'LAC', 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-09 23:47:39', 'updated_at' => '2025-10-09 23:47:39'],
            ['id' => 18, 'name' => 'Lagunes', 'code' => 'LAG', 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-09 23:47:39', 'updated_at' => '2025-10-09 23:47:39'],
            ['id' => 19, 'name' => 'Marahoué', 'code' => 'MAR', 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-09 23:47:39', 'updated_at' => '2025-10-09 23:47:39'],
            ['id' => 20, 'name' => 'Moyen-Cavally', 'code' => 'MOC', 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-09 23:47:39', 'updated_at' => '2025-10-09 23:47:39'],
            ['id' => 21, 'name' => 'N\'zi', 'code' => 'NZI', 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-09 23:47:39', 'updated_at' => '2025-10-09 23:47:39'],
            ['id' => 22, 'name' => 'Poro', 'code' => 'POR', 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-09 23:47:39', 'updated_at' => '2025-10-09 23:47:39'],
            ['id' => 23, 'name' => 'San-Pédro', 'code' => 'SAP', 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-09 23:47:39', 'updated_at' => '2025-10-09 23:47:39'],
            ['id' => 24, 'name' => 'Sud-Comoé', 'code' => 'SUC', 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-09 23:47:39', 'updated_at' => '2025-10-09 23:47:39'],
            ['id' => 25, 'name' => 'Sud-Tonpki', 'code' => 'SUT', 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-09 23:47:39', 'updated_at' => '2025-10-09 23:47:39'],
            ['id' => 26, 'name' => 'Tonpki', 'code' => 'TON', 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-09 23:47:39', 'updated_at' => '2025-10-09 23:47:39'],
            ['id' => 27, 'name' => 'Worodougou', 'code' => 'WOR', 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-09 23:47:39', 'updated_at' => '2025-10-09 23:47:39'],
            ['id' => 28, 'name' => 'Yamoussoukro', 'code' => 'YAM', 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-09 23:47:39', 'updated_at' => '2025-10-09 23:47:39'],
            ['id' => 29, 'name' => 'Zanzan', 'code' => 'ZAN', 'description' => null, 'is_active' => 1, 'created_at' => '2025-10-09 23:47:39', 'updated_at' => '2025-10-09 23:47:39'],
        ];

        DB::table('regions')->insert($regions);
    }
}

