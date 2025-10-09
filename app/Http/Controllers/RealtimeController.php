<?php

namespace App\Http\Controllers;

use App\Models\VotingCount;
use App\Models\CountSession;
use App\Models\Election;
use App\Models\VotingOffice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class RealtimeController extends Controller
{
    /**
     * API: Agrégats par lieu de vote (temps réel)
     */
    public function places(Request $request)
    {
        $election = Election::where('is_active', true)->first();
        if (!$election) {
            return response()->json(['error' => 'Aucune élection active'], 404);
        }

        $startTime = $request->get('start_time');
        $endTime = $request->get('end_time');
        $regionId = $request->get('region_id');
        $departmentId = $request->get('department_id');
        $communeId = $request->get('commune_id');
        $search = $request->get('search');

        // Base: comptages joints aux bureaux -> lieux
        $countsQuery = VotingCount::query()
            ->selectRaw('voting_offices.voting_place_id as place_id, SUM(voting_counts.count_value) as total, COUNT(DISTINCT voting_counts.voting_office_id) as offices_counted, MAX(voting_counts.counted_at) as last_count_at')
            ->join('voting_offices', 'voting_offices.id', '=', 'voting_counts.voting_office_id')
            ->join('voting_places', 'voting_places.id', '=', 'voting_offices.voting_place_id')
            ->where('voting_places.election_id', $election->id);

        if ($startTime) {
            $countsQuery->where('voting_counts.counted_at', '>=', Carbon::parse($startTime));
        } else {
            // par défaut: aujourd'hui
            $countsQuery->whereDate('voting_counts.counted_at', today());
        }
        if ($endTime) {
            $countsQuery->where('voting_counts.counted_at', '<=', Carbon::parse($endTime));
        }

        // Filtres géographiques
        if ($communeId) {
            $countsQuery->where('voting_places.commune_id', $communeId);
        } elseif ($departmentId) {
            $countsQuery->join('communes', 'communes.id', '=', 'voting_places.commune_id')
                ->join('sous_prefectures', 'sous_prefectures.id', '=', 'communes.sous_prefecture_id')
                ->where('sous_prefectures.department_id', $departmentId);
        } elseif ($regionId) {
            $countsQuery->join('communes', 'communes.id', '=', 'voting_places.commune_id')
                ->join('sous_prefectures', 'sous_prefectures.id', '=', 'communes.sous_prefecture_id')
                ->join('departments', 'departments.id', '=', 'sous_prefectures.department_id')
                ->where('departments.region_id', $regionId);
        }

        $countsQuery->groupBy('voting_offices.voting_place_id');

        // Récupération des lieux avec méta
        $places = \App\Models\VotingPlace::with(['commune.sousPrefecture.department.region'])
            ->where('election_id', $election->id)
            ->when($communeId, fn($q) => $q->where('commune_id', $communeId))
            ->when($search, fn($q) => $q->where('name', 'like', "%$search%"))
            ->get()
            ->keyBy('id');

        $aggregates = $countsQuery->get()->keyBy('place_id');

        // Construire la réponse cards
        $cards = [];
        foreach ($places as $placeId => $place) {
            $agg = $aggregates->get($placeId);
            $cards[] = [
                'id' => $place->id,
                'name' => $place->name,
                'commune' => $place->commune->name,
                'sous_prefecture' => $place->commune->sousPrefecture->name,
                'department' => $place->commune->sousPrefecture->department->name,
                'region' => $place->commune->sousPrefecture->department->region->name,
                'total' => $agg ? (int)$agg->total : 0,
                'offices_counted' => $agg ? (int)$agg->offices_counted : 0,
                'total_offices' => $place->votingOffices()->count(),
                'last_count_at' => $agg && $agg->last_count_at ? Carbon::parse($agg->last_count_at)->toDateTimeString() : null,
            ];
        }

        // Tri par total desc par défaut
        usort($cards, function($a, $b) {
            return $b['total'] <=> $a['total'];
        });

        return response()->json([
            'items' => $cards,
            'updated_at' => now()->toDateTimeString()
        ]);
    }
    /**
     * Afficher le dashboard temps réel pour les admins
     */
    public function index()
    {
        $election = Election::where('is_active', true)->first();
        if (!$election) {
            return redirect()->route('dashboard.v2')->with('error', 'Aucune élection active trouvée.');
        }

        // Statistiques générales
        $stats = $this->getGeneralStats($election);
        
        // Données pour les graphiques
        $hourlyData = $this->getHourlyData($election);
        $regionalData = $this->getRegionalData($election);
        
        // Derniers comptages
        $recentCounts = $this->getRecentCounts($election);
        
        // Sessions actives
        $activeSessions = CountSession::where('election_id', $election->id)
            ->where('status', 'active')
            ->orderBy('start_time', 'desc')
            ->get();

        return view('realtime.index', compact(
            'election', 
            'stats', 
            'hourlyData', 
            'regionalData', 
            'recentCounts', 
            'activeSessions'
        ));
    }

    /**
     * Filtrer les données par période
     */
    public function filter(Request $request)
    {
        $election = Election::where('is_active', true)->first();
        if (!$election) {
            return response()->json(['error' => 'Aucune élection active'], 404);
        }

        $startTime = $request->get('start_time');
        $endTime = $request->get('end_time');
        $regionId = $request->get('region_id');
        $departmentId = $request->get('department_id');
        $communeId = $request->get('commune_id');

        $query = VotingCount::with([
            'votingOffice.votingPlace.commune.sousPrefecture.department.region',
            'countedBy'
        ]);

        // Filtrer par élection
        $query->whereHas('votingOffice.votingPlace', function($q) use ($election) {
            $q->where('election_id', $election->id);
        });

        // Filtrer par période
        if ($startTime) {
            $query->where('counted_at', '>=', Carbon::parse($startTime));
        }
        if ($endTime) {
            $query->where('counted_at', '<=', Carbon::parse($endTime));
        }

        // Filtrer par région
        if ($regionId) {
            $query->whereHas('votingOffice.votingPlace.commune.sousPrefecture.department', function($q) use ($regionId) {
                $q->where('region_id', $regionId);
            });
        }

        // Filtrer par département
        if ($departmentId) {
            $query->whereHas('votingOffice.votingPlace.commune.sousPrefecture', function($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            });
        }

        // Filtrer par commune
        if ($communeId) {
            $query->whereHas('votingOffice.votingPlace', function($q) use ($communeId) {
                $q->where('commune_id', $communeId);
            });
        }

        $counts = $query->orderBy('counted_at', 'desc')->paginate(100);

        return response()->json([
            'counts' => $counts->items(),
            'total' => $counts->total(),
            'stats' => $this->getFilteredStats($query->get())
        ]);
    }

    /**
     * Obtenir les statistiques générales
     */
    private function getGeneralStats($election)
    {
        $totalOffices = VotingOffice::whereHas('votingPlace', function($q) use ($election) {
            $q->where('election_id', $election->id);
        })->count();

        $totalToday = VotingCount::whereHas('votingOffice.votingPlace', function($q) use ($election) {
            $q->where('election_id', $election->id);
        })->whereDate('counted_at', today())->sum('count_value');

        $totalCurrentHour = VotingCount::whereHas('votingOffice.votingPlace', function($q) use ($election) {
            $q->where('election_id', $election->id);
        })->whereBetween('counted_at', [
            now()->startOfHour(),
            now()->endOfHour()
        ])->sum('count_value');

        $activeSupervisors = VotingCount::whereHas('votingOffice.votingPlace', function($q) use ($election) {
            $q->where('election_id', $election->id);
        })->whereDate('counted_at', today())
        ->distinct('counted_by')
        ->count('counted_by');

        return [
            'total_offices' => $totalOffices,
            'total_today' => $totalToday,
            'total_current_hour' => $totalCurrentHour,
            'active_supervisors' => $activeSupervisors,
            'participation_rate' => $totalOffices > 0 ? round(($totalToday / ($totalOffices * 100)) * 100, 1) : 0
        ];
    }

    /**
     * Obtenir les données horaires
     */
    private function getHourlyData($election)
    {
        $hourlyStats = VotingCount::whereHas('votingOffice.votingPlace', function($q) use ($election) {
            $q->where('election_id', $election->id);
        })
        ->whereDate('counted_at', today())
        ->selectRaw('HOUR(counted_at) as hour, SUM(count_value) as total')
        ->groupBy('hour')
        ->orderBy('hour')
        ->get();

        $labels = [];
        $data = [];

        for ($i = 0; $i < 24; $i++) {
            $labels[] = sprintf('%02d:00', $i);
            $stat = $hourlyStats->firstWhere('hour', $i);
            $data[] = $stat ? $stat->total : 0;
        }

        return [
            'labels' => $labels,
            'data' => $data
        ];
    }

    /**
     * Obtenir les données régionales
     */
    private function getRegionalData($election)
    {
        $regionalStats = VotingCount::whereHas('votingOffice.votingPlace', function($q) use ($election) {
            $q->where('election_id', $election->id);
        })
        ->with('votingOffice.votingPlace.commune.sousPrefecture.department.region')
        ->get()
        ->groupBy(function($count) {
            return $count->votingOffice->votingPlace->commune->sousPrefecture->department->region->name;
        })
        ->map(function($group) {
            return $group->sum('count_value');
        })
        ->sortDesc();

        return [
            'labels' => $regionalStats->keys()->toArray(),
            'data' => $regionalStats->values()->toArray()
        ];
    }

    /**
     * Obtenir les derniers comptages
     */
    private function getRecentCounts($election)
    {
        return VotingCount::whereHas('votingOffice.votingPlace', function($q) use ($election) {
            $q->where('election_id', $election->id);
        })
        ->with([
            'votingOffice.votingPlace.commune.sousPrefecture.department.region',
            'countedBy'
        ])
        ->orderBy('counted_at', 'desc')
        ->limit(20)
        ->get();
    }

    /**
     * API: Détail d'un lieu (agrégats par bureau)
     */
    public function placeDetail(Request $request, $votingPlaceId)
    {
        $election = Election::where('is_active', true)->first();
        if (!$election) {
            return response()->json(['error' => 'Aucune élection active'], 404);
        }

        $place = \App\Models\VotingPlace::with(['commune.sousPrefecture.department.region'])
            ->where('election_id', $election->id)
            ->findOrFail($votingPlaceId);

        $startTime = $request->get('start_time');
        $endTime = $request->get('end_time');

        $offices = \App\Models\VotingOffice::where('voting_place_id', $place->id)
            ->with(['votingCounts' => function($q) use ($startTime, $endTime) {
                if ($startTime) { $q->where('counted_at', '>=', Carbon::parse($startTime)); }
                if ($endTime) { $q->where('counted_at', '<=', Carbon::parse($endTime)); }
                if (!$startTime) { $q->whereDate('counted_at', today()); }
            }])
            ->get();

        $items = [];
        foreach ($offices as $office) {
            $total = $office->votingCounts->sum('count_value');
            $last = optional($office->votingCounts->sortByDesc('counted_at')->first())->counted_at;
            $items[] = [
                'id' => $office->id,
                'name' => $office->name,
                'code' => $office->code,
                'total' => $total,
                'last_count_at' => $last ? $last->toDateTimeString() : null,
            ];
        }

        return response()->json([
            'place' => [
                'id' => $place->id,
                'name' => $place->name,
                'commune' => $place->commune->name,
                'sous_prefecture' => $place->commune->sousPrefecture->name,
                'department' => $place->commune->sousPrefecture->department->name,
                'region' => $place->commune->sousPrefecture->department->region->name,
            ],
            'offices' => $items
        ]);
    }

    /**
     * Obtenir les statistiques filtrées
     */
    private function getFilteredStats($counts)
    {
        $total = $counts->sum('count_value');
        $uniqueOffices = $counts->pluck('voting_office_id')->unique()->count();
        $uniqueSupervisors = $counts->pluck('counted_by')->unique()->count();

        return [
            'total_counts' => $total,
            'unique_offices' => $uniqueOffices,
            'unique_supervisors' => $uniqueSupervisors,
            'avg_per_office' => $uniqueOffices > 0 ? round($total / $uniqueOffices, 1) : 0
        ];
    }

    /**
     * Obtenir les données pour un graphique de comparaison
     */
    public function getComparisonData(Request $request)
    {
        $election = Election::where('is_active', true)->first();
        if (!$election) {
            return response()->json(['error' => 'Aucune élection active'], 404);
        }

        $period1Start = $request->get('period1_start');
        $period1End = $request->get('period1_end');
        $period2Start = $request->get('period2_start');
        $period2End = $request->get('period2_end');

        $period1Data = VotingCount::whereHas('votingOffice.votingPlace', function($q) use ($election) {
            $q->where('election_id', $election->id);
        })
        ->whereBetween('counted_at', [Carbon::parse($period1Start), Carbon::parse($period1End)])
        ->sum('count_value');

        $period2Data = VotingCount::whereHas('votingOffice.votingPlace', function($q) use ($election) {
            $q->where('election_id', $election->id);
        })
        ->whereBetween('counted_at', [Carbon::parse($period2Start), Carbon::parse($period2End)])
        ->sum('count_value');

        return response()->json([
            'period1' => [
                'label' => 'Période 1',
                'value' => $period1Data,
                'start' => $period1Start,
                'end' => $period1End
            ],
            'period2' => [
                'label' => 'Période 2', 
                'value' => $period2Data,
                'start' => $period2Start,
                'end' => $period2End
            ]
        ]);
    }

    /**
     * Exporter les données en CSV
     */
    public function export(Request $request)
    {
        $election = Election::where('is_active', true)->first();
        if (!$election) {
            return response()->json(['error' => 'Aucune élection active'], 404);
        }

        $startTime = $request->get('start_time');
        $endTime = $request->get('end_time');

        $query = VotingCount::with([
            'votingOffice.votingPlace.commune.sousPrefecture.department.region',
            'countedBy'
        ])->whereHas('votingOffice.votingPlace', function($q) use ($election) {
            $q->where('election_id', $election->id);
        });

        if ($startTime) {
            $query->where('counted_at', '>=', Carbon::parse($startTime));
        }
        if ($endTime) {
            $query->where('counted_at', '<=', Carbon::parse($endTime));
        }

        $counts = $query->orderBy('counted_at', 'desc')->get();

        $csvData = [];
        $csvData[] = ['Date', 'Heure', 'Bureau de Vote', 'Lieu de Vote', 'Commune', 'Département', 'Région', 'Compté par', 'Valeur'];

        foreach ($counts as $count) {
            $csvData[] = [
                $count->counted_at->format('d/m/Y'),
                $count->counted_at->format('H:i:s'),
                $count->votingOffice->name,
                $count->votingOffice->votingPlace->name,
                $count->votingOffice->votingPlace->commune->name,
                $count->votingOffice->votingPlace->commune->sousPrefecture->department->name,
                $count->votingOffice->votingPlace->commune->sousPrefecture->department->region->name,
                $count->countedBy->name,
                $count->count_value
            ];
        }

        $filename = 'comptages_' . now()->format('Y-m-d_H-i-s') . '.csv';
        
        return response()->streamDownload(function() use ($csvData) {
            $file = fopen('php://output', 'w');
            foreach ($csvData as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        }, $filename, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"'
        ]);
    }
}