<?php

namespace App\Http\Controllers;

use App\Models\VotingCount;
use App\Models\CountSession;
use App\Models\Election;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class CountingController extends Controller
{
    /**
     * Afficher la page de comptage pour les superviseurs
     */
    public function index()
    {
        $user = Auth::user();
        
        // Récupérer l'élection active
        $election = Election::where('is_active', true)->first();
        if (!$election) {
            return redirect()->route('dashboard.v2')->with('error', 'Aucune élection active trouvée.');
        }

        // Récupérer les lieux de vote assignés au superviseur
        $assignedPlaces = $user->getAssignedVotingPlaces($election->id);
        $votingPlaceIds = collect($assignedPlaces)->pluck('id')->filter()->values();

        // Pour les superviseurs de bureau de vote, filtrer les bureaux assignés
        $assignedOfficeIds = null;
        if ($user->getPrimaryRole($election->id) === 'voting_office_supervisor') {
            $assignedOffices = $user->getAssignedVotingOffices($election->id);
            $assignedOfficeIds = $assignedOffices->pluck('id')->toArray();
        }

        // Recharger comme collection Eloquent avec eager loading (pour éviter l'erreur load sur Collection)
        $votingPlaces = \App\Models\VotingPlace::with([
            'votingOffices' => function($query) use ($assignedOfficeIds) {
                $query->withSum(['votingCounts as today_count' => function($q) {
                    $q->whereDate('counted_at', today());
                }], 'count_value')
                ->with(['votingCounts' => function($q) {
                    $q->whereDate('counted_at', today())->latest('counted_at')->limit(1);
                }]);
                
                // Filtrer les bureaux pour les superviseurs de bureau de vote
                if ($assignedOfficeIds !== null) {
                    $query->whereIn('id', $assignedOfficeIds);
                }
            },
            'commune.department.region'
        ])->whereIn('id', $votingPlaceIds)->get();
        
        \Log::info('Voting places found: ' . $votingPlaces->count());
        \Log::info('Voting places: ', $votingPlaces->toArray());

        // Récupérer la session de comptage de l'élection
        $countSession = $this->getElectionSession($election);

        // Récupérer les communes et sous-préfectures pour les filtres
        $communes = \App\Models\Commune::with('department.region')->orderBy('name')->get();
        $sousPrefectures = \App\Models\SousPrefecture::with('department.region')->orderBy('name')->get();

        return view('counting.index', compact('votingPlaces', 'election', 'countSession', 'communes', 'sousPrefectures'));
    }

    /**
     * Incrémenter le compteur d'un bureau de vote
     */
    public function increment(Request $request, $votingOfficeId)
    {
        $user = Auth::user();
        
        // Vérifier que le bureau de vote est assigné au superviseur (ou admin)
        $votingOffice = \App\Models\VotingOffice::findOrFail($votingOfficeId);
        $assignedOffices = $user->getAssignedVotingOffices($votingOffice->votingPlace->election_id);
        
        // Admin a accès à tous les bureaux
        if (!$user->isAdmin() && !$assignedOffices->contains('id', $votingOfficeId)) {
            return response()->json(['error' => 'Non autorisé'], 403);
        }

        // Validation des données
        $request->validate([
            'count_value' => 'required|integer|min:1|max:1000',
            'notes' => 'nullable|string|max:500',
            'total_type' => 'required|in:increment,set_total'
        ]);

        $countValue = $request->count_value ?? 1;
        $notes = $request->notes;
        $totalType = $request->total_type ?? 'increment';

        // Calculer le total actuel pour validation
        $currentTotal = VotingCount::where('voting_office_id', $votingOfficeId)
            ->whereDate('counted_at', today())
            ->sum('count_value');

        // Récupérer la population électorale du bureau
        $registeredVoters = $votingOffice->registered_voters;

        // Calculer le nouveau total après l'opération
        $newTotal = ($totalType === 'set_total') ? $countValue : ($currentTotal + $countValue);

        // Vérifier qu'on ne dépasse pas la population électorale
        if ($newTotal > $registeredVoters) {
            return response()->json([
                'error' => "Impossible d'ajouter $countValue votes. Le total ($newTotal) dépasserait la population électorale ($registeredVoters votants inscrits)"
            ], 422);
        }

        // Si c'est un set_total, vérifier qu'il n'est pas inférieur au total actuel
        if ($totalType === 'set_total' && $countValue < $currentTotal) {
            return response()->json([
                'error' => "Le nouveau total ($countValue) ne peut pas être inférieur au total actuel ($currentTotal)"
            ], 422);
        }

        // Calculer la valeur à ajouter
        $valueToAdd = ($totalType === 'set_total') ? ($countValue - $currentTotal) : $countValue;

        // Récupérer la session de comptage de l'élection
        $election = Election::where('is_active', true)->first();
        $countSession = $this->getElectionSession($election);

        // Créer un nouveau comptage
        $votingCount = VotingCount::create([
            'voting_office_id' => $votingOfficeId,
            'counted_by' => $user->id,
            'count_value' => $valueToAdd,
            'counted_at' => now(),
            'count_session_id' => $countSession->id,
            'notes' => $notes,
        ]);

        // Calculer les nouveaux totaux
        $newTotalToday = VotingCount::where('voting_office_id', $votingOfficeId)
            ->whereDate('counted_at', today())
            ->sum('count_value');

        $totalCurrentHour = VotingCount::where('voting_office_id', $votingOfficeId)
            ->whereBetween('counted_at', [
                now()->startOfHour(),
                now()->endOfHour()
            ])
            ->sum('count_value');

        return response()->json([
            'success' => true,
            'total_today' => $newTotalToday,
            'total_current_hour' => $totalCurrentHour,
            'last_count_time' => $votingCount->counted_at->format('H:i:s'),
            'count_id' => $votingCount->id,
            'value_added' => $valueToAdd,
            'operation_type' => $totalType,
            'registered_voters' => $votingOffice->registered_voters,
            'participation_rate' => $votingOffice->registered_voters > 0 ? round(($newTotalToday / $votingOffice->registered_voters) * 100, 1) : 0,
        ]);
    }

    /**
     * Obtenir l'historique des comptages d'un bureau de vote
     */
    public function getOfficeHistory($votingOfficeId)
    {
        $user = Auth::user();
        
        // Vérifier les permissions
        $votingOffice = \App\Models\VotingOffice::findOrFail($votingOfficeId);
        $assignedOffices = $user->getAssignedVotingOffices($votingOffice->votingPlace->election_id);
        
        if (!$assignedOffices->contains('id', $votingOfficeId)) {
            return response()->json(['error' => 'Non autorisé'], 403);
        }

        $history = VotingCount::where('voting_office_id', $votingOfficeId)
            ->with('countedBy')
            ->orderBy('counted_at', 'desc')
            ->limit(20)
            ->get()
            ->map(function($count) {
                return [
                    'id' => $count->id,
                    'count_value' => $count->count_value,
                    'counted_at' => $count->counted_at->format('d/m/Y H:i:s'),
                    'counted_by' => $count->countedBy->name ?? 'Inconnu',
                    'notes' => $count->notes,
                ];
            });

        return response()->json([
            'success' => true,
            'history' => $history,
            'office_name' => $votingOffice->name,
        ]);
    }

    /**
     * Obtenir les statistiques d'un bureau de vote
     */
    public function getStats($votingOfficeId)
    {
        $user = Auth::user();
        
        // Vérifier les permissions
        $votingOffice = \App\Models\VotingOffice::findOrFail($votingOfficeId);
        $assignedOffices = $user->getAssignedVotingOffices($votingOffice->votingPlace->election_id);
        
        if (!$assignedOffices->contains('id', $votingOfficeId)) {
            return response()->json(['error' => 'Non autorisé'], 403);
        }

        $stats = [
            'total_today' => VotingCount::where('voting_office_id', $votingOfficeId)
                ->whereDate('counted_at', today())
                ->sum('count_value'),
            
            'total_current_hour' => VotingCount::where('voting_office_id', $votingOfficeId)
                ->whereBetween('counted_at', [
                    now()->startOfHour(),
                    now()->endOfHour()
                ])
                ->sum('count_value'),
            
            'hourly_stats' => VotingCount::getHourlyStats($votingOfficeId),
            
            'last_count_time' => VotingCount::where('voting_office_id', $votingOfficeId)
                ->latest('counted_at')
                ->value('counted_at'),
        ];

        return response()->json($stats);
    }

    /**
     * Obtenir les statistiques globales du superviseur
     */
    public function getSupervisorStats()
    {
        $user = Auth::user();
        $election = Election::where('is_active', true)->first();
        
        if (!$election) {
            return response()->json(['error' => 'Aucune élection active'], 404);
        }

        $assignedOffices = $user->getAssignedVotingOffices($election->id);
        $officeIds = $assignedOffices->pluck('id');

        $stats = [
            'total_today' => VotingCount::whereIn('voting_office_id', $officeIds)
                ->whereDate('counted_at', today())
                ->sum('count_value'),
            
            'total_current_hour' => VotingCount::whereIn('voting_office_id', $officeIds)
                ->whereBetween('counted_at', [
                    now()->startOfHour(),
                    now()->endOfHour()
                ])
                ->sum('count_value'),
            
            'offices_counted_today' => VotingCount::whereIn('voting_office_id', $officeIds)
                ->whereDate('counted_at', today())
                ->distinct('voting_office_id')
                ->count('voting_office_id'),
            
            'last_activity' => VotingCount::whereIn('voting_office_id', $officeIds)
                ->where('counted_by', $user->id)
                ->latest('counted_at')
                ->value('counted_at'),
        ];

        return response()->json($stats);
    }

    /**
     * Récupérer la session de comptage de l'élection (UNE SEULE session par élection)
     */
    private function getElectionSession($election)
    {
        // Récupérer LA session de l'élection (il n'y en a qu'une)
        $session = CountSession::where('election_id', $election->id)->first();
        
        // Si elle n'existe pas (migration d'anciennes données), la créer
        if (!$session) {
            $session = CountSession::create([
                'election_id' => $election->id,
                'session_name' => 'Session ' . $election->name,
                'start_time' => $election->start_date ?? now(),
                'status' => 'active',
                'description' => 'Session de comptage pour ' . $election->name,
            ]);
        }
        
        return $session;
    }

    /**
     * Afficher l'historique des comptages
     */
    public function history()
    {
        $user = Auth::user();
        $election = Election::where('is_active', true)->first();
        
        if (!$election) {
            return redirect()->route('dashboard.v2')->with('error', 'Aucune élection active trouvée.');
        }

        $assignedOffices = $user->getAssignedVotingOffices($election->id);
        $officeIds = $assignedOffices->pluck('id');

        // Récupérer les comptages des 7 derniers jours
        $votingCounts = VotingCount::whereIn('voting_office_id', $officeIds)
            ->with(['votingOffice.votingPlace', 'countSession'])
            ->where('counted_at', '>=', now()->subDays(7))
            ->orderBy('counted_at', 'desc')
            ->paginate(50);

        return view('counting.history', compact('votingCounts', 'election'));
    }
}