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
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserManagementController extends Controller
{
    /**
     * Afficher la liste des utilisateurs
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

        // Passer les données pour les dropdowns
        $elections = Election::orderBy('created_at', 'desc')->get();
        $roles = Role::active()->get();

        return view('admin.users.index', compact('users', 'elections', 'roles'));
    }

    /**
     * Afficher le formulaire de création d'utilisateur
     */
    public function create()
    {
        $roles = Role::active()->get();
        $elections = Election::orderBy('created_at', 'desc')->get();
        $regions = Region::where('is_active', true)->get();
        $departments = Department::where('is_active', true)->get();
        $communes = Commune::where('is_active', true)->get();
        $sousPrefectures = SousPrefecture::where('is_active', true)->get();

        return view('admin.users.create', compact(
            'roles', 'elections', 'regions', 
            'departments', 'communes', 'sousPrefectures'
        ));
    }

    /**
     * Créer un nouvel utilisateur avec ses rôles
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Password::defaults()],
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'roles' => 'required|array|min:1',
            'roles.*.role_id' => 'required|exists:roles,id',
            'roles.*.election_id' => 'required|exists:elections,id',
            'roles.*.geographic_type' => 'required|in:region,department,commune,sous_prefecture,voting_place,voting_office',
            'roles.*.geographic_id' => 'required|integer'
        ]);

        DB::beginTransaction();

        try {
            // Créer l'utilisateur
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'phone' => $request->phone,
                'address' => $request->address,
                'is_active' => true,
            ]);

            // Assigner les rôles
            foreach ($request->roles as $roleData) {
                // Créer l'assignation de rôle
                $userRole = UserRole::create([
                    'user_id' => $user->id,
                    'role_id' => $roleData['role_id'],
                    'election_id' => $roleData['election_id'],
                    'assigned_by' => auth()->id(),
                    'is_active' => true
                ]);

                // Créer l'assignation géographique
                $geographicData = [
                    'user_id' => $user->id,
                    'election_id' => $roleData['election_id'],
                    'role_id' => $roleData['role_id'],
                    'assigned_by' => auth()->id(),
                    'is_active' => true
                ];

                // Ajouter l'ID géographique selon le type
                switch ($roleData['geographic_type']) {
                    case 'region':
                        $geographicData['region_id'] = $roleData['geographic_id'];
                        break;
                    case 'department':
                        $geographicData['department_id'] = $roleData['geographic_id'];
                        break;
                    case 'commune':
                        $geographicData['commune_id'] = $roleData['geographic_id'];
                        break;
                    case 'sous_prefecture':
                        $geographicData['sous_prefecture_id'] = $roleData['geographic_id'];
                        break;
                    case 'voting_place':
                        $geographicData['voting_place_id'] = $roleData['geographic_id'];
                        break;
                    case 'voting_office':
                        $geographicData['voting_office_id'] = $roleData['geographic_id'];
                        break;
                }

                UserGeographicAssignment::create($geographicData);
            }

            DB::commit();

            // Retourner JSON pour les requêtes AJAX
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Utilisateur créé avec succès avec ses rôles assignés.',
                    'user' => $user
                ]);
            }

            return redirect()->route('admin.users.index')
                ->with('success', 'Utilisateur créé avec succès avec ses rôles assignés.');

        } catch (\Exception $e) {
            DB::rollback();
            
            // Retourner JSON pour les requêtes AJAX
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur lors de la création de l\'utilisateur: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()
                ->with('error', 'Erreur lors de la création de l\'utilisateur: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Afficher les détails d'un utilisateur
     */
    public function show(User $user)
    {
        $user->load([
            'userRoles.role',
            'userRoles.election',
            'geographicAssignments.role',
            'geographicAssignments.election',
            'geographicAssignments.region',
            'geographicAssignments.department',
            'geographicAssignments.commune',
            'geographicAssignments.sousPrefecture',
            'geographicAssignments.votingPlace',
            'geographicAssignments.votingOffice.votingPlace' // Charger le lieu de vote via le bureau de vote
        ]);

        // Si c'est une requête AJAX, retourner JSON
        if (request()->ajax()) {
            return response()->json($user);
        }

        return view('admin.users.show', compact('user'));
    }

    /**
     * Afficher le formulaire d'édition d'un utilisateur
     */
    public function edit(User $user)
    {
        $user->load([
            'userRoles.role',
            'userRoles.election',
            'geographicAssignments'
        ]);

        $roles = Role::active()->get();
        $elections = Election::orderBy('created_at', 'desc')->get();
        $regions = Region::where('is_active', true)->get();
        $departments = Department::where('is_active', true)->get();
        $communes = Commune::where('is_active', true)->get();
        $sousPrefectures = SousPrefecture::where('is_active', true)->get();

        return view('admin.users.edit', compact(
            'user', 'roles', 'elections', 'regions', 
            'departments', 'communes', 'sousPrefectures'
        ));
    }

    /**
     * Mettre à jour un utilisateur
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|confirmed|min:8',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'is_active' => 'boolean',
            'roles' => 'required|array|min:1',
            'roles.*.election_id' => 'required|exists:elections,id',
            'roles.*.role_id' => 'required|exists:roles,id',
            'roles.*.geographic_type' => 'required|string',
            'roles.*.geographic_id' => 'required|integer'
        ]);

        DB::beginTransaction();
        
        try {
            // Mettre à jour les données de base de l'utilisateur
            $userData = [
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address,
                'is_active' => $request->has('is_active'),
            ];

            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }

            $user->update($userData);

            // Supprimer les anciens rôles et assignations
            $user->userRoles()->delete();
            $user->geographicAssignments()->delete();

            // Ajouter les nouveaux rôles et assignations
            foreach ($request->roles as $roleData) {
                // Créer le rôle utilisateur
                $userRole = $user->userRoles()->create([
                    'role_id' => $roleData['role_id'],
                    'election_id' => $roleData['election_id'],
                    'is_active' => true,
                    'assigned_by' => auth()->id(),
                    'assigned_at' => now()
                ]);

                // Créer l'assignation géographique
                $geoData = [
                    'election_id' => $roleData['election_id'],
                    'is_active' => true,
                    'assigned_by' => auth()->id(),
                    'assigned_at' => now()
                ];

                // Ajouter l'ID géographique selon le type
                switch ($roleData['geographic_type']) {
                    case 'region':
                        $geoData['region_id'] = $roleData['geographic_id'];
                        break;
                    case 'department':
                        $geoData['department_id'] = $roleData['geographic_id'];
                        break;
                    case 'commune':
                        $geoData['commune_id'] = $roleData['geographic_id'];
                        break;
                    case 'voting_place':
                        $geoData['voting_place_id'] = $roleData['geographic_id'];
                        break;
                    case 'voting_office':
                        $geoData['voting_office_id'] = $roleData['geographic_id'];
                        break;
                }

                $user->geographicAssignments()->create($geoData);
            }

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Utilisateur mis à jour avec succès avec ses rôles assignés.',
                    'user' => $user
                ]);
            }

            return redirect()->route('admin.users.index')
                ->with('success', 'Utilisateur mis à jour avec succès avec ses rôles assignés.');

        } catch (\Exception $e) {
            DB::rollback();
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur lors de la mise à jour: ' . $e->getMessage()
                ], 500);
            }

            return back()->withErrors(['error' => 'Erreur lors de la mise à jour: ' . $e->getMessage()]);
        }
    }

    /**
     * Supprimer un utilisateur (soft delete)
     */
    public function destroy(User $user)
    {
        $user->update(['is_active' => false]);
        
        return redirect()->route('admin.users.index')
            ->with('success', 'Utilisateur désactivé avec succès.');
    }


    /**
     * Récupérer les rôles disponibles pour une élection
     */
    public function getElectionRoles(Election $election)
    {
        $roles = Role::active()->get();
        return response()->json($roles);
    }

    /**
     * Récupérer les types géographiques disponibles selon le rôle
     */
    public function getGeographicTypes(Election $election, $role)
    {
        $types = [];
        
        switch ($role) {
            case 'region_supervisor':
                $types = ['region'];
                break;
            case 'department_supervisor':
                $types = ['department'];
                break;
            case 'commune_supervisor':
                $types = ['commune'];
                break;
            case 'sous_prefecture_supervisor':
                $types = ['sous_prefecture'];
                break;
            case 'voting_place_supervisor':
                $types = ['voting_place'];
                break;
            case 'voting_office_supervisor':
                $types = ['voting_office'];
                break;
            default:
                $types = ['region', 'department', 'commune', 'sous_prefecture', 'voting_place', 'voting_office'];
        }

        return response()->json($types);
    }

    /**
     * Récupérer les entités géographiques selon le type et l'élection
     */
    public function getGeographicEntities(Election $election, $type)
    {
        switch ($type) {
            case 'region':
                // Récupérer les régions qui ont des lieux de vote pour cette élection
                $regions = Region::whereHas('departments.communes.votingPlaces', function($query) use ($election) {
                    $query->where('election_id', $election->id);
                })->where('is_active', true)->get();
                return response()->json($regions);

            case 'department':
                // Récupérer les départements qui ont des lieux de vote pour cette élection
                $departments = Department::whereHas('communes.votingPlaces', function($query) use ($election) {
                    $query->where('election_id', $election->id);
                })->where('is_active', true)->get();
                return response()->json($departments);

            case 'commune':
                // Récupérer les communes qui ont des lieux de vote pour cette élection
                $communes = Commune::whereHas('votingPlaces', function($query) use ($election) {
                    $query->where('election_id', $election->id);
                })->where('is_active', true)->get();
                return response()->json($communes);

            case 'sous_prefecture':
                // Récupérer les sous-préfectures qui ont des lieux de vote pour cette élection
                $sousPrefectures = SousPrefecture::whereHas('communes.votingPlaces', function($query) use ($election) {
                    $query->where('election_id', $election->id);
                })->where('is_active', true)->get();
                return response()->json($sousPrefectures);

            case 'voting_place':
                // Récupérer les lieux de vote pour cette élection
                $votingPlaces = VotingPlace::where('election_id', $election->id)
                    ->with(['commune.department.region'])
                    ->get();
                return response()->json($votingPlaces);

            case 'voting_office':
                // Récupérer les bureaux de vote pour cette élection
                $votingOffices = VotingOffice::whereHas('votingPlace', function($query) use ($election) {
                    $query->where('election_id', $election->id);
                })->with(['votingPlace.commune.department.region'])->get();
                return response()->json($votingOffices);

            default:
                return response()->json([]);
        }
    }

    /**
     * Récupérer les entités géographiques enfants selon le parent
     */
    public function getChildGeographicEntities(Election $election, $type, $parentId)
    {
        switch ($type) {
            case 'department':
                // Récupérer les départements d'une région
                $departments = Department::where('region_id', $parentId)
                    ->whereHas('communes.votingPlaces', function($query) use ($election) {
                        $query->where('election_id', $election->id);
                    })
                    ->where('is_active', true)->get();
                return response()->json($departments);

            case 'commune':
                // Récupérer les communes d'un département
                $communes = Commune::where('department_id', $parentId)
                    ->whereHas('votingPlaces', function($query) use ($election) {
                        $query->where('election_id', $election->id);
                    })
                    ->where('is_active', true)->get();
                return response()->json($communes);

            case 'sous_prefecture':
                // Récupérer les sous-préfectures d'une commune
                $sousPrefectures = SousPrefecture::where('commune_id', $parentId)
                    ->whereHas('communes.votingPlaces', function($query) use ($election) {
                        $query->where('election_id', $election->id);
                    })
                    ->where('is_active', true)->get();
                return response()->json($sousPrefectures);

            case 'voting_place':
                // Récupérer les lieux de vote d'une commune
                $votingPlaces = VotingPlace::where('election_id', $election->id)
                    ->where('commune_id', $parentId)
                    ->with(['commune.department.region'])
                    ->get();
                return response()->json($votingPlaces);

            case 'voting_office':
                // Récupérer les bureaux de vote d'un lieu de vote
                $votingOffices = VotingOffice::whereHas('votingPlace', function($query) use ($election, $parentId) {
                    $query->where('election_id', $election->id)
                          ->where('id', $parentId);
                })->with(['votingPlace.commune.department.region'])->get();
                return response()->json($votingOffices);

            default:
                return response()->json([]);
        }
    }

    /**
     * API simple pour récupérer les élections pour les dropdowns
     */
    public function getElectionsForDropdown()
    {
        try {
            $elections = Election::select('id', 'name as title')
                ->orderBy('created_at', 'desc')
                ->get();
            
            return response()->json([
                'success' => true,
                'data' => $elections
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du chargement des élections',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * API simple pour récupérer les rôles pour les dropdowns
     */
    public function getRolesForDropdown()
    {
        try {
            $roles = Role::select('id', 'name', 'display_name')
                ->where('is_active', true)
                ->get();
            
            return response()->json([
                'success' => true,
                'data' => $roles
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du chargement des rôles',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
