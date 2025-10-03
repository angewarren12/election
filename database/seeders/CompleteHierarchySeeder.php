<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Region;
use App\Models\Department;
use App\Models\Commune;
use App\Models\SousPrefecture;

class CompleteHierarchySeeder extends Seeder
{
    public function run(): void
    {
        // Régions de Côte d'Ivoire
        $regions = [
            ['name' => 'Agnéby-Tiassa', 'code' => 'AGNT'],
            ['name' => 'Bafing', 'code' => 'BAF'],
            ['name' => 'Bagoué', 'code' => 'BAG'],
            ['name' => 'Bélier', 'code' => 'BEL'],
            ['name' => 'Bounkani', 'code' => 'BOU'],
            ['name' => 'Cavally', 'code' => 'CAV'],
            ['name' => 'Folon', 'code' => 'FOL'],
            ['name' => 'Gboklé', 'code' => 'GBO'],
            ['name' => 'Gôh', 'code' => 'GOH'],
            ['name' => 'Grands Ponts', 'code' => 'GRDP'],
            ['name' => 'Guémon', 'code' => 'GUEM'],
            ['name' => 'Hambol', 'code' => 'HAM'],
            ['name' => 'Iffou', 'code' => 'IFF'],
            ['name' => 'Indénié-Djuablin', 'code' => 'INDJ'],
            ['name' => 'Kabadougou', 'code' => 'KAB'],
            ['name' => 'La Mé', 'code' => 'LAM'],
            ['name' => 'Lacs', 'code' => 'LAC'],
            ['name' => 'Lagunes', 'code' => 'LAG'],
            ['name' => 'Marahoué', 'code' => 'MAR'],
            ['name' => 'Moyen-Cavally', 'code' => 'MOC'],
            ['name' => 'Moyen-Comoé', 'code' => 'MOC'],
            ['name' => 'N\'zi', 'code' => 'NZI'],
            ['name' => 'Poro', 'code' => 'POR'],
            ['name' => 'San-Pédro', 'code' => 'SAP'],
            ['name' => 'Sud-Comoé', 'code' => 'SUC'],
            ['name' => 'Sud-Tonpki', 'code' => 'SUT'],
            ['name' => 'Tonpki', 'code' => 'TON'],
            ['name' => 'Worodougou', 'code' => 'WOR'],
            ['name' => 'Yamoussoukro', 'code' => 'YAM'],
            ['name' => 'Zanzan', 'code' => 'ZAN'],
        ];

        foreach ($regions as $regionData) {
            Region::firstOrCreate(['code' => $regionData['code']], $regionData);
        }

        // Départements par région
        $departments = [
            // Agnéby-Tiassa
            ['name' => 'Agboville', 'code' => 'AGB', 'region_code' => 'AGNT'],
            ['name' => 'Adzopé', 'code' => 'ADZ', 'region_code' => 'AGNT'],
            ['name' => 'Akoupé', 'code' => 'AKO', 'region_code' => 'AGNT'],
            ['name' => 'Alépé', 'code' => 'ALE', 'region_code' => 'AGNT'],
            ['name' => 'Toumodi', 'code' => 'TOM', 'region_code' => 'AGNT'],

            // Bafing
            ['name' => 'Touba', 'code' => 'TOU', 'region_code' => 'BAF'],
            ['name' => 'Koro', 'code' => 'KOR', 'region_code' => 'BAF'],

            // Bagoué
            ['name' => 'Boundiali', 'code' => 'BOU', 'region_code' => 'BAG'],
            ['name' => 'Kouto', 'code' => 'KOU', 'region_code' => 'BAG'],

            // Bélier
            ['name' => 'Toumodi', 'code' => 'TOM', 'region_code' => 'BEL'],
            ['name' => 'Tiébissou', 'code' => 'TIE', 'region_code' => 'BEL'],
            ['name' => 'Didiévi', 'code' => 'DID', 'region_code' => 'BEL'],

            // Bounkani
            ['name' => 'Bouna', 'code' => 'BOU', 'region_code' => 'BOU'],
            ['name' => 'Téhini', 'code' => 'TEH', 'region_code' => 'BOU'],

            // Cavally
            ['name' => 'Guiglo', 'code' => 'GUI', 'region_code' => 'CAV'],
            ['name' => 'Toulepleu', 'code' => 'TOU', 'region_code' => 'CAV'],
            ['name' => 'Bloléquin', 'code' => 'BLO', 'region_code' => 'CAV'],

            // Folon
            ['name' => 'Minignan', 'code' => 'MIN', 'region_code' => 'FOL'],
            ['name' => 'Kani', 'code' => 'KAN', 'region_code' => 'FOL'],

            // Gboklé
            ['name' => 'Sassandra', 'code' => 'SAS', 'region_code' => 'GBO'],
            ['name' => 'Fresco', 'code' => 'FRE', 'region_code' => 'GBO'],

            // Gôh
            ['name' => 'Gagnoa', 'code' => 'GAG', 'region_code' => 'GOH'],
            ['name' => 'Oumé', 'code' => 'OUM', 'region_code' => 'GOH'],

            // Grands Ponts
            ['name' => 'Dabou', 'code' => 'DAB', 'region_code' => 'GRDP'],
            ['name' => 'Grand-Lahou', 'code' => 'GLA', 'region_code' => 'GRDP'],
            ['name' => 'Jacqueville', 'code' => 'JAC', 'region_code' => 'GRDP'],

            // Guémon
            ['name' => 'Duékoué', 'code' => 'DUE', 'region_code' => 'GUEM'],
            ['name' => 'Bangolo', 'code' => 'BAN', 'region_code' => 'GUEM'],
            ['name' => 'Kouibly', 'code' => 'KOU', 'region_code' => 'GUEM'],

            // Hambol
            ['name' => 'Katiola', 'code' => 'KAT', 'region_code' => 'HAM'],
            ['name' => 'Niakaramandougou', 'code' => 'NIA', 'region_code' => 'HAM'],

            // Iffou
            ['name' => 'Daoukro', 'code' => 'DAO', 'region_code' => 'IFF'],
            ['name' => 'M\'bahiakro', 'code' => 'MBA', 'region_code' => 'IFF'],
            ['name' => 'Prikro', 'code' => 'PRI', 'region_code' => 'IFF'],

            // Indénié-Djuablin
            ['name' => 'Abengourou', 'code' => 'ABE', 'region_code' => 'INDJ'],
            ['name' => 'Agnibilékrou', 'code' => 'AGN', 'region_code' => 'INDJ'],

            // Kabadougou
            ['name' => 'Odienné', 'code' => 'ODI', 'region_code' => 'KAB'],
            ['name' => 'Madinani', 'code' => 'MAD', 'region_code' => 'KAB'],
            ['name' => 'Samatiguila', 'code' => 'SAM', 'region_code' => 'KAB'],

            // La Mé
            ['name' => 'Adzopé', 'code' => 'ADZ', 'region_code' => 'LAM'],
            ['name' => 'Akoupé', 'code' => 'AKO', 'region_code' => 'LAM'],
            ['name' => 'Alépé', 'code' => 'ALE', 'region_code' => 'LAM'],

            // Lacs
            ['name' => 'Dimbokro', 'code' => 'DIM', 'region_code' => 'LAC'],
            ['name' => 'Toumodi', 'code' => 'TOM', 'region_code' => 'LAC'],

            // Lagunes
            ['name' => 'Abidjan', 'code' => 'ABI', 'region_code' => 'LAG'],
            ['name' => 'Alépé', 'code' => 'ALE', 'region_code' => 'LAG'],
            ['name' => 'Dabou', 'code' => 'DAB', 'region_code' => 'LAG'],
            ['name' => 'Grand-Lahou', 'code' => 'GLA', 'region_code' => 'LAG'],
            ['name' => 'Jacqueville', 'code' => 'JAC', 'region_code' => 'LAG'],

            // Marahoué
            ['name' => 'Bouaflé', 'code' => 'BOU', 'region_code' => 'MAR'],
            ['name' => 'Sinfra', 'code' => 'SIN', 'region_code' => 'MAR'],
            ['name' => 'Zuenoula', 'code' => 'ZUE', 'region_code' => 'MAR'],

            // Moyen-Cavally
            ['name' => 'Guiglo', 'code' => 'GUI', 'region_code' => 'MOC'],
            ['name' => 'Toulepleu', 'code' => 'TOU', 'region_code' => 'MOC'],
            ['name' => 'Bloléquin', 'code' => 'BLO', 'region_code' => 'MOC'],

            // Moyen-Comoé
            ['name' => 'Abengourou', 'code' => 'ABE', 'region_code' => 'MOC'],
            ['name' => 'Agnibilékrou', 'code' => 'AGN', 'region_code' => 'MOC'],

            // N'zi
            ['name' => 'Dimbokro', 'code' => 'DIM', 'region_code' => 'NZI'],
            ['name' => 'Bocanda', 'code' => 'BOC', 'region_code' => 'NZI'],
            ['name' => 'Kouassi-Kouassikro', 'code' => 'KOU', 'region_code' => 'NZI'],

            // Poro
            ['name' => 'Korhogo', 'code' => 'KOR', 'region_code' => 'POR'],
            ['name' => 'Dikodougou', 'code' => 'DIK', 'region_code' => 'POR'],
            ['name' => 'M\'Bengué', 'code' => 'MBE', 'region_code' => 'POR'],

            // San-Pédro
            ['name' => 'San-Pédro', 'code' => 'SAP', 'region_code' => 'SAP'],
            ['name' => 'Sassandra', 'code' => 'SAS', 'region_code' => 'SAP'],

            // Sud-Comoé
            ['name' => 'Aboisso', 'code' => 'ABO', 'region_code' => 'SUC'],
            ['name' => 'Adiaké', 'code' => 'ADI', 'region_code' => 'SUC'],
            ['name' => 'Grand-Bassam', 'code' => 'GBA', 'region_code' => 'SUC'],

            // Sud-Tonpki
            ['name' => 'Divo', 'code' => 'DIV', 'region_code' => 'SUT'],
            ['name' => 'Lakota', 'code' => 'LAK', 'region_code' => 'SUT'],
            ['name' => 'Taï', 'code' => 'TAI', 'region_code' => 'SUT'],

            // Tonpki
            ['name' => 'Divo', 'code' => 'DIV', 'region_code' => 'TON'],
            ['name' => 'Lakota', 'code' => 'LAK', 'region_code' => 'TON'],
            ['name' => 'Taï', 'code' => 'TAI', 'region_code' => 'TON'],

            // Worodougou
            ['name' => 'Séguéla', 'code' => 'SEG', 'region_code' => 'WOR'],
            ['name' => 'Mankono', 'code' => 'MAN', 'region_code' => 'WOR'],

            // Yamoussoukro
            ['name' => 'Yamoussoukro', 'code' => 'YAM', 'region_code' => 'YAM'],

            // Zanzan
            ['name' => 'Bondoukou', 'code' => 'BON', 'region_code' => 'ZAN'],
            ['name' => 'Bouna', 'code' => 'BOU', 'region_code' => 'ZAN'],
            ['name' => 'Tanda', 'code' => 'TAN', 'region_code' => 'ZAN'],
        ];

        foreach ($departments as $deptData) {
            $region = Region::where('code', $deptData['region_code'])->first();
            if ($region) {
                Department::firstOrCreate(
                    ['code' => $deptData['code']], 
                    [
                        'name' => $deptData['name'],
                        'code' => $deptData['code'],
                        'region_id' => $region->id
                    ]
                );
            }
        }

        // Communes principales (exemples pour quelques départements)
        $communes = [
            // Abidjan
            ['name' => 'Abidjan Centre', 'code' => 'ABI-C', 'department_code' => 'ABI'],
            ['name' => 'Cocody', 'code' => 'COC', 'department_code' => 'ABI'],
            ['name' => 'Yopougon', 'code' => 'YOP', 'department_code' => 'ABI'],
            ['name' => 'Adjamé', 'code' => 'ADJ', 'department_code' => 'ABI'],
            ['name' => 'Attécoubé', 'code' => 'ATT', 'department_code' => 'ABI'],
            ['name' => 'Marcory', 'code' => 'MAR', 'department_code' => 'ABI'],
            ['name' => 'Port-Bouët', 'code' => 'POB', 'department_code' => 'ABI'],
            ['name' => 'Treichville', 'code' => 'TRE', 'department_code' => 'ABI'],
            ['name' => 'Koumassi', 'code' => 'KOU', 'department_code' => 'ABI'],
            ['name' => 'Bingerville', 'code' => 'BIN', 'department_code' => 'ABI'],

            // Yamoussoukro
            ['name' => 'Yamoussoukro Centre', 'code' => 'YAM-C', 'department_code' => 'YAM'],
            ['name' => 'Attiégouakro', 'code' => 'ATT', 'department_code' => 'YAM'],

            // Bouaké
            ['name' => 'Bouaké Centre', 'code' => 'BOU-C', 'department_code' => 'BOU'],
            ['name' => 'Sakassou', 'code' => 'SAK', 'department_code' => 'BOU'],

            // Daloa
            ['name' => 'Daloa Centre', 'code' => 'DAL-C', 'department_code' => 'DAL'],
            ['name' => 'Zoukougbeu', 'code' => 'ZOU', 'department_code' => 'DAL'],

            // San-Pédro
            ['name' => 'San-Pédro Centre', 'code' => 'SAP-C', 'department_code' => 'SAP'],
            ['name' => 'Sassandra', 'code' => 'SAS', 'department_code' => 'SAP'],

            // Korhogo
            ['name' => 'Korhogo Centre', 'code' => 'KOR-C', 'department_code' => 'KOR'],
            ['name' => 'Dikodougou', 'code' => 'DIK', 'department_code' => 'KOR'],

            // Man
            ['name' => 'Man Centre', 'code' => 'MAN-C', 'department_code' => 'MAN'],
            ['name' => 'Biankouma', 'code' => 'BIA', 'department_code' => 'MAN'],

            // Gagnoa
            ['name' => 'Gagnoa Centre', 'code' => 'GAG-C', 'department_code' => 'GAG'],
            ['name' => 'Oumé', 'code' => 'OUM', 'department_code' => 'GAG'],

            // Divo
            ['name' => 'Divo Centre', 'code' => 'DIV-C', 'department_code' => 'DIV'],
            ['name' => 'Lakota', 'code' => 'LAK', 'department_code' => 'DIV'],

            // Bondoukou
            ['name' => 'Bondoukou Centre', 'code' => 'BON-C', 'department_code' => 'BON'],
            ['name' => 'Tanda', 'code' => 'TAN', 'department_code' => 'BON'],

            // Abengourou
            ['name' => 'Abengourou Centre', 'code' => 'ABE-C', 'department_code' => 'ABE'],
            ['name' => 'Agnibilékrou', 'code' => 'AGN', 'department_code' => 'ABE'],

            // Agboville
            ['name' => 'Agboville Centre', 'code' => 'AGB-C', 'department_code' => 'AGB'],
            ['name' => 'Adzopé', 'code' => 'ADZ', 'department_code' => 'AGB'],

            // Bouaflé
            ['name' => 'Bouaflé Centre', 'code' => 'BOU-C', 'department_code' => 'BOU'],
            ['name' => 'Sinfra', 'code' => 'SIN', 'department_code' => 'BOU'],

            // Guiglo
            ['name' => 'Guiglo Centre', 'code' => 'GUI-C', 'department_code' => 'GUI'],
            ['name' => 'Toulepleu', 'code' => 'TOU', 'department_code' => 'GUI'],

            // Odienné
            ['name' => 'Odienné Centre', 'code' => 'ODI-C', 'department_code' => 'ODI'],
            ['name' => 'Madinani', 'code' => 'MAD', 'department_code' => 'ODI'],

            // Katiola
            ['name' => 'Katiola Centre', 'code' => 'KAT-C', 'department_code' => 'KAT'],
            ['name' => 'Niakaramandougou', 'code' => 'NIA', 'department_code' => 'KAT'],

            // Daoukro
            ['name' => 'Daoukro Centre', 'code' => 'DAO-C', 'department_code' => 'DAO'],
            ['name' => 'M\'bahiakro', 'code' => 'MBA', 'department_code' => 'DAO'],

            // Boundiali
            ['name' => 'Boundiali Centre', 'code' => 'BOU-C', 'department_code' => 'BOU'],
            ['name' => 'Kouto', 'code' => 'KOU', 'department_code' => 'BOU'],

            // Séguéla
            ['name' => 'Séguéla Centre', 'code' => 'SEG-C', 'department_code' => 'SEG'],
            ['name' => 'Mankono', 'code' => 'MAN', 'department_code' => 'SEG'],

            // Dabou
            ['name' => 'Dabou Centre', 'code' => 'DAB-C', 'department_code' => 'DAB'],
            ['name' => 'Grand-Lahou', 'code' => 'GLA', 'department_code' => 'DAB'],

            // Dimbokro
            ['name' => 'Dimbokro Centre', 'code' => 'DIM-C', 'department_code' => 'DIM'],
            ['name' => 'Bocanda', 'code' => 'BOC', 'department_code' => 'DIM'],

            // Touba
            ['name' => 'Touba Centre', 'code' => 'TOU-C', 'department_code' => 'TOU'],
            ['name' => 'Koro', 'code' => 'KOR', 'department_code' => 'TOU'],

            // Minignan
            ['name' => 'Minignan Centre', 'code' => 'MIN-C', 'department_code' => 'MIN'],
            ['name' => 'Kani', 'code' => 'KAN', 'department_code' => 'MIN'],

            // Fresco
            ['name' => 'Fresco Centre', 'code' => 'FRE-C', 'department_code' => 'FRE'],
            ['name' => 'Sassandra', 'code' => 'SAS', 'department_code' => 'FRE'],

            // Grand-Bassam
            ['name' => 'Grand-Bassam Centre', 'code' => 'GBA-C', 'department_code' => 'GBA'],
            ['name' => 'Aboisso', 'code' => 'ABO', 'department_code' => 'GBA'],

            // Adiaké
            ['name' => 'Adiaké Centre', 'code' => 'ADI-C', 'department_code' => 'ADI'],
            ['name' => 'Assinie', 'code' => 'ASS', 'department_code' => 'ADI'],
        ];

        foreach ($communes as $communeData) {
            $department = Department::where('code', $communeData['department_code'])->first();
            if ($department) {
                Commune::firstOrCreate(
                    ['code' => $communeData['code']], 
                    [
                        'name' => $communeData['name'],
                        'code' => $communeData['code'],
                        'department_id' => $department->id
                    ]
                );
            }
        }

        // Sous-préfectures (exemples pour quelques départements)
        $sousPrefectures = [
            // Abidjan
            ['name' => 'Anyama', 'code' => 'ANY', 'department_code' => 'ABI'],
            ['name' => 'Songon', 'code' => 'SON', 'department_code' => 'ABI'],
            ['name' => 'Bingerville', 'code' => 'BIN', 'department_code' => 'ABI'],

            // Yamoussoukro
            ['name' => 'Attiégouakro', 'code' => 'ATT', 'department_code' => 'YAM'],
            ['name' => 'Kouassi-Kouassikro', 'code' => 'KOU', 'department_code' => 'YAM'],

            // Bouaké
            ['name' => 'Sakassou', 'code' => 'SAK', 'department_code' => 'BOU'],
            ['name' => 'Béoumi', 'code' => 'BEO', 'department_code' => 'BOU'],

            // Daloa
            ['name' => 'Zoukougbeu', 'code' => 'ZOU', 'department_code' => 'DAL'],
            ['name' => 'Vavoua', 'code' => 'VAV', 'department_code' => 'DAL'],

            // San-Pédro
            ['name' => 'Sassandra', 'code' => 'SAS', 'department_code' => 'SAP'],
            ['name' => 'Tabou', 'code' => 'TAB', 'department_code' => 'SAP'],

            // Korhogo
            ['name' => 'Dikodougou', 'code' => 'DIK', 'department_code' => 'KOR'],
            ['name' => 'M\'Bengué', 'code' => 'MBE', 'department_code' => 'KOR'],

            // Man
            ['name' => 'Biankouma', 'code' => 'BIA', 'department_code' => 'MAN'],
            ['name' => 'Danané', 'code' => 'DAN', 'department_code' => 'MAN'],

            // Gagnoa
            ['name' => 'Oumé', 'code' => 'OUM', 'department_code' => 'GAG'],
            ['name' => 'Gagnoa', 'code' => 'GAG', 'department_code' => 'GAG'],

            // Divo
            ['name' => 'Lakota', 'code' => 'LAK', 'department_code' => 'DIV'],
            ['name' => 'Taï', 'code' => 'TAI', 'department_code' => 'DIV'],

            // Bondoukou
            ['name' => 'Tanda', 'code' => 'TAN', 'department_code' => 'BON'],
            ['name' => 'Bondoukou', 'code' => 'BON', 'department_code' => 'BON'],

            // Abengourou
            ['name' => 'Agnibilékrou', 'code' => 'AGN', 'department_code' => 'ABE'],
            ['name' => 'Abengourou', 'code' => 'ABE', 'department_code' => 'ABE'],

            // Agboville
            ['name' => 'Adzopé', 'code' => 'ADZ', 'department_code' => 'AGB'],
            ['name' => 'Akoupé', 'code' => 'AKO', 'department_code' => 'AGB'],

            // Bouaflé
            ['name' => 'Sinfra', 'code' => 'SIN', 'department_code' => 'BOU'],
            ['name' => 'Zuenoula', 'code' => 'ZUE', 'department_code' => 'BOU'],

            // Guiglo
            ['name' => 'Toulepleu', 'code' => 'TOU', 'department_code' => 'GUI'],
            ['name' => 'Bloléquin', 'code' => 'BLO', 'department_code' => 'GUI'],

            // Odienné
            ['name' => 'Madinani', 'code' => 'MAD', 'department_code' => 'ODI'],
            ['name' => 'Samatiguila', 'code' => 'SAM', 'department_code' => 'ODI'],

            // Katiola
            ['name' => 'Niakaramandougou', 'code' => 'NIA', 'department_code' => 'KAT'],
            ['name' => 'Katiola', 'code' => 'KAT', 'department_code' => 'KAT'],

            // Daoukro
            ['name' => 'M\'bahiakro', 'code' => 'MBA', 'department_code' => 'DAO'],
            ['name' => 'Prikro', 'code' => 'PRI', 'department_code' => 'DAO'],

            // Boundiali
            ['name' => 'Kouto', 'code' => 'KOU', 'department_code' => 'BOU'],
            ['name' => 'Boundiali', 'code' => 'BOU', 'department_code' => 'BOU'],

            // Séguéla
            ['name' => 'Mankono', 'code' => 'MAN', 'department_code' => 'SEG'],
            ['name' => 'Séguéla', 'code' => 'SEG', 'department_code' => 'SEG'],

            // Dabou
            ['name' => 'Grand-Lahou', 'code' => 'GLA', 'department_code' => 'DAB'],
            ['name' => 'Jacqueville', 'code' => 'JAC', 'department_code' => 'DAB'],

            // Dimbokro
            ['name' => 'Bocanda', 'code' => 'BOC', 'department_code' => 'DIM'],
            ['name' => 'Dimbokro', 'code' => 'DIM', 'department_code' => 'DIM'],

            // Touba
            ['name' => 'Koro', 'code' => 'KOR', 'department_code' => 'TOU'],
            ['name' => 'Touba', 'code' => 'TOU', 'department_code' => 'TOU'],

            // Minignan
            ['name' => 'Kani', 'code' => 'KAN', 'department_code' => 'MIN'],
            ['name' => 'Minignan', 'code' => 'MIN', 'department_code' => 'MIN'],

            // Fresco
            ['name' => 'Sassandra', 'code' => 'SAS', 'department_code' => 'FRE'],
            ['name' => 'Fresco', 'code' => 'FRE', 'department_code' => 'FRE'],

            // Grand-Bassam
            ['name' => 'Aboisso', 'code' => 'ABO', 'department_code' => 'GBA'],
            ['name' => 'Grand-Bassam', 'code' => 'GBA', 'department_code' => 'GBA'],

            // Adiaké
            ['name' => 'Assinie', 'code' => 'ASS', 'department_code' => 'ADI'],
            ['name' => 'Adiaké', 'code' => 'ADI', 'department_code' => 'ADI'],
        ];

        foreach ($sousPrefectures as $spData) {
            $department = Department::where('code', $spData['department_code'])->first();
            if ($department) {
                SousPrefecture::firstOrCreate(
                    ['code' => $spData['code']], 
                    [
                        'name' => $spData['name'],
                        'code' => $spData['code'],
                        'department_id' => $department->id
                    ]
                );
            }
        }

        $this->command->info('Hiérarchie géographique de la Côte d\'Ivoire créée avec succès !');
        $this->command->info('Régions: ' . Region::count());
        $this->command->info('Départements: ' . Department::count());
        $this->command->info('Communes: ' . Commune::count());
        $this->command->info('Sous-préfectures: ' . SousPrefecture::count());
    }
}


