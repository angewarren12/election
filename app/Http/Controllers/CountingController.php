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

        // Recharger comme collection Eloquent avec eager loading (pour éviter l'erreur load sur Collection)
        $votingPlaces = \App\Models\VotingPlace::with([
            'votingOffices' => function($query) {
                $query->withCount(['votingCounts as today_count' => function($q) {
                    $q->whereDate('counted_at', today());
                }]);
            },
            'commune.sousPrefecture.department.region'
        ])->whereIn('id', $votingPlaceIds)->get();

        // Récupérer ou créer une session de comptage pour aujourd'hui
        $countSession = $this->getOrCreateTodaySession($election);

        return view('counting.index', compact('votingPlaces', 'election', 'countSession'));
    }

    /**
     * Incrémenter le compteur d'un bureau de vote
     */
    public function increment(Request $request, $votingOfficeId)
    {
        $user = Auth::user();
        
        // Vérifier que le bureau de vote est assigné au superviseur
        $votingOffice = \App\Models\VotingOffice::findOrFail($votingOfficeId);
        $assignedOffices = $user->getAssignedVotingOffices($votingOffice->votingPlace->election_id);
        
        if (!$assignedOffices->contains('id', $votingOfficeId)) {
            return response()->json(['error' => 'Non autorisé'], 403);
        }

        // Récupérer ou créer une session de comptage
        $election = Election::where('is_active', true)->first();
        $countSession = $this->getOrCreateTodaySession($election);

        // Créer un nouveau comptage
        $votingCount = VotingCount::create([
            'voting_office_id' => $votingOfficeId,
            'counted_by' => $user->id,
            'count_value' => 1,
            'counted_at' => now(),
            'count_session_id' => $countSession->id,
        ]);

        // Calculer le total actuel pour ce bureau
        $totalToday = VotingCount::where('voting_office_id', $votingOfficeId)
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
            'total_today' => $totalToday,
            'total_current_hour' => $totalCurrentHour,
            'last_count_time' => $votingCount->counted_at->format('H:i:s'),
            'count_id' => $votingCount->id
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
            
            'total_offices' => $officeIds->count(),
            
            'last_activity' => VotingCount::whereIn('voting_office_id', $officeIds)
                ->where('counted_by', $user->id)
                ->latest('counted_at')
                ->value('counted_at'),
        ];

        return response()->json($stats);
    }

    /**
     * Récupérer ou créer une session de comptage pour aujourd'hui
     */
    private function getOrCreateTodaySession($election)
    {
        $today = today();
        
        // Chercher une session active pour aujourd'hui
        $session = CountSession::where('election_id', $election->id)
            ->where('status', 'active')
            ->whereDate('start_time', $today)
            ->first();

        if (!$session) {
            // Créer une nouvelle session pour aujourd'hui
            $session = CountSession::create([
                'election_id' => $election->id,
                'session_name' => 'Session du ' . $today->format('d/m/Y'),
                'start_time' => $today->startOfDay(),
                'status' => 'active',
                'description' => 'Session de comptage automatique pour ' . $today->format('d/m/Y'),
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