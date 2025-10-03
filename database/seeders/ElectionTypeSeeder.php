<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ElectionType;

class ElectionTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $electionTypes = [
            [
                'name' => 'Présidentielle',
                'slug' => 'presidentielle',
                'description' => 'Élection du Président de la République',
                'is_active' => true,
            ],
            [
                'name' => 'Législative',
                'slug' => 'legislative',
                'description' => 'Élection des députés à l\'Assemblée Nationale',
                'is_active' => true,
            ],
            [
                'name' => 'Municipale',
                'slug' => 'municipale',
                'description' => 'Élection des conseillers municipaux et maires',
                'is_active' => true,
            ],
        ];

        foreach ($electionTypes as $type) {
            ElectionType::create($type);
        }
    }
}
