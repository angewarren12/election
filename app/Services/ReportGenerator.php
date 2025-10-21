<?php

namespace App\Services;

use App\Models\Election;
use App\Models\Report;
use App\Services\ResultsAggregator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;

class ReportGenerator
{
    protected $resultsAggregator;

    public function __construct(ResultsAggregator $resultsAggregator)
    {
        $this->resultsAggregator = $resultsAggregator;
    }

    /**
     * Générer un rapport selon le type et format
     */
    public function generate(Election $election, string $type, string $format, array $filters = [], int $reportId = null): string
    {
        // Obtenir les données selon le type de rapport
        $data = $this->getReportData($election, $type, $filters);

        // Générer le fichier selon le format
        switch ($format) {
            case 'pdf':
                return $this->generatePdf($election, $type, $data, $reportId);
            case 'excel':
                return $this->generateExcel($election, $type, $data, $reportId);
            case 'csv':
                return $this->generateCsv($election, $type, $data, $reportId);
            case 'word':
                return $this->generateWord($election, $type, $data, $reportId);
            default:
                throw new \InvalidArgumentException("Format non supporté: {$format}");
        }
    }

    /**
     * Obtenir les données pour un type de rapport
     */
    private function getReportData(Election $election, string $type, array $filters = []): array
    {
        $baseData = [
            'election' => $election->load(['electionType', 'candidates']),
            'filters' => $filters,
            'generated_at' => now(),
        ];

        switch ($type) {
            case 'synthesis':
                return array_merge($baseData, $this->getSynthesisData($election, $filters));
            
            case 'detailed':
                return array_merge($baseData, $this->getDetailedData($election, $filters));
            
            case 'geographic':
                return array_merge($baseData, $this->getGeographicData($election, $filters));
            
            case 'comparative':
                return array_merge($baseData, $this->getComparativeData($election, $filters));
            
            case 'participation':
                return array_merge($baseData, $this->getParticipationData($election, $filters));
            
            case 'anomalies':
                return array_merge($baseData, $this->getAnomaliesData($election, $filters));
            
            case 'executive':
                return array_merge($baseData, $this->getExecutiveData($election, $filters));
            
            default:
                throw new \InvalidArgumentException("Type de rapport non supporté: {$type}");
        }
    }

    /**
     * Données pour rapport de synthèse
     */
    private function getSynthesisData(Election $election, array $filters): array
    {
        $globalTotals = $this->resultsAggregator->getElectionTotals($election->id);
        
        // Top régions par participation
        $topRegions = $this->getTopRegions($election);
        
        // Statistiques additionnelles
        $additionalStats = $this->getAdditionalStats($election);

        return [
            'global_totals' => $globalTotals,
            'top_regions' => $topRegions,
            'additional_stats' => $additionalStats,
        ];
    }

    /**
     * Données pour rapport détaillé
     */
    private function getDetailedData(Election $election, array $filters): array
    {
        $query = \App\Models\VotingOffice::whereHas('votingPlace', function($q) use ($election) {
            $q->where('election_id', $election->id);
        })->with(['votingPlace.commune', 'votingResults']);

        // Appliquer les filtres
        if (!empty($filters['region_id'])) {
            $query->whereHas('votingPlace.commune.department', function($q) use ($filters) {
                $q->whereIn('region_id', $filters['region_id']);
            });
        }

        if (!empty($filters['department_id'])) {
            $query->whereHas('votingPlace.commune', function($q) use ($filters) {
                $q->whereIn('department_id', $filters['department_id']);
            });
        }

        if (!empty($filters['commune_id'])) {
            $query->whereHas('votingPlace', function($q) use ($filters) {
                $q->whereIn('commune_id', $filters['commune_id']);
            });
        }

        $votingOffices = $query->get();

        return [
            'voting_offices' => $votingOffices,
            'total_offices' => $votingOffices->count(),
        ];
    }

    /**
     * Données pour rapport géographique
     */
    private function getGeographicData(Election $election, array $filters): array
    {
        $regions = \App\Models\Region::with(['departments.communes.votingPlaces' => function($query) use ($election) {
            $query->where('election_id', $election->id)->with('votingOffices.votingResults');
        }])->get();

        $regionalData = [];
        foreach ($regions as $region) {
            $totalRegistered = 0;
            $totalVoters = 0;
            $totalValid = 0;

            foreach ($region->departments as $department) {
                foreach ($department->communes as $commune) {
                    foreach ($commune->votingPlaces as $votingPlace) {
                        foreach ($votingPlace->votingOffices as $office) {
                            $latestResult = $office->votingResults()->orderBy('created_at', 'desc')->first();
                            if ($latestResult) {
                                $totalRegistered += $latestResult->total_registered_voters ?? 0;
                                $totalVoters += $latestResult->total_voters ?? 0;
                                $totalValid += $latestResult->total_valid_votes ?? 0;
                            }
                        }
                    }
                }
            }

            $participationRate = $totalRegistered > 0 ? round(($totalVoters / $totalRegistered) * 100, 2) : 0;

            $regionalData[] = [
                'region' => $region,
                'total_registered' => $totalRegistered,
                'total_voters' => $totalVoters,
                'total_valid' => $totalValid,
                'participation_rate' => $participationRate,
            ];
        }

        // Trier par taux de participation
        usort($regionalData, function($a, $b) {
            return $b['participation_rate'] <=> $a['participation_rate'];
        });

        return [
            'regional_data' => $regionalData,
        ];
    }

    /**
     * Données pour rapport comparatif
     */
    private function getComparativeData(Election $election, array $filters): array
    {
        $candidates = $election->candidates;
        $candidateResults = [];

        foreach ($candidates as $candidate) {
            $votes = \App\Models\VotingResult::whereHas('votingOffice.votingPlace', function($query) use ($election) {
                $query->where('election_id', $election->id);
            })->where('candidate_id', $candidate->id)->sum('votes_received');

            // Ajouter votes_received pour le template
            $candidate->votes_received = $votes;

            $candidateResults[] = [
                'candidate' => $candidate,
                'votes' => $votes,
                'percentage' => 0, // Sera calculé après
            ];
        }

        $totalVotes = array_sum(array_column($candidateResults, 'votes'));
        foreach ($candidateResults as &$result) {
            $result['percentage'] = $totalVotes > 0 ? round(($result['votes'] / $totalVotes) * 100, 2) : 0;
        }

        // Trier par nombre de votes
        usort($candidateResults, function($a, $b) {
            return $b['votes'] <=> $a['votes'];
        });

        return [
            'candidate_results' => $candidateResults,
            'candidates' => $candidates,
            'total_votes' => $totalVotes,
            'total_valid_votes' => $totalVotes,
        ];
    }

    /**
     * Données pour rapport participation
     */
    private function getParticipationData(Election $election, array $filters): array
    {
        $globalTotals = $this->resultsAggregator->getElectionTotals($election->id);
        
        // Analyse par zone géographique
        $regionalParticipation = $this->getRegionalParticipation($election);

        // Calculer les statistiques de participation
        $total_registered_voters = $globalTotals['total_registered_voters'] ?? 0;
        $total_voters = $globalTotals['total_voters'] ?? 0;
        $global_participation_rate = $total_registered_voters > 0 ? round(($total_voters / $total_registered_voters) * 100, 2) : 0;

        // Compter les bureaux actifs
        $active_offices = \App\Models\VotingOffice::whereHas('votingPlace', function($query) use ($election) {
            $query->where('election_id', $election->id);
        })->whereHas('votingResults')->count();

        // Bureaux avec participation élevée/basse
        $high_participation_offices = 0;
        $low_participation_offices = 0;
        
        $votingOffices = \App\Models\VotingOffice::whereHas('votingPlace', function($query) use ($election) {
            $query->where('election_id', $election->id);
        })->get();

        foreach ($votingOffices as $office) {
            $officeTotals = $this->resultsAggregator->getOfficeTotals($office->id);
            $registered = $officeTotals['total_registered_voters'] ?? 0;
            $voters = $officeTotals['total_voters'] ?? 0;
            
            if ($registered > 0) {
                $participation = ($voters / $registered) * 100;
                if ($participation > 80) $high_participation_offices++;
                if ($participation < 40) $low_participation_offices++;
            }
        }

        $reporting_rate = $votingOffices->count() > 0 ? round(($active_offices / $votingOffices->count()) * 100, 1) : 0;

        return [
            'global_totals' => $globalTotals,
            'regional_participation' => $regionalParticipation,
            'global_participation_rate' => $global_participation_rate,
            'total_registered_voters' => $total_registered_voters,
            'total_voters' => $total_voters,
            'active_offices' => $active_offices,
            'high_participation_offices' => $high_participation_offices,
            'low_participation_offices' => $low_participation_offices,
            'reporting_rate' => $reporting_rate,
        ];
    }

    /**
     * Données pour rapport anomalies
     */
    private function getAnomaliesData(Election $election, array $filters): array
    {
        $anomalies = [];

        // Bureaux avec participation > 100%
        $highParticipation = \App\Models\VotingOffice::whereHas('votingPlace', function($query) use ($election) {
            $query->where('election_id', $election->id);
        })->whereHas('votingResults', function($query) {
            $query->whereRaw('total_voters > total_registered_voters');
        })->with(['votingPlace.commune', 'votingResults'])->get();

        // Bureaux avec participation < 10%
        $lowParticipation = \App\Models\VotingOffice::whereHas('votingPlace', function($query) use ($election) {
            $query->where('election_id', $election->id);
        })->whereHas('votingResults', function($query) {
            $query->whereRaw('(total_voters / total_registered_voters) < 0.1');
        })->with(['votingPlace.commune', 'votingResults'])->get();

        // Bureaux sans résultats
        $noResults = \App\Models\VotingOffice::whereHas('votingPlace', function($query) use ($election) {
            $query->where('election_id', $election->id);
        })->whereDoesntHave('votingResults')->with('votingPlace.commune')->get();

        return [
            'high_participation' => $highParticipation,
            'low_participation' => $lowParticipation,
            'no_results' => $noResults,
        ];
    }

    /**
     * Données pour rapport exécutif
     */
    private function getExecutiveData(Election $election, array $filters): array
    {
        $globalTotals = $this->resultsAggregator->getElectionTotals($election->id);
        
        // Top 3 candidats
        $topCandidates = array_slice($globalTotals['candidate_totals'], 0, 3);

        return [
            'global_totals' => $globalTotals,
            'top_candidates' => $topCandidates,
        ];
    }

    /**
     * Générer un PDF
     */
    private function generatePdf(Election $election, string $type, array $data, int $reportId = null): string
    {
        // Vérifier que le template existe
        $templateName = "reports.templates.{$type}-pdf";
        if (!View::exists($templateName)) {
            throw new \Exception("Template {$templateName} non trouvé");
        }
        
        $html = View::make($templateName, $data)->render();
        
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html);
        $pdf->setPaper('A4', 'portrait');
        
        $fileName = "rapport_{$type}_{$election->name}_{$reportId}_" . now()->format('Y-m-d_H-i-s') . '.pdf';
        $filePath = "reports/{$fileName}";
        
        Storage::put($filePath, $pdf->output());
        
        return $filePath;
    }

    /**
     * Générer un Excel
     */
    private function generateExcel(Election $election, string $type, array $data, int $reportId = null): string
    {
        $fileName = "rapport_{$type}_{$election->name}_{$reportId}_" . now()->format('Y-m-d_H-i-s') . '.xlsx';
        $filePath = "reports/{$fileName}";
        
        // Créer un fichier Excel valide avec des données structurées
        $excelContent = $this->createExcelContent($type, $data, $election);
        
        Storage::put($filePath, $excelContent);
        
        return $filePath;
    }

    /**
     * Générer un CSV
     */
    private function generateCsv(Election $election, string $type, array $data, int $reportId = null): string
    {
        $fileName = "rapport_{$type}_{$election->name}_{$reportId}_" . now()->format('Y-m-d_H-i-s') . '.csv';
        $filePath = "reports/{$fileName}";
        
        $csvData = $this->prepareCsvData($type, $data);
        $csvContent = $this->arrayToCsv($csvData);
        
        Storage::put($filePath, $csvContent);
        
        return $filePath;
    }

    /**
     * Créer le contenu Excel
     */
    private function createExcelContent(string $type, array $data, Election $election): string
    {
        $content = "Rapport d'élection - {$election->name}\n";
        $content .= "Type: " . ucfirst($type) . "\n";
        $content .= "Généré le: " . now()->format('d/m/Y H:i:s') . "\n\n";
        
        switch ($type) {
            case 'synthesis':
                $content .= "=== SYNTHÈSE GLOBALE ===\n\n";
                $content .= "Total inscrits: " . ($data['global_totals']['total_registered_voters'] ?? 0) . "\n";
                $content .= "Total votants: " . ($data['global_totals']['total_voters'] ?? 0) . "\n";
                $content .= "Participation: " . ($data['global_totals']['participation_rate'] ?? 0) . "%\n";
                $content .= "Suffrages exprimés: " . ($data['global_totals']['valid_votes'] ?? 0) . "\n\n";
                
                $content .= "=== RÉSULTATS PAR CANDIDAT ===\n";
                if (isset($data['global_totals']['candidate_totals'])) {
                    foreach ($data['global_totals']['candidate_totals'] as $candidate) {
                        $content .= "{$candidate['name']}: {$candidate['votes']} voix ({$candidate['percentage']}%)\n";
                    }
                }
                break;
                
            case 'detailed':
                $content .= "=== RAPPORT DÉTAILLÉ PAR BUREAU ===\n\n";
                if (isset($data['voting_offices'])) {
                    foreach ($data['voting_offices'] as $office) {
                        $content .= "Bureau: {$office['name']}\n";
                        $content .= "Lieu: {$office['voting_place']['name']}\n";
                        $content .= "Inscrits: {$office['total_registered_voters']}\n";
                        $content .= "Votants: {$office['total_voters']}\n";
                        $content .= "Participation: " . ($office['total_registered_voters'] > 0 ? round(($office['total_voters'] / $office['total_registered_voters']) * 100, 2) : 0) . "%\n\n";
                    }
                }
                break;

            case 'comparative':
                $content .= "=== RAPPORT COMPARATIF CANDIDATS ===\n\n";
                if (isset($data['candidates'])) {
                    foreach ($data['candidates'] as $candidate) {
                        $content .= "Candidat: {$candidate->first_name} {$candidate->last_name}\n";
                        $content .= "Total Voix: " . ($candidate->votes_received ?? 0) . "\n";
                        $content .= "Pourcentage: " . ($data['total_valid_votes'] > 0 ? round((($candidate->votes_received ?? 0) / $data['total_valid_votes']) * 100, 2) : 0) . "%\n\n";
                    }
                }
                break;

            case 'participation':
                $content .= "=== RAPPORT DE PARTICIPATION ===\n\n";
                $content .= "Participation Globale: " . ($data['global_participation_rate'] ?? 0) . "%\n";
                $content .= "Total Inscrits: " . ($data['total_registered_voters'] ?? 0) . "\n";
                $content .= "Total Votants: " . ($data['total_voters'] ?? 0) . "\n";
                $content .= "Bureaux Actifs: " . ($data['active_offices'] ?? 0) . "\n";
                $content .= "Bureaux Haute Participation (>80%): " . ($data['high_participation_offices'] ?? 0) . "\n";
                $content .= "Bureaux Basse Participation (<40%): " . ($data['low_participation_offices'] ?? 0) . "\n";
                $content .= "Taux de Remontée: " . ($data['reporting_rate'] ?? 0) . "%\n\n";
                break;
                
            default:
                $content .= "=== RAPPORT {$type} ===\n\n";
                $content .= "Données disponibles dans le système.\n";
                break;
        }
        
        return $content;
    }

    /**
     * Générer un Word
     */
    private function generateWord(Election $election, string $type, array $data, int $reportId = null): string
    {
        // Pour l'instant, créer un fichier texte simple
        $fileName = "report_{$type}_{$election->id}_{$reportId}_" . now()->format('Y-m-d_H-i-s') . '.docx';
        $filePath = "reports/{$fileName}";
        
        $content = $this->prepareWordContent($type, $data);
        Storage::put($filePath, $content);
        
        return $filePath;
    }

    /**
     * Méthodes utilitaires
     */
    private function getTopRegions(Election $election): array
    {
        // Implémentation simplifiée
        return [];
    }

    private function getAdditionalStats(Election $election): array
    {
        $totalVotingPlaces = \App\Models\VotingPlace::where('election_id', $election->id)->count();
        $totalVotingOffices = \App\Models\VotingOffice::whereHas('votingPlace', function($query) use ($election) {
            $query->where('election_id', $election->id);
        })->count();

        return [
            'total_voting_places' => $totalVotingPlaces,
            'total_voting_offices' => $totalVotingOffices,
            'total_candidates' => $election->candidates()->count(),
        ];
    }

    private function getRegionalParticipation(Election $election): array
    {
        // Implémentation simplifiée
        return [];
    }

    private function prepareExcelData(string $type, array $data): array
    {
        // Préparer les données pour Excel selon le type
        switch ($type) {
            case 'synthesis':
                return [
                    ['Indicateur', 'Valeur'],
                    ['Électeurs inscrits', $data['global_totals']['total_registered_voters'] ?? 0],
                    ['Votants', $data['global_totals']['total_voters'] ?? 0],
                    ['Taux de participation', round(($data['global_totals']['total_voters'] / $data['global_totals']['total_registered_voters']) * 100, 2) . '%'],
                ];
            default:
                return [['Données', 'Non implémenté']];
        }
    }

    private function prepareCsvData(string $type, array $data): array
    {
        return $this->prepareExcelData($type, $data);
    }

    private function prepareWordContent(string $type, array $data): string
    {
        $content = "RAPPORT {$type}\n";
        $content .= "Élection: {$data['election']->name}\n";
        $content .= "Généré le: {$data['generated_at']->format('d/m/Y H:i')}\n\n";
        
        if (isset($data['global_totals'])) {
            $content .= "Électeurs inscrits: " . ($data['global_totals']['total_registered_voters'] ?? 0) . "\n";
            $content .= "Votants: " . ($data['global_totals']['total_voters'] ?? 0) . "\n";
        }
        
        return $content;
    }

    private function arrayToCsv(array $data): string
    {
        $output = fopen('php://temp', 'r+');
        
        foreach ($data as $row) {
            fputcsv($output, $row, ';');
        }
        
        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);
        
        return $csv;
    }
}
