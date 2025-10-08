<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Election;
use App\Models\VotingResult;
use App\Models\Candidate;
use App\Models\VotingOffice;
use App\Models\VotingPlace;
use App\Models\Region;
use App\Models\Department;
use App\Models\Commune;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AnalyticsController extends Controller
{
    /**
     * Page de sélection d'élection
     */
    public function selectElection()
    {
        $elections = Election::with(['electionType', 'candidates', 'votingPlaces'])
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('analytics.select-election', compact('elections'));
    }

    /**
     * Tableau de bord principal avec KPIs pour une élection spécifique
     */
    public function dashboard(Election $election)
    {
        // Charger les relations nécessaires
        $election->load(['electionType', 'candidates', 'votingPlaces.votingOffices.votingResults']);

        // KPIs pour cette élection spécifique
        $kpis = $this->getElectionKPIs($election->id);
        
        // Statistiques détaillées de l'élection
        $electionStats = $this->getDetailedElectionStats($election->id);
        
        // Tendances temporelles pour cette élection
        $trends = $this->getElectionTemporalTrends($election->id);
        
        // Top régions par participation pour cette élection
        $topRegions = $this->getTopRegionsByParticipation($election->id);
        
        // Répartition des votes par candidat
        $candidateResults = $this->getCandidateResults($election->id);
        
        // Statistiques par lieu de vote
        $votingPlacesStats = $this->getVotingPlacesStats($election->id);
        
        // Statistiques par bureau de vote
        $votingOfficesStats = $this->getVotingOfficesStats($election->id);
        
        // Données pour les filtres
        $regions = Region::with('departments.communes')->get();

        return view('analytics.dashboard', compact(
            'election',
            'kpis',
            'electionStats',
            'trends',
            'topRegions',
            'candidateResults',
            'votingPlacesStats',
            'votingOfficesStats',
            'regions'
        ));
    }

    /**
     * Rapports par région pour une élection spécifique
     */
    public function regionalReports(Election $election, Request $request)
    {
        $regionId = $request->get('region_id');
        
        $regions = Region::with('departments.communes')->get();
        
        $selectedRegion = null;
        $regionalData = null;
        
        if ($regionId) {
            $selectedRegion = Region::with(['departments.communes.votingPlaces.votingOffices.votingResults'])
                ->find($regionId);
            $regionalData = $this->getRegionalAnalytics($regionId, $election->id);
        } else {
            $regionalData = $this->getRegionalData($election->id);
        }

        return view('analytics.regional', compact(
            'election',
            'regions',
            'selectedRegion',
            'regionalData'
        ));
    }

    /**
     * Comparaison d'élections
     */
    public function electionComparison(Election $election, Request $request)
    {
        $electionIds = $request->get('election_ids', []);
        $elections = Election::with(['electionType', 'candidates', 'votingPlaces.votingOffices'])
            ->orderBy('created_at', 'desc')
            ->get();

        $comparisonData = null;
        
        if (count($electionIds) > 1) {
            $comparisonData = $this->getElectionComparisonData($electionIds);
        }

        return view('analytics.comparison', compact('election', 'elections', 'comparisonData'));
    }

    /**
     * Prédictions et tendances
     */
    public function predictions(Election $election)
    {
        $historicalData = $this->getHistoricalData($election->id);
        $predictions = $this->generatePredictions($historicalData);
        $trends = $this->analyzeTrends($historicalData);
        
        return view('analytics.predictions', compact('election', 'predictions', 'trends'));
    }

    /**
     * API pour les données en temps réel
     */
    public function realtimeData(Election $election, Request $request)
    {
        $type = $request->get('type', 'general');
        
        switch ($type) {
            case 'participation':
                return response()->json($this->getRealtimeParticipation($election->id));
            case 'results':
                return response()->json($this->getRealtimeResults($election->id));
            case 'regional':
                return response()->json($this->getRealtimeRegional($election->id));
            default:
                return response()->json($this->getRealtimeGeneral($election->id));
        }
    }

    /**
     * Export des rapports
     */
    public function exportReport(Election $election, Request $request)
    {
        $type = $request->get('type');
        $format = $request->get('format', 'pdf');
        
        switch ($type) {
            case 'dashboard':
                return $this->exportDashboardReport($election->id, $format);
            case 'regional':
                return $this->exportRegionalReport($election->id, $format);
            case 'comparison':
                return $this->exportComparisonReport($election->id, $format);
            case 'predictions':
                return $this->exportPredictionsReport($format);
            default:
                return $this->exportGeneralReport($election->id, $format);
        }
    }

    // ===== MÉTHODES SPÉCIFIQUES À UNE ÉLECTION =====

    /**
     * KPIs pour une élection spécifique
     */
    private function getElectionKPIs($electionId)
    {
        $election = Election::find($electionId);
        
        $totalCandidates = $election->candidates()->count();
        $totalVotingPlaces = $election->votingPlaces()->count();
        $totalVotingOffices = VotingOffice::whereHas('votingPlace', function($query) use ($electionId) {
            $query->where('election_id', $electionId);
        })->count();
        
        // Participation totale
        $totalVotes = VotingResult::whereHas('votingOffice.votingPlace', function($query) use ($electionId) {
            $query->where('election_id', $electionId);
        })->sum('total_voters');
        
        $totalRegistered = VotingResult::whereHas('votingOffice.votingPlace', function($query) use ($electionId) {
            $query->where('election_id', $electionId);
        })->sum('total_registered_voters');
        
        // Votes valides (somme des votes reçus par tous les candidats)
        $totalValidVotes = VotingResult::whereHas('votingOffice.votingPlace', function($query) use ($electionId) {
            $query->where('election_id', $electionId);
        })->sum('votes_received');
        
        $participationRate = $totalRegistered > 0 ? round(($totalVotes / $totalRegistered) * 100, 2) : 0;
        
        return [
            'total_candidates' => $totalCandidates,
            'total_voting_places' => $totalVotingPlaces,
            'total_voting_offices' => $totalVotingOffices,
            'total_votes' => $totalVotes,
            'total_valid_votes' => $totalValidVotes,
            'total_registered' => $totalRegistered,
            'participation_rate' => $participationRate
        ];
    }

    /**
     * Statistiques détaillées pour une élection
     */
    private function getDetailedElectionStats($electionId)
    {
        $election = Election::with(['electionType', 'candidates'])->find($electionId);
        
        // Résultats par candidat
        $candidateResults = VotingResult::whereHas('votingOffice.votingPlace', function($query) use ($electionId) {
            $query->where('election_id', $electionId);
        })
        ->selectRaw('candidate_id, SUM(votes_received) as total_votes')
        ->groupBy('candidate_id')
        ->with('candidate')
        ->orderByDesc('total_votes')
        ->get();
        
        // Participation par région
        $participationByRegion = $this->getParticipationByRegion($electionId);
        
        return [
            'election' => $election,
            'candidate_results' => $candidateResults,
            'participation_by_region' => $participationByRegion
        ];
    }

    /**
     * Tendances temporelles pour une élection
     */
    private function getElectionTemporalTrends($electionId)
    {
        // Participation par heure (si on a des données temporelles)
        $participationByHour = VotingResult::whereHas('votingOffice.votingPlace', function($query) use ($electionId) {
            $query->where('election_id', $electionId);
        })
        ->selectRaw('HOUR(created_at) as hour, AVG(total_voters) as avg_votes')
        ->groupBy('hour')
        ->orderBy('hour')
        ->get();
        
        return [
            'participation_by_hour' => $participationByHour
        ];
    }

    /**
     * Top régions par participation pour une élection
     */
    private function getTopRegionsByParticipation($electionId)
    {
        $regions = Region::with(['departments.communes.votingPlaces.votingOffices.votingResults'])
            ->get();
        
        $regionStats = [];
        
        foreach ($regions as $region) {
            $totalVotes = 0;
            $totalRegistered = 0;
            
            foreach ($region->departments as $department) {
                foreach ($department->communes as $commune) {
                    foreach ($commune->votingPlaces as $votingPlace) {
                        if ($votingPlace->election_id == $electionId) {
                            foreach ($votingPlace->votingOffices as $votingOffice) {
                                foreach ($votingOffice->votingResults as $result) {
                                    $totalVotes += $result->total_voters;
                                    $totalRegistered += $result->total_registered_voters;
                                }
                            }
                        }
                    }
                }
            }
            
            if ($totalRegistered > 0) {
                $regionStats[] = [
                    'region' => $region,
                    'total_votes' => $totalVotes,
                    'total_registered' => $totalRegistered,
                    'participation_rate' => round(($totalVotes / $totalRegistered) * 100, 2)
                ];
            }
        }
        
        // Trier par taux de participation
        usort($regionStats, function($a, $b) {
            return $b['participation_rate'] <=> $a['participation_rate'];
        });
        
        return array_slice($regionStats, 0, 5); // Top 5
    }

    /**
     * Résultats par candidat pour une élection
     */
    private function getCandidateResults($electionId)
    {
        return VotingResult::whereHas('votingOffice.votingPlace', function($query) use ($electionId) {
            $query->where('election_id', $electionId);
        })
        ->selectRaw('candidate_id, SUM(votes_received) as total_votes')
        ->groupBy('candidate_id')
        ->with('candidate')
        ->orderByDesc('total_votes')
        ->get();
    }

    /**
     * Total des votes exprimés pour une élection (pour vérification)
     */
    private function getTotalVotesExpressed($electionId)
    {
        return VotingResult::whereHas('votingOffice.votingPlace', function($query) use ($electionId) {
            $query->where('election_id', $electionId);
        })->sum('total_voters');
    }

    /**
     * Participation par région pour une élection
     */
    private function getParticipationByRegion($electionId)
    {
        $regions = Region::with(['departments.communes.votingPlaces.votingOffices.votingResults'])
            ->get();
        
        $data = [];
        
        foreach ($regions as $region) {
            $totalVotes = 0;
            $totalRegistered = 0;
            
            foreach ($region->departments as $department) {
                foreach ($department->communes as $commune) {
                    foreach ($commune->votingPlaces as $votingPlace) {
                        if ($votingPlace->election_id == $electionId) {
                            foreach ($votingPlace->votingOffices as $votingOffice) {
                                foreach ($votingOffice->votingResults as $result) {
                                    $totalVotes += $result->total_voters;
                                    $totalRegistered += $result->total_registered_voters;
                                }
                            }
                        }
                    }
                }
            }
            
            if ($totalRegistered > 0) {
                $data[] = [
                    'name' => $region->name,
                    'total_votes' => $totalVotes,
                    'total_registered' => $totalRegistered,
                    'participation_rate' => round(($totalVotes / $totalRegistered) * 100, 2)
                ];
            }
        }
        
        return $data;
    }

    // ===== MÉTHODES GÉNÉRIQUES (PLACEHOLDERS) =====

    private function getRegionalData($electionId)
    {
        return [
            'total_regions' => Region::count(),
            'total_departments' => Department::count(),
            'total_communes' => Commune::count(),
            'total_votes' => 0,
            'total_registered' => 0,
            'participation_rate' => 0
        ];
    }

    private function getRegionalAnalytics($regionId, $electionId)
    {
        return [
            'region_id' => $regionId,
            'election_id' => $electionId,
            'total_votes' => 0,
            'total_registered' => 0,
            'participation_rate' => 0
        ];
    }

    private function getElectionComparisonData($electionIds)
    {
        return [
            'elections' => Election::whereIn('id', $electionIds)->get(),
            'comparison_data' => []
        ];
    }

    private function getHistoricalData($electionId)
    {
        return [
            'election_id' => $electionId,
            'historical_trends' => []
        ];
    }

    private function generatePredictions($historicalData)
    {
        return [
            'predictions' => [],
            'confidence_level' => 0
        ];
    }

    private function analyzeTrends($historicalData)
    {
        return [
            'trends' => [],
            'analysis' => []
        ];
    }

    private function getRealtimeParticipation($electionId)
    {
        $election = Election::find($electionId);
        if (!$election) return null;
        
        $totalVotes = VotingResult::whereHas('votingOffice.votingPlace', function($query) use ($election) {
            $query->where('election_id', $election->id);
        })->sum('total_voters');
        
        $totalRegistered = VotingResult::whereHas('votingOffice.votingPlace', function($query) use ($election) {
            $query->where('election_id', $election->id);
        })->sum('total_registered_voters');
        
        $participationRate = $totalRegistered > 0 ? round(($totalVotes / $totalRegistered) * 100, 2) : 0;
        
        return [
            'election_id' => $electionId,
            'total_votes' => $totalVotes,
            'total_registered' => $totalRegistered,
            'participation_rate' => $participationRate,
            'timestamp' => now()
        ];
    }

    private function getRealtimeResults($electionId)
    {
        $election = Election::with('candidates')->find($electionId);
        if (!$election) return null;
        
        $results = [];
        
        foreach ($election->candidates as $candidate) {
            $votes = VotingResult::whereHas('votingOffice.votingPlace', function($query) use ($election) {
                $query->where('election_id', $election->id);
            })->where('candidate_id', $candidate->id)->sum('votes_received');
            
            $results[] = [
                'candidate_id' => $candidate->id,
                'candidate_name' => $candidate->first_name . ' ' . $candidate->last_name,
                'votes' => $votes
            ];
        }
        
        return [
            'election_id' => $electionId,
            'results' => $results,
            'timestamp' => now()
        ];
    }

    private function getRealtimeRegional($electionId)
    {
        $regions = Region::with(['departments.communes.votingPlaces.votingOffices.votingResults'])
            ->get();
        
        $regionalData = [];
        
        foreach ($regions as $region) {
            $totalVotes = 0;
            $totalRegistered = 0;
            
            foreach ($region->departments as $department) {
                foreach ($department->communes as $commune) {
                    foreach ($commune->votingPlaces as $votingPlace) {
                        if ($votingPlace->election_id == $electionId) {
                            foreach ($votingPlace->votingOffices as $votingOffice) {
                                foreach ($votingOffice->votingResults as $result) {
                                    $totalVotes += $result->total_voters;
                                    $totalRegistered += $result->total_registered_voters;
                                }
                            }
                        }
                    }
                }
            }
            
            if ($totalRegistered > 0) {
                $regionalData[] = [
                    'region_id' => $region->id,
                    'region_name' => $region->name,
                    'total_votes' => $totalVotes,
                    'total_registered' => $totalRegistered,
                    'participation_rate' => round(($totalVotes / $totalRegistered) * 100, 2)
                ];
            }
        }
        
        return [
            'election_id' => $electionId,
            'regional_data' => $regionalData,
            'timestamp' => now()
        ];
    }

    private function getRealtimeGeneral($electionId)
    {
        return [
            'election_id' => $electionId,
            'status' => 'active',
            'timestamp' => now()
        ];
    }

    private function exportDashboardReport($electionId, $format)
    {
        // Implémentation de l'export
        // TODO: Implémenter l'export PDF/Excel
        return response()->json(['message' => 'Export dashboard en cours de développement']);
    }

    private function exportRegionalReport($electionId, $format)
    {
        // Implémentation de l'export
        // TODO: Implémenter l'export PDF/Excel
        return response()->json(['message' => 'Export régional en cours de développement']);
    }

    private function exportComparisonReport($electionId, $format)
    {
        // Implémentation de l'export
        // TODO: Implémenter l'export PDF/Excel
        return response()->json(['message' => 'Export comparaison en cours de développement']);
    }

    private function exportPredictionsReport($format)
    {
        // Implémentation de l'export
        // TODO: Implémenter l'export PDF/Excel
        return response()->json(['message' => 'Export prédictions en cours de développement']);
    }

    private function exportGeneralReport($electionId, $format)
    {
        // Implémentation de l'export
        // TODO: Implémenter l'export PDF/Excel
        return response()->json(['message' => 'Export général en cours de développement']);
    }

    /**
     * Obtenir les statistiques par lieu de vote pour une élection
     */
    private function getVotingPlacesStats($electionId)
    {
        return VotingPlace::where('election_id', $electionId)
            ->with([
                'commune',
                'votingOffices' => function($query) {
                    $query->with('votingResults');
                }
            ])
            ->orderBy('name')
            ->get();
    }

    /**
     * Obtenir les statistiques par bureau de vote pour une élection
     */
    private function getVotingOfficesStats($electionId)
    {
        return VotingOffice::whereHas('votingPlace', function($query) use ($electionId) {
                $query->where('election_id', $electionId);
            })
            ->with([
                'votingPlace.commune',
                'votingResults'
            ])
            ->orderBy('name')
            ->get();
    }
}









