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
use App\Services\ResultsAggregator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AnalyticsController extends Controller
{
    protected $resultsAggregator;

    public function __construct(ResultsAggregator $resultsAggregator)
    {
        $this->resultsAggregator = $resultsAggregator;
    }

    /**
     * Tableau de bord analytics principal
     */
    public function dashboard(Election $election)
    {
        $user = auth()->user();
        
        // Charger l'élection avec ses relations
        $election->load(['electionType', 'candidates']);
        
        // Récupérer toutes les élections pour le sélecteur
        $elections = Election::with('electionType')
            ->orderBy('start_date', 'desc')
            ->get();

        return view('analytics.dashboard', compact('election', 'elections'));
    }

    /**
     * API: Récupérer les données du dashboard pour une élection
     */
    public function getDashboardData(Election $election, Request $request)
    {
        $user = auth()->user();
        
        // Utiliser le cache pour optimiser (5 minutes)
        $cacheKey = "analytics_dashboard_{$election->id}_" . ($user->isAdmin() ? 'admin' : "user_{$user->id}");
        
        $data = Cache::remember($cacheKey, 300, function() use ($election, $user) {
            // 1. KPIs globaux depuis ResultsAggregator
            $globalTotals = $this->resultsAggregator->getElectionTotals($election->id);
            
            // 2. Résultats par candidat (depuis ResultsAggregator.candidate_totals)
            $candidateResults = $this->formatCandidateResults($election, $globalTotals['candidate_totals']);
            
            // 3. Participation par région
            $regionalParticipation = $this->getRegionalParticipation($election);
            
            // 4. Top/Flop régions
            $topRegions = $this->getTopRegions($regionalParticipation);
            
            // 5. Tendances temporelles
            $trends = $this->getTemporalTrends($election);
            
            // 6. Statistiques additionnelles
            $additionalStats = $this->getAdditionalStats($election);
        
        return [
                'global_totals' => $globalTotals,
            'candidate_results' => $candidateResults,
                'regional_participation' => $regionalParticipation,
                'top_regions' => $topRegions,
                'trends' => $trends,
                'additional_stats' => $additionalStats,
                'last_update' => now()->toIso8601String(),
            ];
        });
        
        return response()->json($data);
    }

    /**
     * Formater les résultats des candidats depuis ResultsAggregator
     */
    private function formatCandidateResults(Election $election, array $candidateTotals)
    {
        $results = [];
        
        foreach ($candidateTotals as $candidateData) {
            $candidate = $candidateData['candidate'];
            
            $results[] = [
                'id' => $candidate->id,
                'name' => $candidate->first_name . ' ' . $candidate->last_name,
                'nickname' => $candidate->nickname,
                'political_party' => $candidate->political_party,
                'photo' => $candidate->photo ? asset('storage/candidates/' . $candidate->photo) : null,
                'votes' => $candidateData['total_votes'],
                'percentage' => $candidateData['percentage'],
                'color' => $this->getCandidateColor($candidate->id),
            ];
        }
        
        return $results;
    }

    /**
     * Participation par région
     */
    private function getRegionalParticipation(Election $election)
    {
        $regions = Region::with(['departments.communes.votingPlaces' => function($query) use ($election) {
            $query->where('election_id', $election->id)
                ->with('votingOffices.votingResults');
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
                            // Utiliser les derniers résultats de chaque bureau
                            $latestResult = $office->votingResults()
                                ->orderBy('created_at', 'desc')
                                ->first();
                            
                            if ($latestResult) {
                                $totalRegistered += $latestResult->total_registered_voters ?? 0;
                                $totalVoters += $latestResult->total_voters ?? 0;
                                $totalValid += $latestResult->total_valid_votes ?? 0;
                            }
                        }
                    }
                }
            }
            
            $participationRate = $totalRegistered > 0 
                ? round(($totalVoters / $totalRegistered) * 100, 2) 
                : 0;
            
            $regionalData[] = [
                'id' => $region->id,
                    'name' => $region->name,
                    'total_registered' => $totalRegistered,
                'total_voters' => $totalVoters,
                'total_valid' => $totalValid,
                'participation_rate' => $participationRate,
            ];
        }
        
        return $regionalData;
    }

    /**
     * Top 5 et Flop 5 régions par participation
     */
    private function getTopRegions($regionalParticipation)
    {
        // Trier par taux de participation
        $sorted = collect($regionalParticipation)->sortByDesc('participation_rate');
        
        return [
            'top5' => $sorted->take(5)->values()->all(),
            'flop5' => $sorted->reverse()->take(5)->values()->all(),
        ];
    }

    /**
     * Tendances temporelles (participation au fil du temps)
     */
    private function getTemporalTrends(Election $election)
    {
        // Récupérer les résultats groupés par heure de création
        $hourlyData = VotingResult::whereHas('votingOffice.votingPlace', function($query) use ($election) {
            $query->where('election_id', $election->id);
        })
        ->select(
            DB::raw('DATE_FORMAT(created_at, "%Y-%m-%d %H:00:00") as hour'),
            DB::raw('SUM(total_voters) as voters'),
            DB::raw('SUM(total_registered_voters) as registered'),
            DB::raw('COUNT(DISTINCT voting_office_id) as offices_count')
        )
        ->groupBy('hour')
        ->orderBy('hour')
        ->get();
        
        $trends = [];
        $cumulativeVoters = 0;
        $cumulativeRegistered = 0;
        
        foreach ($hourlyData as $data) {
            $cumulativeVoters += $data->voters;
            $cumulativeRegistered += $data->registered;
            
            $participationRate = $cumulativeRegistered > 0 
                ? round(($cumulativeVoters / $cumulativeRegistered) * 100, 2) 
                : 0;
            
            $trends[] = [
                'timestamp' => $data->hour,
                'cumulative_voters' => $cumulativeVoters,
                'cumulative_registered' => $cumulativeRegistered,
                'participation_rate' => $participationRate,
                'offices_reporting' => $data->offices_count,
            ];
        }
        
        return $trends;
    }

    /**
     * Statistiques additionnelles
     */
    private function getAdditionalStats(Election $election)
    {
        $totalVotingPlaces = VotingPlace::where('election_id', $election->id)->count();
        $totalVotingOffices = VotingOffice::whereHas('votingPlace', function($query) use ($election) {
            $query->where('election_id', $election->id);
        })->count();
        
        // Bureaux avec résultats
        $officesWithResults = VotingOffice::whereHas('votingPlace', function($query) use ($election) {
            $query->where('election_id', $election->id);
        })
        ->whereHas('votingResults')
        ->distinct()
        ->count();
        
        $reportingRate = $totalVotingOffices > 0 
            ? round(($officesWithResults / $totalVotingOffices) * 100, 2) 
            : 0;
        
        return [
            'total_voting_places' => $totalVotingPlaces,
            'total_voting_offices' => $totalVotingOffices,
            'offices_with_results' => $officesWithResults,
            'reporting_rate' => $reportingRate,
            'total_candidates' => $election->candidates()->count(),
            'total_regions' => Region::count(),
        ];
    }

    /**
     * Couleur pour un candidat (pour les graphiques)
     */
    private function getCandidateColor($candidateId)
    {
        $colors = [
            '#6366f1', // Indigo
            '#ec4899', // Pink
            '#8b5cf6', // Purple
            '#14b8a6', // Teal
            '#f59e0b', // Amber
            '#ef4444', // Red
            '#10b981', // Green
            '#3b82f6', // Blue
            '#f97316', // Orange
            '#06b6d4', // Cyan
        ];
        
        return $colors[($candidateId - 1) % count($colors)];
    }
}
