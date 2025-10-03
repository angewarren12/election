<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Election;
use App\Models\ElectionType;
use App\Models\Region;
use App\Models\VotingResult;
use App\Models\VoterRegistration;

class DashboardController extends Controller
{
    public function index()
    {
        $elections = Election::with('electionType')->latest()->take(5)->get();
        $electionTypes = ElectionType::where('is_active', true)->get();
        $regions = Region::where('is_active', true)->get();
        
        // Statistiques générales
        $totalElections = Election::count();
        $activeElections = Election::where('status', 'active')->count();
        $completedElections = Election::where('status', 'completed')->count();
        
        // Statistiques des résultats (si des élections sont terminées)
        $totalVoters = VoterRegistration::sum('total_registered');
        $totalVoted = VoterRegistration::sum('total_voted');
        $participationRate = $totalVoters > 0 ? round(($totalVoted / $totalVoters) * 100, 2) : 0;

        // Statistiques supplémentaires pour le nouveau design
        $totalCandidates = \App\Models\Candidate::count();
        $totalVotingPlaces = \App\Models\VotingPlace::count();
        $totalResults = \App\Models\VotingResult::count();

        return view('dashboard', compact(
            'elections',
            'electionTypes', 
            'regions',
            'totalElections',
            'activeElections',
            'completedElections',
            'totalVoters',
            'totalVoted',
            'participationRate',
            'totalCandidates',
            'totalVotingPlaces',
            'totalResults'
        ));
    }
}
