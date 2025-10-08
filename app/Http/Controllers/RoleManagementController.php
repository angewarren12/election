<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use App\Models\Election;
use App\Models\Region;
use App\Models\Department;
use App\Models\Commune;
use App\Models\SousPrefecture;
use App\Models\VotingPlace;
use App\Models\VotingOffice;
use App\Models\UserRole;
use App\Models\UserGeographicAssignment;
use Illuminate\Support\Facades\DB;

class RoleManagementController extends Controller
{
    /**
     * Afficher la liste des utilisateurs avec leurs rôles
     */
    public function index()
    {
        $users = User::with([
            'userRoles.role', 
            'userRoles.election',
            'geographicAssignments.election', 
            'geographicAssignments.role'
        ])
            ->where('is_active', true)
            ->paginate(20);

        $roles = Role::active()->get();
        $elections = Election::orderBy('created_at', 'desc')->get();

        return view('admin.role-management', compact('users', 'roles', 'elections'));
    }

    /**
     * Afficher le formulaire d'assignation de rôle
     */
    public function create()
    {
        $users = User::where('is_active', true)->get();
        $roles = Role::active()->get();
        $elections = Election::orderBy('created_at', 'desc')->get();
        $regions = Region::where('is_active', true)->get();
        $departments = Department::where('is_active', true)->get();
        $communes = Commune::where('is_active', true)->get();
        $sousPrefectures = SousPrefecture::where('is_active', true)->get();

        return view('admin.assign-role', compact(
            'users', 'roles', 'elections', 'regions', 
            'departments', 'communes', 'sousPrefectures'
        ));
    }

    /**
     * Assigner un rôle à un utilisateur
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'role_id' => 'required|exists:roles,id',
            'election_id' => 'required|exists:elections,id',
            'geographic_type' => 'required|in:region,department,commune,sous_prefecture,voting_place,voting_office',
            'geographic_id' => 'required|integer'
        ]);

        DB::beginTransaction();

        try {
            // Créer l'assignation de rôle
            $userRole = UserRole::create([
                'user_id' => $request->user_id,
                'role_id' => $request->role_id,
                'election_id' => $request->election_id,
                'assigned_by' => auth()->id(),
                'is_active' => true
            ]);

            // Créer l'assignation géographique
            $geographicData = [
                'user_id' => $request->user_id,
                'election_id' => $request->election_id,
                'role_id' => $request->role_id,
                'assigned_by' => auth()->id(),
                'is_active' => true
            ];

            // Ajouter l'ID géographique selon le type
            switch ($request->geographic_type) {
                case 'region':
                    $geographicData['region_id'] = $request->geographic_id;
                    break;
                case 'department':
                    $geographicData['department_id'] = $request->geographic_id;
                    break;
                case 'commune':
                    $geographicData['commune_id'] = $request->geographic_id;
                    break;
                case 'sous_prefecture':
                    $geographicData['sous_prefecture_id'] = $request->geographic_id;
                    break;
                case 'voting_place':
                    $geographicData['voting_place_id'] = $request->geographic_id;
                    break;
                case 'voting_office':
                    $geographicData['voting_office_id'] = $request->geographic_id;
                    break;
            }

            UserGeographicAssignment::create($geographicData);

            DB::commit();

            return redirect()->route('admin.role-management')
                ->with('success', 'Rôle assigné avec succès.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'assignation du rôle: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Désactiver un rôle d'utilisateur
     */
    public function deactivate(Request $request, $id)
    {
        $userRole = UserRole::findOrFail($id);
        
        $userRole->update(['is_active' => false]);
        
        // Désactiver aussi les assignations géographiques associées
        UserGeographicAssignment::where('user_id', $userRole->user_id)
            ->where('election_id', $userRole->election_id)
            ->where('role_id', $userRole->role_id)
            ->update(['is_active' => false]);

        return redirect()->back()
            ->with('success', 'Rôle désactivé avec succès.');
    }

    /**
     * Activer un rôle d'utilisateur
     */
    public function activate(Request $request, $id)
    {
        $userRole = UserRole::findOrFail($id);
        
        $userRole->update(['is_active' => true]);
        
        // Activer aussi les assignations géographiques associées
        UserGeographicAssignment::where('user_id', $userRole->user_id)
            ->where('election_id', $userRole->election_id)
            ->where('role_id', $userRole->role_id)
            ->update(['is_active' => true]);

        return redirect()->back()
            ->with('success', 'Rôle activé avec succès.');
    }

    /**
     * API pour récupérer les entités géographiques selon le type
     */
    public function getGeographicEntities(Request $request)
    {
        $type = $request->get('type');
        $electionId = $request->get('election_id');

        switch ($type) {
            case 'region':
                return response()->json(Region::where('is_active', true)->get());
                
            case 'department':
                return response()->json(Department::where('is_active', true)->get());
                
            case 'commune':
                return response()->json(Commune::where('is_active', true)->get());
                
            case 'sous_prefecture':
                return response()->json(SousPrefecture::where('is_active', true)->get());
                
            case 'voting_place':
                $places = VotingPlace::where('election_id', $electionId)
                    ->with(['commune.department.region'])
                    ->get();
                return response()->json($places);
                
            case 'voting_office':
                $offices = VotingOffice::whereHas('votingPlace', function($query) use ($electionId) {
                    $query->where('election_id', $electionId);
                })->with(['votingPlace.commune.department.region'])->get();
                return response()->json($offices);
                
            default:
                return response()->json([]);
        }
    }

    /**
     * Afficher les détails d'un utilisateur avec ses assignations
     */
    public function show($id)
    {
        $user = User::with([
            'roles',
            'geographicAssignments.election',
            'geographicAssignments.role',
            'geographicAssignments.region',
            'geographicAssignments.department',
            'geographicAssignments.commune',
            'geographicAssignments.sousPrefecture',
            'geographicAssignments.votingPlace',
            'geographicAssignments.votingOffice'
        ])->findOrFail($id);

        return view('admin.user-details', compact('user'));
    }
}
