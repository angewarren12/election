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
        // Redirection basée sur le rôle de l'utilisateur
        if (auth()->user()->isAdmin()) {
            return $this->adminDashboard();
        } else {
            return $this->userDashboard();
        }
    }

    /**
     * Dashboard pour les administrateurs
     */
    private function adminDashboard()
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

    /**
     * Dashboard pour les utilisateurs non-admin (superviseurs, agents)
     */
    private function userDashboard()
    {
        $user = auth()->user();
        
        // Récupérer les élections assignées à l'utilisateur
        $assignedElections = $user->assignedElections();
        
        // Récupérer les lieux de vote assignés
        $assignedVotingPlaces = $user->assignedVotingPlaces();
        
        // Récupérer les bureaux de vote assignés
        $assignedVotingOffices = $user->assignedVotingOffices();
        
        // Statistiques pour l'utilisateur
        $stats = [
            'total_assigned_elections' => $assignedElections->count(),
            'total_assigned_voting_places' => $assignedVotingPlaces->count(),
            'total_assigned_voting_offices' => $assignedVotingOffices->count(),
            'active_elections' => $assignedElections->where('status', 'active')->count(),
        ];

        return view('dashboard.user', compact(
            'assignedElections',
            'assignedVotingPlaces', 
            'assignedVotingOffices',
            'stats'
        ));
    }

    /**
     * Dashboard V2 - Version améliorée
     */
    public function dashboardV2()
    {
        // Redirection basée sur le rôle de l'utilisateur
        if (auth()->user()->isAdmin()) {
            return view('dashboard-v2');
        } else {
            return $this->userDashboardV2();
        }
    }

    /**
     * Dashboard V2 pour les utilisateurs non-admin
     */
    private function userDashboardV2()
    {
        $user = auth()->user();
        
        // Récupérer les élections assignées à l'utilisateur
        $assignedElections = $user->assignedElections();
        
        // Récupérer les lieux de vote assignés
        $assignedVotingPlaces = $user->assignedVotingPlaces();
        
        // Récupérer les bureaux de vote assignés
        $assignedVotingOffices = $user->assignedVotingOffices();
        
        // Déterminer le rôle principal de l'utilisateur
        $primaryRole = $user->getPrimaryRole();
        
        // Statistiques pour l'utilisateur
        $stats = [
            'total_assigned_elections' => $assignedElections->count(),
            'total_assigned_voting_places' => $assignedVotingPlaces->count(),
            'total_assigned_voting_offices' => $assignedVotingOffices->count(),
            'active_elections' => $assignedElections->where('status', 'active')->count(),
        ];

        // Rediriger vers le dashboard spécifique selon le rôle
        switch ($primaryRole) {
            case 'region_supervisor':
                return $this->regionSupervisorDashboard($user, $assignedElections, $stats);
                
            case 'department_supervisor':
                return $this->departmentSupervisorDashboard($user, $assignedElections, $stats);
                
            case 'commune_supervisor':
                return $this->communeSupervisorDashboard($user, $assignedElections, $assignedVotingPlaces, $stats);
                
            case 'voting_place_supervisor':
                return $this->votingPlaceSupervisorDashboard($user, $assignedElections, $assignedVotingPlaces, $stats);
                
            case 'voting_office_supervisor':
                return $this->votingOfficeSupervisorDashboard($user, $assignedElections, $assignedVotingOffices, $stats);
                
            case 'sous_prefecture_supervisor':
                return $this->sousPrefectureSupervisorDashboard($user, $assignedElections, $assignedVotingPlaces, $stats);
                
            default:
                // Dashboard générique pour les autres rôles
                $recentTasks = collect();
                return view('dashboard.user-v2', compact(
                    'assignedElections',
                    'assignedVotingPlaces', 
                    'assignedVotingOffices',
                    'stats',
                    'recentTasks'
                ));
        }
    }

    /**
     * Dashboard pour superviseur de région
     */
    private function regionSupervisorDashboard($user, $assignedElections, $stats)
    {
        // Récupérer les départements assignés
        $assignedDepartments = $user->getAllAssignedDepartments();
        
        // Recalculer les statistiques spécifiques à la région
        $totalVotingPlaces = 0;
        $totalVotingOffices = 0;
        $totalCommunes = 0;
        $totalSousPrefectures = 0;
        
        foreach ($assignedDepartments as $department) {
            // Compter les communes du département
            $communes = $department->communes()->with('votingPlaces.votingOffices')->get();
            $totalCommunes += $communes->count();
            
            // Compter les sous-préfectures du département
            $sousPrefectures = $department->sousPrefectures()->with('votingPlaces.votingOffices')->get();
            $totalSousPrefectures += $sousPrefectures->count();
            
            // Compter les lieux de vote des communes
            foreach ($communes as $commune) {
                $votingPlaces = $commune->votingPlaces()->with('votingOffices')->get();
                $totalVotingPlaces += $votingPlaces->count();
                
                // Compter les bureaux de vote de chaque lieu de vote
                foreach ($votingPlaces as $votingPlace) {
                    $totalVotingOffices += $votingPlace->votingOffices->count();
                }
            }
            
            // Compter les lieux de vote des sous-préfectures
            foreach ($sousPrefectures as $sousPrefecture) {
                $votingPlaces = $sousPrefecture->votingPlaces()->with('votingOffices')->get();
                $totalVotingPlaces += $votingPlaces->count();
                
                // Compter les bureaux de vote de chaque lieu de vote
                foreach ($votingPlaces as $votingPlace) {
                    $totalVotingOffices += $votingPlace->votingOffices->count();
                }
            }
        }
        
        // Mettre à jour les statistiques
        $stats['total_assigned_voting_places'] = $totalVotingPlaces;
        $stats['total_assigned_voting_offices'] = $totalVotingOffices;
        $stats['total_departments'] = $assignedDepartments->count();
        $stats['total_communes'] = $totalCommunes;
        $stats['total_sous_prefectures'] = $totalSousPrefectures;
        
        return view('dashboard.region-supervisor', compact(
            'assignedElections',
            'assignedDepartments',
            'stats'
        ));
    }

    /**
     * Dashboard pour superviseur de département
     */
    private function departmentSupervisorDashboard($user, $assignedElections, $stats)
    {
        // Récupérer les départements assignés
        $assignedDepartments = $user->getAllAssignedDepartments();
        
        // Recalculer les statistiques spécifiques au département
        $totalVotingPlaces = 0;
        $totalVotingOffices = 0;
        $totalCommunes = 0;
        $totalSousPrefectures = 0;
        
        foreach ($assignedDepartments as $department) {
            // Compter les communes du département
            $communes = $department->communes()->with('votingPlaces.votingOffices')->get();
            $totalCommunes += $communes->count();
            
            // Compter les sous-préfectures du département
            $sousPrefectures = $department->sousPrefectures()->with('votingPlaces.votingOffices')->get();
            $totalSousPrefectures += $sousPrefectures->count();
            
            // Compter les lieux de vote des communes
            foreach ($communes as $commune) {
                $votingPlaces = $commune->votingPlaces()->with('votingOffices')->get();
                $totalVotingPlaces += $votingPlaces->count();
                
                // Compter les bureaux de vote de chaque lieu de vote
                foreach ($votingPlaces as $votingPlace) {
                    $totalVotingOffices += $votingPlace->votingOffices->count();
                }
            }
            
            // Compter les lieux de vote des sous-préfectures
            foreach ($sousPrefectures as $sousPrefecture) {
                $votingPlaces = $sousPrefecture->votingPlaces()->with('votingOffices')->get();
                $totalVotingPlaces += $votingPlaces->count();
                
                // Compter les bureaux de vote de chaque lieu de vote
                foreach ($votingPlaces as $votingPlace) {
                    $totalVotingOffices += $votingPlace->votingOffices->count();
                }
            }
        }
        
        // Mettre à jour les statistiques
        $stats['total_assigned_voting_places'] = $totalVotingPlaces;
        $stats['total_assigned_voting_offices'] = $totalVotingOffices;
        $stats['total_communes'] = $totalCommunes;
        $stats['total_sous_prefectures'] = $totalSousPrefectures;
        
        return view('dashboard.department-supervisor', compact(
            'assignedElections',
            'assignedDepartments',
            'stats'
        ));
    }

    /**
     * Dashboard pour superviseur de commune
     */
    private function communeSupervisorDashboard($user, $assignedElections, $assignedVotingPlaces, $stats)
    {
        // Récupérer les communes assignées
        $assignedCommunes = $user->getAllAssignedCommunes();
        
        // Recalculer les statistiques spécifiques à la commune
        $totalVotingPlaces = 0;
        $totalVotingOffices = 0;
        
        foreach ($assignedCommunes as $commune) {
            // Charger les lieux de vote avec leurs bureaux
            $votingPlaces = $commune->votingPlaces()->with('votingOffices')->get();
            
            // Compter les lieux de vote de chaque commune
            $totalVotingPlaces += $votingPlaces->count();
            
            // Compter les bureaux de vote de chaque lieu de vote
            foreach ($votingPlaces as $votingPlace) {
                $totalVotingOffices += $votingPlace->votingOffices->count();
            }
        }
        
        // Mettre à jour les statistiques
        $stats['total_assigned_voting_places'] = $totalVotingPlaces;
        $stats['total_assigned_voting_offices'] = $totalVotingOffices;
        $stats['total_communes'] = $assignedCommunes->count();
        
        return view('dashboard.commune-supervisor', compact(
            'assignedElections',
            'assignedCommunes',
            'assignedVotingPlaces',
            'stats'
        ));
    }

    /**
     * Dashboard pour superviseur de lieu de vote
     */
    private function votingPlaceSupervisorDashboard($user, $assignedElections, $assignedVotingPlaces, $stats)
    {
        // Recalculer les statistiques spécifiques au lieu de vote
        $totalVotingOffices = 0;
        
        foreach ($assignedVotingPlaces as $votingPlace) {
            // Charger les bureaux de vote de chaque lieu de vote
            $votingOffices = $votingPlace->votingOffices()->get();
            $totalVotingOffices += $votingOffices->count();
        }
        
        // Mettre à jour les statistiques
        $stats['total_assigned_voting_offices'] = $totalVotingOffices;
        
        return view('dashboard.voting-place-supervisor', compact(
            'assignedElections',
            'assignedVotingPlaces',
            'stats'
        ));
    }

    /**
     * Dashboard pour superviseur de bureau de vote
     */
    private function votingOfficeSupervisorDashboard($user, $assignedElections, $assignedVotingOffices, $stats)
    {
        return view('dashboard.voting-office-supervisor', compact(
            'assignedElections',
            'assignedVotingOffices',
            'stats'
        ));
    }

    /**
     * Dashboard pour superviseur de sous-préfecture
     */
    private function sousPrefectureSupervisorDashboard($user, $assignedElections, $assignedVotingPlaces, $stats)
    {
        // Récupérer les sous-préfectures assignées
        $assignedSousPrefectures = $user->getAllAssignedSousPrefectures();
        
        // Recalculer les statistiques spécifiques aux sous-préfectures
        $totalVotingPlaces = 0;
        $totalVotingOffices = 0;
        
        foreach ($assignedSousPrefectures as $sousPrefecture) {
            // Charger les lieux de vote avec leurs bureaux
            $votingPlaces = $sousPrefecture->votingPlaces()->with('votingOffices')->get();
            
            // Compter les lieux de vote de chaque sous-préfecture
            $totalVotingPlaces += $votingPlaces->count();
            
            // Compter les bureaux de vote de chaque lieu de vote
            foreach ($votingPlaces as $votingPlace) {
                $totalVotingOffices += $votingPlace->votingOffices->count();
            }
        }
        
        // Mettre à jour les statistiques
        $stats['total_assigned_voting_places'] = $totalVotingPlaces;
        $stats['total_assigned_voting_offices'] = $totalVotingOffices;
        $stats['total_sous_prefectures'] = $assignedSousPrefectures->count();
        
        return view('dashboard.sous-prefecture-supervisor', compact(
            'assignedElections',
            'assignedSousPrefectures',
            'assignedVotingPlaces',
            'stats'
        ));
    }
}