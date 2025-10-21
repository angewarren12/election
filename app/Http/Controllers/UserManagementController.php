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
use App\Models\UserGeographicAssignment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{
    /**
     * Afficher la liste des utilisateurs
     */
    public function index()
    {
        $users = User::with([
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
        \Log::info('=== DÉBUT CRÉATION UTILISATEUR ===');
        \Log::info('Données reçues:', $request->all());
        
        // Validation de base
        try {
            $request->validate([
                'full_name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'phone' => 'nullable|string|max:20',
                'password' => 'required|string|min:6',
                'election_id' => 'required|exists:elections,id',
            ]);
            \Log::info('✅ Validation de base réussie');
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('❌ Erreur validation de base:', $e->errors());
            return back()->withErrors($e->errors())->withInput();
        }

        // Validation dynamique selon le rôle
        $roleId = $request->input('role_id');
        \Log::info('🎭 Rôle ID:', ['role_id' => $roleId]);
        
        $role = Role::find($roleId);
        
        if (!$role) {
            \Log::error('❌ Rôle non trouvé:', ['role_id' => $roleId]);
            return back()->withErrors(['error' => 'Rôle invalide'])->withInput();
        }
        
        \Log::info('✅ Rôle trouvé:', ['role_name' => $role->name, 'role_display' => $role->display_name]);

        // Règles de validation selon le rôle
        $geographicRules = $this->getGeographicValidationRules($role->name);
        \Log::info('🗺️ Règles de validation géographique:', $geographicRules);
        
        try {
            $request->validate($geographicRules);
            \Log::info('✅ Validation géographique réussie');
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('❌ Erreur validation géographique:', $e->errors());
            return back()->withErrors($e->errors())->withInput();
        }

        DB::beginTransaction();

        try {
            // Créer l'utilisateur
            \Log::info('👤 Création de l\'utilisateur...');
            $userData = [
                'name' => $request->full_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => Hash::make($request->password),
                'is_active' => true,
            ];
            \Log::info('📝 Données utilisateur:', $userData);
            
            $user = User::create($userData);
            \Log::info('✅ Utilisateur créé:', ['user_id' => $user->id, 'email' => $user->email]);

            // Créer l'assignation géographique
            \Log::info('🗺️ Création de l\'assignation géographique...');
            $geographicData = [
                'user_id' => $user->id,
                'role_id' => $roleId,
                'election_id' => $request->election_id,
                'is_active' => true,
            ];
            \Log::info('📝 Données assignation de base:', $geographicData);

            // Ajouter les données géographiques selon le rôle
            $this->addGeographicData($geographicData, $request, $role->name);
            \Log::info('📝 Données assignation finales:', $geographicData);

            $assignment = UserGeographicAssignment::create($geographicData);
            \Log::info('✅ Assignation créée:', ['assignment_id' => $assignment->id]);

            DB::commit();
            \Log::info('✅ Transaction commitée avec succès');

            return redirect()->route('admin.users.index')
                ->with('success', 'Utilisateur créé avec succès avec son rôle assigné.');

        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('❌ Erreur lors de la création:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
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
            'geographicAssignments.role',
            'geographicAssignments.election'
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

            // Supprimer les anciennes assignations
            $user->geographicAssignments()->delete();

            // Ajouter les nouvelles assignations
            foreach ($request->roles as $roleData) {
                // Créer l'assignation géographique (qui contient aussi le rôle)
                $geoData = [
                    'user_id' => $user->id,
                    'election_id' => $roleData['election_id'],
                    'role_id' => $roleData['role_id'],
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
                    case 'sous_prefecture':
                        $geoData['sous_prefecture_id'] = $roleData['geographic_id'];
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
                })->orWhereHas('departments.sousPrefectures.votingPlaces', function($query) use ($election) {
                    $query->where('election_id', $election->id);
                })->where('is_active', true)->get();
                return response()->json($regions);

            case 'department':
                // Récupérer les départements qui ont des lieux de vote pour cette élection
                $departments = Department::whereHas('communes.votingPlaces', function($query) use ($election) {
                    $query->where('election_id', $election->id);
                })->orWhereHas('sousPrefectures.votingPlaces', function($query) use ($election) {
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
                $sousPrefectures = SousPrefecture::whereHas('votingPlaces', function($query) use ($election) {
                    $query->where('election_id', $election->id);
                })->where('is_active', true)->get();
                return response()->json($sousPrefectures);

            case 'voting_place':
                // Récupérer les lieux de vote pour cette élection
                $votingPlaces = VotingPlace::where('election_id', $election->id)
                    ->with(['commune.department.region', 'sousPrefecture.department.region'])
                    ->get();
                return response()->json($votingPlaces);

            case 'voting_office':
                // Récupérer les bureaux de vote pour cette élection
                $votingOffices = VotingOffice::whereHas('votingPlace', function($query) use ($election) {
                    $query->where('election_id', $election->id);
                })->with(['votingPlace.commune.department.region', 'votingPlace.sousPrefecture.department.region'])->get();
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
                    ->where(function($query) use ($election) {
                        $query->whereHas('communes.votingPlaces', function($q) use ($election) {
                            $q->where('election_id', $election->id);
                        })->orWhereHas('sousPrefectures.votingPlaces', function($q) use ($election) {
                            $q->where('election_id', $election->id);
                        });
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
                // Récupérer les sous-préfectures d'un département
                $sousPrefectures = SousPrefecture::where('department_id', $parentId)
                    ->whereHas('votingPlaces', function($query) use ($election) {
                        $query->where('election_id', $election->id);
                    })
                    ->where('is_active', true)->get();
                return response()->json($sousPrefectures);

            case 'voting_place':
                // Récupérer les lieux de vote d'une commune ou sous-préfecture
                $votingPlaces = VotingPlace::where('election_id', $election->id)
                    ->where(function($query) use ($parentId) {
                        $query->where('commune_id', $parentId)
                              ->orWhere('sous_prefecture_id', $parentId);
                    })
                    ->with(['commune.department.region', 'sousPrefecture.department.region'])
                    ->get();
                return response()->json($votingPlaces);

            case 'voting_office':
                // Récupérer les bureaux de vote d'un lieu de vote
                $votingOffices = VotingOffice::whereHas('votingPlace', function($query) use ($election, $parentId) {
                    $query->where('election_id', $election->id)
                          ->where('id', $parentId);
                })->with(['votingPlace.commune.department.region', 'votingPlace.sousPrefecture.department.region'])->get();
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

    /**
     * API pour récupérer les entités géographiques avec paramètres GET
     */
    public function getGeographicEntitiesWithParams(Request $request)
    {
        $type = $request->get('type');
        $electionId = $request->get('election_id');
        
        if (!$type || !$electionId) {
            return response()->json(['error' => 'Type et election_id requis'], 400);
        }
        
        $election = Election::find($electionId);
        if (!$election) {
            return response()->json(['error' => 'Élection non trouvée'], 404);
        }
        
        try {
            // Utiliser la logique de getGeographicEntities mais retourner directement les données
            switch ($type) {
                case 'region':
                    $regions = Region::whereHas('departments.communes.votingPlaces', function($query) use ($election) {
                        $query->where('election_id', $election->id);
                    })->orWhereHas('departments.sousPrefectures.votingPlaces', function($query) use ($election) {
                        $query->where('election_id', $election->id);
                    })->where('is_active', true)->get();
                    return response()->json($regions);

                case 'department':
                    $departments = Department::whereHas('communes.votingPlaces', function($query) use ($election) {
                        $query->where('election_id', $election->id);
                    })->orWhereHas('sousPrefectures.votingPlaces', function($query) use ($election) {
                        $query->where('election_id', $election->id);
                    })->where('is_active', true)->get();
                    return response()->json($departments);

                case 'commune':
                    $communes = Commune::whereHas('votingPlaces', function($query) use ($election) {
                        $query->where('election_id', $election->id);
                    })->where('is_active', true)->get();
                    return response()->json($communes);

                case 'sous_prefecture':
                    $sousPrefectures = SousPrefecture::whereHas('votingPlaces', function($query) use ($election) {
                        $query->where('election_id', $election->id);
                    })->where('is_active', true)->get();
                    return response()->json($sousPrefectures);

                case 'voting_place':
                    $votingPlaces = VotingPlace::where('election_id', $election->id)
                        ->with(['commune.department.region', 'sousPrefecture.department.region'])
                        ->get();
                    return response()->json($votingPlaces);

                case 'voting_office':
                    $votingOffices = VotingOffice::whereHas('votingPlace', function($query) use ($election) {
                        $query->where('election_id', $election->id);
                    })->with(['votingPlace.commune.department.region', 'votingPlace.sousPrefecture.department.region'])->get();
                    return response()->json($votingOffices);

                default:
                    return response()->json([]);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erreur lors du chargement: ' . $e->getMessage()], 500);
        }
    }

    /**
     * API: Get all regions
     */
    public function getRegions()
    {
        $regions = Region::select('id', 'name')->orderBy('name')->get();
        return response()->json($regions);
    }

    /**
     * API: Get departments by region
     */
    public function getDepartmentsByRegion($regionId)
    {
        $departments = Department::where('region_id', $regionId)
            ->select('id', 'name')
            ->orderBy('name')
            ->get();
        return response()->json($departments);
    }

    /**
     * API: Get communes by department
     */
    public function getCommunesByDepartment($departmentId)
    {
        $communes = Commune::where('department_id', $departmentId)
            ->select('id', 'name')
            ->orderBy('name')
            ->get();
        return response()->json($communes);
    }

    /**
     * API: Get sous-prefectures by department
     */
    public function getSousPrefecturesByDepartment($departmentId)
    {
        $sousPrefectures = SousPrefecture::where('department_id', $departmentId)
            ->select('id', 'name')
            ->orderBy('name')
            ->get();
        return response()->json($sousPrefectures);
    }

    /**
     * API: Get voting places by parent (commune or sous-prefecture)
     */
    public function getVotingPlacesByParent($parentId, $parentType)
    {
        $query = VotingPlace::query();
        
        if ($parentType === 'commune') {
            $query->where('commune_id', $parentId);
        } elseif ($parentType === 'sous_prefecture') {
            $query->where('sous_prefecture_id', $parentId);
        }
        
        $votingPlaces = $query->select('id', 'name')
            ->orderBy('name')
            ->get();
            
        return response()->json($votingPlaces);
    }

    /**
     * API: Get voting places by department and type
     */
    public function getVotingPlacesByDepartment($departmentId, $parentType)
    {
        $query = VotingPlace::query();
        
        if ($parentType === 'commune') {
            $query->whereHas('commune', function($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            });
        } elseif ($parentType === 'sous_prefecture') {
            $query->whereHas('sousPrefecture', function($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            });
        }
        
        $votingPlaces = $query->select('id', 'name')
            ->orderBy('name')
            ->get();
            
        return response()->json($votingPlaces);
    }

    /**
     * API: Get voting offices by voting place
     */
    public function getVotingOfficesByVotingPlace(Request $request, $votingPlaceId)
    {
        \Log::info('=== DÉBUT getVotingOfficesByVotingPlace ===');
        \Log::info('votingPlaceId:', ['id' => $votingPlaceId]);
        
        $electionId = $request->get('election_id');
        \Log::info('electionId:', ['id' => $electionId]);
        
        $votingOffices = VotingOffice::where('voting_place_id', $votingPlaceId)
            ->when($electionId, function($query, $electionId) {
                return $query->whereHas('votingPlace', function($q) use ($electionId) {
                    $q->where('election_id', $electionId);
                });
            })
            ->select('id', 'name')
            ->orderBy('name')
            ->get();
            
        \Log::info('votingOffices trouvés:', ['count' => $votingOffices->count(), 'data' => $votingOffices->toArray()]);
        
        \Log::info('=== FIN getVotingOfficesByVotingPlace ===');
        return response()->json($votingOffices);
    }

    /**
     * Get validation rules for geographic data based on role
     */
    private function getGeographicValidationRules($roleName)
    {
        $rules = [];
        
        switch ($roleName) {
            case 'admin':
                // Pas de zone géographique pour admin
                break;
                
            case 'region_supervisor':
                $rules['region_id'] = 'required|exists:regions,id';
                break;
                
            case 'department_supervisor':
                $rules['region_id'] = 'required|exists:regions,id';
                $rules['department_id'] = 'required|exists:departments,id';
                break;
                
            case 'commune_supervisor':
                $rules['region_id'] = 'required|exists:regions,id';
                $rules['department_id'] = 'required|exists:departments,id';
                $rules['commune_id'] = 'required|exists:communes,id';
                break;
                
            case 'sous_prefecture_supervisor':
                $rules['region_id'] = 'required|exists:regions,id';
                $rules['department_id'] = 'required|exists:departments,id';
                $rules['sous_prefecture_id'] = 'required|exists:sous_prefectures,id';
                break;
                
            case 'voting_place_supervisor':
                $rules['region_id'] = 'required|exists:regions,id';
                $rules['department_id'] = 'required|exists:departments,id';
                $rules['parent_type'] = 'required|in:commune,sous_prefecture';
                $rules['voting_place_id'] = 'required|exists:voting_places,id';
                break;
                
            case 'voting_office_supervisor':
                $rules['region_id'] = 'required|exists:regions,id';
                $rules['department_id'] = 'required|exists:departments,id';
                $rules['parent_type'] = 'required|in:commune,sous_prefecture';
                $rules['voting_place_id'] = 'required|exists:voting_places,id';
                $rules['voting_office_id'] = 'required|exists:voting_offices,id';
                break;
        }
        
        return $rules;
    }

    /**
     * Add geographic data to assignment based on role
     */
    private function addGeographicData(&$geographicData, $request, $roleName)
    {
        switch ($roleName) {
            case 'admin':
                // Pas de données géographiques
                break;
                
            case 'region_supervisor':
                $geographicData['region_id'] = $request->region_id;
                break;
                
            case 'department_supervisor':
                $geographicData['region_id'] = $request->region_id;
                $geographicData['department_id'] = $request->department_id;
                break;
                
            case 'commune_supervisor':
                // Récupérer la commune pour obtenir automatiquement department_id et region_id
                $commune = Commune::with('department.region')->find($request->commune_id);
                if ($commune) {
                    $geographicData['commune_id'] = $request->commune_id;
                    $geographicData['department_id'] = $commune->department_id;
                    if ($commune->department && $commune->department->region_id) {
                        $geographicData['region_id'] = $commune->department->region_id;
                    }
                } else {
                    // Fallback si pas de commune trouvée
                    $geographicData['region_id'] = $request->region_id;
                    $geographicData['department_id'] = $request->department_id;
                    $geographicData['commune_id'] = $request->commune_id;
                }
                break;
                
            case 'sous_prefecture_supervisor':
                // Récupérer la sous-préfecture pour obtenir automatiquement department_id et region_id
                $sousPrefecture = SousPrefecture::with('department.region')->find($request->sous_prefecture_id);
                if ($sousPrefecture) {
                    $geographicData['sous_prefecture_id'] = $request->sous_prefecture_id;
                    $geographicData['department_id'] = $sousPrefecture->department_id;
                    if ($sousPrefecture->department && $sousPrefecture->department->region_id) {
                        $geographicData['region_id'] = $sousPrefecture->department->region_id;
                    }
                } else {
                    // Fallback si pas de sous-préfecture trouvée
                    $geographicData['region_id'] = $request->region_id;
                    $geographicData['department_id'] = $request->department_id;
                    $geographicData['sous_prefecture_id'] = $request->sous_prefecture_id;
                }
                break;
                
            case 'voting_place_supervisor':
                $geographicData['region_id'] = $request->region_id;
                $geographicData['department_id'] = $request->department_id;
                
                // Déterminer la commune ou sous-préfecture selon le type et le lieu de vote
                $votingPlace = VotingPlace::find($request->voting_place_id);
                if ($votingPlace) {
                    if ($request->parent_type === 'commune' && $votingPlace->commune_id) {
                        $geographicData['commune_id'] = $votingPlace->commune_id;
                    } elseif ($request->parent_type === 'sous_prefecture' && $votingPlace->sous_prefecture_id) {
                        $geographicData['sous_prefecture_id'] = $votingPlace->sous_prefecture_id;
                    }
                }
                
                $geographicData['voting_place_id'] = $request->voting_place_id;
                break;
                
            case 'voting_office_supervisor':
                $geographicData['region_id'] = $request->region_id;
                $geographicData['department_id'] = $request->department_id;
                
                // Déterminer la commune ou sous-préfecture selon le type et le lieu de vote
                $votingPlace = VotingPlace::find($request->voting_place_id);
                if ($votingPlace) {
                    if ($request->parent_type === 'commune' && $votingPlace->commune_id) {
                        $geographicData['commune_id'] = $votingPlace->commune_id;
                    } elseif ($request->parent_type === 'sous_prefecture' && $votingPlace->sous_prefecture_id) {
                        $geographicData['sous_prefecture_id'] = $votingPlace->sous_prefecture_id;
                    }
                }
                
                $geographicData['voting_place_id'] = $request->voting_place_id;
                $geographicData['voting_office_id'] = $request->voting_office_id;
                break;
        }
    }
}
