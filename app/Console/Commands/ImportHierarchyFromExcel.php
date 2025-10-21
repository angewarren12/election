<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Region;
use App\Models\Department;
use App\Models\Commune;
use App\Models\SousPrefecture;
use App\Models\VotingPlace;
use App\Models\VotingOffice;
use App\Models\Election;
use Illuminate\Support\Facades\DB;

class ImportHierarchyFromExcel extends Command
{
    protected $signature = 'hierarchy:import-excel {file=ddd.xlsx}';
    protected $description = 'Importe la hiérarchie complète depuis le fichier Excel';

    public function handle()
    {
        $file = $this->argument('file');
        
        if (!file_exists($file)) {
            $this->error("Le fichier {$file} n'existe pas.");
            return 1;
        }

        $this->info("🚀 Début de l'importation depuis {$file}...");

        try {
            // Lire le fichier Excel
            $data = Excel::toArray([], $file);
            
            if (empty($data) || empty($data[0])) {
                $this->error("Le fichier Excel est vide ou invalide.");
                return 1;
            }

            $rows = $data[0];
            $this->info("📊 {count($rows)} lignes trouvées dans le fichier Excel.");

            // Analyser la structure
            $this->analyzeStructure($rows);

            // Confirmer avant de vider
            if (!$this->confirm('⚠️  Voulez-vous vider toutes les données existantes et recréer la hiérarchie ?')) {
                $this->info('Importation annulée.');
                return 0;
            }

            // Vider les tables
            $this->clearDatabase();

            // Importer la hiérarchie
            $this->importHierarchy($rows);

            $this->info('✅ Importation terminée avec succès !');
            return 0;

        } catch (\Exception $e) {
            $this->error("❌ Erreur lors de l'importation: " . $e->getMessage());
            return 1;
        }
    }

    private function analyzeStructure($rows)
    {
        $this->info("\n📋 Analyse de la structure du fichier Excel:");
        
        if (count($rows) < 2) {
            $this->error("Pas assez de données pour analyser.");
            return;
        }

        $headers = $rows[0];
        $tableData = [];
        foreach ($headers as $index => $header) {
            $tableData[] = [$header, $index];
        }
        $this->table(['Colonne', 'Index'], $tableData);

        // Analyser les premières lignes de données
        $this->info("\n🔍 Premières lignes de données:");
        for ($i = 1; $i <= min(5, count($rows) - 1); $i++) {
            $this->line("Ligne {$i}: " . implode(' | ', array_slice($rows[$i], 0, 5)));
        }
    }

    private function clearDatabase()
    {
        $this->info("\n🗑️  Vidage de la base de données...");
        
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // Vider dans l'ordre inverse des dépendances
        VotingOffice::truncate();
        VotingPlace::truncate();
        Commune::truncate();
        SousPrefecture::truncate();
        Department::truncate();
        Region::truncate();
        
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        $this->info('✅ Base de données vidée.');
    }

    private function importHierarchy($rows)
    {
        $this->info("\n📥 Importation de la hiérarchie...");
        
        $headers = $rows[0];
        $dataRows = array_slice($rows, 1);
        
        // Trouver les index des colonnes
        $regionIndex = $this->findColumnIndex($headers, ['region', 'région']);
        $departmentIndex = $this->findColumnIndex($headers, ['departement', 'département', 'department']);
        $communeIndex = $this->findColumnIndex($headers, ['commune', 'sous-prefecture', 'sous préfecture']);
        $lieuIndex = $this->findColumnIndex($headers, ['lieu de vote', 'lieu']);
        $bureauIndex = $this->findColumnIndex($headers, ['bureau de vote', 'bureau']);
        $votantsIndex = $this->findColumnIndex($headers, ['nombre de votants', 'votants']);
        $inscritsIndex = $this->findColumnIndex($headers, ['nombre d\'inscrits', 'inscrits', 'inscrit']);
        
        $this->info("Colonnes identifiées:");
        $this->info("- Region: {$regionIndex}");
        $this->info("- Department: {$departmentIndex}");
        $this->info("- Commune/Sous-Prefecture: {$communeIndex}");
        $this->info("- Lieu de Vote: {$lieuIndex}");
        $this->info("- Bureau de Vote: {$bureauIndex}");
        $this->info("- Votants: {$votantsIndex}");
        $this->info("- Inscrits: {$inscritsIndex}");

        $regions = [];
        $departments = [];
        $communes = [];
        $sousPrefectures = [];
        $votingPlaces = [];
        $votingOffices = [];

        $progressBar = $this->output->createProgressBar(count($dataRows));
        $progressBar->start();

        foreach ($dataRows as $rowIndex => $row) {
            try {
                // Région
                $regionCode = trim($row[$regionIndex] ?? '');
                if ($regionCode && !isset($regions[$regionCode])) {
                    $region = Region::create([
                        'name' => $this->extractName($regionCode),
                        'code' => $regionCode
                    ]);
                    $regions[$regionCode] = $region;
                }

                // Département
                $departmentCode = trim($row[$departmentIndex] ?? '');
                if ($departmentCode && !isset($departments[$departmentCode])) {
                    $department = Department::create([
                        'name' => $this->extractName($departmentCode),
                        'code' => $departmentCode,
                        'region_id' => $regions[$regionCode]->id
                    ]);
                    $departments[$departmentCode] = $department;
                }

                // Commune ou Sous-Préfecture
                $communeName = trim($row[$communeIndex] ?? '');
                if ($communeName) {
                    $isCommune = stripos($communeName, 'COMMUNE') !== false;
                    $isSousPrefecture = stripos($communeName, 'SOUS-PREFECTURE') !== false || stripos($communeName, 'SOUS PREFECTURE') !== false;

                    if ($isCommune && !isset($communes[$communeName])) {
                        $commune = Commune::create([
                            'name' => $this->cleanName($communeName),
                            'department_id' => $departments[$departmentCode]->id
                        ]);
                        $communes[$communeName] = $commune;
                    } elseif ($isSousPrefecture && !isset($sousPrefectures[$communeName])) {
                        $sousPrefecture = SousPrefecture::create([
                            'name' => $this->cleanName($communeName),
                            'department_id' => $departments[$departmentCode]->id
                        ]);
                        $sousPrefectures[$communeName] = $sousPrefecture;
                    }
                }

                // Lieu de Vote
                $lieuName = trim($row[$lieuIndex] ?? '');
                if ($lieuName && !isset($votingPlaces[$lieuName])) {
                    $votingPlace = VotingPlace::create([
                        'name' => $lieuName,
                        'election_id' => $this->getCurrentElection()->id,
                        'commune_id' => $isCommune ? $communes[$communeName]->id : null,
                        'sous_prefecture_id' => $isSousPrefecture ? $sousPrefectures[$communeName]->id : null
                    ]);
                    $votingPlaces[$lieuName] = $votingPlace;
                }

                // Bureau de Vote
                $bureauName = trim($row[$bureauIndex] ?? '');
                $votants = intval($row[$votantsIndex] ?? 0);
                $inscrits = intval($row[$inscritsIndex] ?? 0);
                
                if ($bureauName) {
                    $votingOffice = VotingOffice::create([
                        'name' => $bureauName,
                        'voting_place_id' => $votingPlaces[$lieuName]->id,
                        'registered_voters' => $inscrits,
                        'election_id' => $this->getCurrentElection()->id
                    ]);
                    $votingOffices[] = $votingOffice;
                }

            } catch (\Exception $e) {
                $this->error("Erreur ligne " . ($rowIndex + 2) . ": " . $e->getMessage());
            }

            $progressBar->advance();
        }

        $progressBar->finish();

        $this->info("\n\n📊 Résumé de l'importation:");
        $this->info("- Régions: " . count($regions));
        $this->info("- Départements: " . count($departments));
        $this->info("- Communes: " . count($communes));
        $this->info("- Sous-Préfectures: " . count($sousPrefectures));
        $this->info("- Lieux de Vote: " . count($votingPlaces));
        $this->info("- Bureaux de Vote: " . count($votingOffices));
    }

    private function findColumnIndex($headers, $possibleNames)
    {
        foreach ($headers as $index => $header) {
            $header = strtolower(trim($header));
            foreach ($possibleNames as $name) {
                if (stripos($header, strtolower($name)) !== false) {
                    return $index;
                }
            }
        }
        return null;
    }

    private function extractName($code)
    {
        // Extraire le nom depuis le code (ex: R01 -> Region 01)
        if (preg_match('/^R(\d+)$/', $code, $matches)) {
            return 'Région ' . $matches[1];
        }
        if (preg_match('/^D(\d+)$/', $code, $matches)) {
            return 'Département ' . $matches[1];
        }
        return $code;
    }

    private function cleanName($name)
    {
        // Nettoyer le nom en enlevant les suffixes
        $name = trim($name);
        $name = str_replace(['COMMUNE', 'SOUS-PREFECTURE', 'SOUS PREFECTURE'], '', $name);
        return trim($name);
    }

    private function getCurrentElection()
    {
        return Election::first() ?? Election::create([
            'name' => 'Élection Importée',
            'description' => 'Élection créée lors de l\'importation Excel',
            'start_date' => now(),
            'end_date' => now()->addDays(30),
            'status' => 'active'
        ]);
    }
}
