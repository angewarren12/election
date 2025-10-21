<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Election;
use App\Models\ElectionType;
use App\Models\Candidate;
use App\Models\VotingPlace;
use App\Models\VotingOffice;
use App\Models\VotingResult;
use App\Models\Commune;
use App\Models\SousPrefecture;

class ElectionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $elections = Election::with('electionType', 'candidates')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        $electionTypes = ElectionType::where('is_active', true)->get();
        
        return view('elections.index', compact('elections', 'electionTypes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $electionTypes = ElectionType::where('is_active', true)->get();
        
        // Si c'est une requête AJAX, retourner les types d'élection
        if (request()->ajax()) {
            return response()->json(['electionTypes' => $electionTypes]);
        }
        
        return view('elections.create', compact('electionTypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            \Log::info('StoreElection - Données reçues:', $request->all());
            
            $request->validate([
                'name' => 'required|string|max:255',
                'election_type_id' => 'required|exists:election_types,id',
                'start_date' => 'required|date',
                'end_date' => 'required|date|after:start_date',
                'description' => 'nullable|string',
                'status' => 'nullable|in:draft,active,completed,archived'
            ]);

            $data = $request->all();
            $data['is_active'] = true;
            $data['status'] = $data['status'] ?? 'draft';

            \Log::info('StoreElection - Données traitées:', $data);

            $election = Election::create($data);

            \Log::info('StoreElection - Élection créée avec succès:', $election->toArray());

            // Si c'est une requête AJAX ou si l'en-tête Accept contient application/json
            if ($request->ajax() || $request->wantsJson() || $request->header('Accept') === 'application/json') {
                return response()->json([
                    'success' => true,
                    'message' => 'Élection créée avec succès !',
                    'election' => $election->load('electionType')
                ]);
            }

            return redirect()->route('elections.show', $election)
                ->with('success', 'Élection créée avec succès !');
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->ajax() || $request->wantsJson() || $request->header('Accept') === 'application/json') {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur de validation',
                    'errors' => $e->errors()
                ], 422);
            }
            
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            \Log::error('StoreElection - Erreur générale:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            if ($request->ajax() || $request->wantsJson() || $request->header('Accept') === 'application/json') {
                return response()->json([
                    'success' => false,
                    'message' => 'Une erreur est survenue lors de la création de l\'élection: ' . $e->getMessage()
                ], 500);
            }
            
            return back()->withErrors(['error' => 'Une erreur est survenue lors de la création de l\'élection: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Election $election)
    {
        $user = auth()->user();
        $election->load(['electionType', 'candidates', 'votingResults.votingOffice.votingPlace']);
        
        // Statistiques conditionnelles selon le rôle
        if ($user->isAdmin()) {
            // Statistiques globales pour l'admin
        $totalCandidates = $election->candidates->count();
        $totalVotingPlaces = VotingPlace::where('election_id', $election->id)->count();
        $totalVotingOffices = VotingOffice::whereHas('votingPlace', function($query) use ($election) {
            $query->where('election_id', $election->id);
        })->count();
            $totalRegisteredVoters = VotingOffice::whereHas('votingPlace', function($query) use ($election) {
                $query->where('election_id', $election->id);
            })->sum('registered_voters');
        } else {
            // Statistiques filtrées selon le rôle du superviseur
            $primaryRole = $user->getPrimaryRole($election->id);
            
            if (!$primaryRole) {
                abort(403, 'Aucun rôle actif pour cette élection.');
            }
            
            // Récupérer les entités assignées selon le rôle
            switch ($primaryRole) {
                case 'region_supervisor':
                    $assignedRegions = $user->getAssignedRegions($election->id);
                    $totalVotingPlaces = VotingPlace::where('election_id', $election->id)
                        ->whereIn('commune_id', function($query) use ($assignedRegions) {
                            $query->select('id')
                                ->from('communes')
                                ->whereIn('department_id', function($subQuery) use ($assignedRegions) {
                                    $subQuery->select('id')
                                        ->from('departments')
                                        ->whereIn('region_id', $assignedRegions->pluck('id'));
                                });
                        })->count();
                    $totalVotingOffices = VotingOffice::whereHas('votingPlace', function($query) use ($election, $assignedRegions) {
                        $query->where('election_id', $election->id)
                            ->whereIn('commune_id', function($subQuery) use ($assignedRegions) {
                                $subQuery->select('id')
                                    ->from('communes')
                                    ->whereIn('department_id', function($subSubQuery) use ($assignedRegions) {
                                        $subSubQuery->select('id')
                                            ->from('departments')
                                            ->whereIn('region_id', $assignedRegions->pluck('id'));
                                    });
                            });
                    })->count();
                    break;
                    
                case 'department_supervisor':
                    $assignedDepartments = $user->getAssignedDepartments($election->id);
                    $totalVotingPlaces = VotingPlace::where('election_id', $election->id)
                        ->whereIn('commune_id', function($query) use ($assignedDepartments) {
                            $query->select('id')
                                ->from('communes')
                                ->whereIn('department_id', $assignedDepartments->pluck('id'));
                        })->count();
                    $totalVotingOffices = VotingOffice::whereHas('votingPlace', function($query) use ($election, $assignedDepartments) {
                        $query->where('election_id', $election->id)
                            ->whereIn('commune_id', function($subQuery) use ($assignedDepartments) {
                                $subQuery->select('id')
                                    ->from('communes')
                                    ->whereIn('department_id', $assignedDepartments->pluck('id'));
                            });
                    })->count();
                    break;
                    
                case 'commune_supervisor':
                    $assignedCommunes = $user->getAssignedCommunes($election->id);
                    $totalVotingPlaces = VotingPlace::where('election_id', $election->id)
                        ->whereIn('commune_id', $assignedCommunes->pluck('id'))->count();
                    $totalVotingOffices = VotingOffice::whereHas('votingPlace', function($query) use ($election, $assignedCommunes) {
                        $query->where('election_id', $election->id)
                            ->whereIn('commune_id', $assignedCommunes->pluck('id'));
                    })->count();
                    break;
                    
                case 'sous_prefecture_supervisor':
                    $assignedSousPrefectures = $user->getAssignedSousPrefectures($election->id);
                    $totalVotingPlaces = VotingPlace::where('election_id', $election->id)
                        ->whereIn('sous_prefecture_id', $assignedSousPrefectures->pluck('id'))->count();
                    $totalVotingOffices = VotingOffice::whereHas('votingPlace', function($query) use ($election, $assignedSousPrefectures) {
                        $query->where('election_id', $election->id)
                            ->whereIn('sous_prefecture_id', $assignedSousPrefectures->pluck('id'));
                    })->count();
                    break;
                    
                case 'voting_place_supervisor':
                    $assignedVotingPlaces = $user->getAssignedVotingPlaces($election->id);
                    $totalVotingPlaces = $assignedVotingPlaces->count();
                    $totalVotingOffices = VotingOffice::whereHas('votingPlace', function($query) use ($election, $assignedVotingPlaces) {
                        $query->where('election_id', $election->id)
                            ->whereIn('id', $assignedVotingPlaces->pluck('id'));
                    })->count();
                    break;
                    
                case 'voting_office_supervisor':
                    $assignedVotingOffices = $user->getAssignedVotingOffices($election->id);
                    $totalVotingPlaces = VotingPlace::where('election_id', $election->id)
                        ->whereHas('votingOffices', function($query) use ($assignedVotingOffices) {
                            $query->whereIn('id', $assignedVotingOffices->pluck('id'));
                        })->count();
                    $totalVotingOffices = $assignedVotingOffices->count();
                    break;
                    
                default:
                    $totalVotingPlaces = 0;
                    $totalVotingOffices = 0;
            }
            
            // Pour les superviseurs, on affiche tous les candidats de l'élection
            $totalCandidates = $election->candidates->count();
        $totalRegisteredVoters = VotingOffice::whereHas('votingPlace', function($query) use ($election) {
            $query->where('election_id', $election->id);
        })->sum('registered_voters');
        }
        
        return view('elections.show', compact('election', 'totalCandidates', 'totalVotingPlaces', 'totalVotingOffices', 'totalRegisteredVoters'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Election $election)
    {
        $electionTypes = ElectionType::where('is_active', true)->get();
        return view('elections.edit', compact('election', 'electionTypes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Election $election)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'election_type_id' => 'required|exists:election_types,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:draft,active,completed,archived',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean'
        ]);

        $data = $request->all();
        $data['is_active'] = $request->has('is_active') ? true : false;

        $election->update($data);

        return redirect()->route('elections.show', $election)
            ->with('success', 'Élection mise à jour avec succès !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Election $election)
    {
        $election->delete();
        return redirect()->route('elections.index')
            ->with('success', 'Élection supprimée avec succès !');
    }

    /**
     * Gérer les lieux de vote pour une élection
     */
    public function votingPlaces(Election $election, Request $request)
    {
        $user = auth()->user();
        $query = VotingPlace::where('election_id', $election->id)
            ->with(['commune.department.region', 'votingOffices.votingResults']);
        
        // Filtrage selon le rôle de l'utilisateur
        if (!$user->isAdmin()) {
            $query = $this->filterVotingPlacesByUserRole($query, $user, $election->id);
        }
        
        // Filtre par lieu de vote spécifique (quand on vient de la page commune)
        if ($request->has('voting_place_id') && $request->voting_place_id) {
            $query->where('id', $request->voting_place_id);
        }
        
        // Filtre par commune
        if ($request->has('commune_id') && $request->commune_id) {
            $query->where('commune_id', $request->commune_id);
        }
        
        // Filtre par sous-préfecture
        if ($request->has('sous_prefecture_id') && $request->sous_prefecture_id) {
            $query->where('sous_prefecture_id', $request->sous_prefecture_id);
        }
        
        $votingPlaces = $query->orderBy('created_at', 'desc')->paginate(10)->appends($request->except('page'));
        
        // Récupérer seulement les communes qui ont des lieux de vote pour cette élection
        $communes = Commune::whereHas('votingPlaces', function($query) use ($election) {
            $query->where('election_id', $election->id);
        })
        ->where('is_active', true)
        ->with(['department.region', 'votingPlaces' => function($query) use ($election) {
            $query->where('election_id', $election->id);
        }])
        ->orderBy('name')
        ->get();
        
        // Récupérer seulement les sous-préfectures qui ont des lieux de vote pour cette élection
        $sousPrefectures = SousPrefecture::whereHas('votingPlaces', function($query) use ($election) {
            $query->where('election_id', $election->id);
        })
        ->where('is_active', true)
        ->with(['department.region', 'votingPlaces' => function($query) use ($election) {
            $query->where('election_id', $election->id);
        }])
        ->orderBy('name')
        ->get();
        
        return view('elections.voting-places', compact('election', 'votingPlaces', 'communes', 'sousPrefectures'));
    }

    /**
     * Gérer les bureaux de vote pour une élection
     */
    public function votingOffices(Election $election, Request $request)
    {
        $user = auth()->user();
        $query = VotingOffice::whereHas('votingPlace', function($query) use ($election) {
            $query->where('election_id', $election->id);
        });
        
        // Filtrage selon le rôle de l'utilisateur
        if (!$user->isAdmin()) {
            $query = $this->filterVotingOfficesByUserRole($query, $user, $election->id);
        }
        
        // Filtrer par lieu de vote si spécifié
        if ($request->has('voting_place_id') && $request->voting_place_id) {
            $query->where('voting_place_id', $request->voting_place_id);
        }
        
        $votingOffices = $query->with(['votingPlace.commune.department.region', 'votingResults' => function($query) {
            $query->latest()->limit(1); // Charger seulement le dernier résultat pour chaque bureau
        }])
        ->paginate(10);
        
        $votingPlaces = VotingPlace::where('election_id', $election->id)
            ->with(['commune.department.region'])
            ->get();
        
        // Calculer les statistiques basées sur les bureaux filtrés par rôle
        $totalVotingOffices = $votingOffices->total();
        
        // Récupérer les IDs des bureaux accessibles pour calculer les statistiques
        $accessibleOfficeIds = $votingOffices->pluck('id');
        
        // Calculer le total des électeurs inscrits depuis les résultats (prendre le dernier résultat par bureau)
        $totalRegisteredVoters = VotingResult::whereIn('voting_office_id', $accessibleOfficeIds)
        ->select('voting_office_id', 'total_registered_voters')
        ->orderBy('created_at', 'desc')
        ->get()
        ->groupBy('voting_office_id')
        ->map(function($group) {
            return $group->first(); // Prendre le plus récent pour chaque bureau
        })
        ->sum('total_registered_voters') ?? 0;
        
        // Calculer les bureaux avec résultats parmi les bureaux accessibles
        $totalOfficesWithResults = VotingOffice::whereIn('id', $accessibleOfficeIds)
        ->whereHas('votingResults')->count();
        
        // Calculer le total des votants depuis les résultats (prendre le dernier résultat par bureau)
        $totalVoters = VotingResult::whereIn('voting_office_id', $accessibleOfficeIds)
        ->select('voting_office_id', 'total_voters')
        ->orderBy('created_at', 'desc')
        ->get()
        ->groupBy('voting_office_id')
        ->map(function($group) {
            return $group->first(); // Prendre le plus récent pour chaque bureau
        })
        ->sum('total_voters') ?? 0;
        
        // Calculer le total des votes valides depuis les résultats (prendre le dernier résultat par bureau)
        $totalValidVotes = VotingResult::whereIn('voting_office_id', $accessibleOfficeIds)
        ->select('voting_office_id', 'total_valid_votes')
        ->orderBy('created_at', 'desc')
        ->get()
        ->groupBy('voting_office_id')
        ->map(function($group) {
            return $group->first(); // Prendre le plus récent pour chaque bureau
        })
        ->sum('total_valid_votes') ?? 0;
        
        return view('elections.voting-offices', compact(
            'election', 
            'votingOffices', 
            'votingPlaces',
            'totalVotingOffices',
            'totalRegisteredVoters',
            'totalOfficesWithResults',
            'totalVoters',
            'totalValidVotes'
        ));
    }

    /**
     * Gérer les candidats pour une élection
     */
    public function candidates(Election $election)
    {
        $candidates = $election->candidates()->with(['election.electionType', 'votingOffice'])->paginate(10);
        return view('elections.candidates', compact('election', 'candidates'));
    }

    /**
     * API pour récupérer les candidats en JSON
     */
    public function candidatesApi(Election $election)
    {
        $candidates = $election->candidates()
            ->select('id', 'first_name', 'last_name', 'nickname', 'political_party', 'photo')
            ->get()
            ->map(function($candidate) {
                return [
                    'id' => $candidate->id,
                    'name' => trim($candidate->first_name . ' ' . $candidate->last_name . ($candidate->nickname ? ' "' . $candidate->nickname . '"' : '')),
                    'party' => $candidate->political_party,
                    'photo' => $candidate->photo
                ];
            });
        return response()->json($candidates);
    }

    /**
     * Créer un candidat
     */
    public function createCandidate(Election $election)
    {
        return view('elections.create-candidate', compact('election'));
    }

    /**
     * Récupérer les types d'élection pour les requêtes AJAX
     */
    public function getElectionTypes()
    {
        $electionTypes = ElectionType::where('is_active', true)->get();
        return response()->json(['electionTypes' => $electionTypes]);
    }

    /**
     * Récupérer un lieu de vote spécifique
     */
    public function showVotingPlace(VotingPlace $votingPlace)
    {
        try {
            $votingPlace->load(['commune.department.region']);
            
            return response()->json([
                'success' => true,
                'votingPlace' => $votingPlace
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la récupération du lieu de vote: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Créer un lieu de vote
     */
    public function storeVotingPlace(Request $request)
    {
        \Log::info('=== DÉBUT CRÉATION LIEU DE VOTE ===');
        \Log::info('Request data:', $request->all());
        \Log::info('Request headers:', $request->headers->all());
        \Log::info('Is AJAX:', $request->ajax());
        
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'address' => 'required|string|max:500',
                'election_id' => 'required|exists:elections,id',
                'commune_id' => 'required|exists:communes,id',
                'description' => 'nullable|string',
                'latitude' => 'nullable|numeric|between:-90,90',
                'longitude' => 'nullable|numeric|between:-180,180',
                'is_active' => 'nullable|boolean'
            ]);
            
            \Log::info('Validation réussie');

            $data = $request->all();
            $data['is_active'] = $request->boolean('is_active', true);
            
            \Log::info('Data to create:', $data);

            $votingPlace = VotingPlace::create($data);
            
            \Log::info('Lieu de vote créé avec ID:', $votingPlace->id);

            // Si c'est une requête AJAX (modal), retourner du JSON
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Lieu de vote créé avec succès !',
                    'votingPlace' => $votingPlace->load(['commune.department.region'])
                ]);
            }

            // Si c'est une requête normale (page), rediriger vers la liste des lieux de vote
            return redirect()->route('elections.voting-places', $election)
                ->with('success', 'Lieu de vote créé avec succès !');
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Erreur de validation:', $e->errors());
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur de validation',
                    'errors' => $e->errors()
                ], 422);
            }
            
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            \Log::error('Erreur générale:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Une erreur est survenue lors de la création du lieu de vote: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()->with('error', 'Une erreur est survenue lors de la création du lieu de vote: ' . $e->getMessage());
        } finally {
            \Log::info('=== FIN CRÉATION LIEU DE VOTE ===');
        }
    }

    /**
     * Afficher le formulaire de création d'un bureau de vote pour un lieu de vote
     */
    public function createVotingOffice(Election $election, VotingPlace $votingPlace)
    {
        $votingPlace->load(['commune.department.region']);
        return view('elections.create-voting-office', compact('election', 'votingPlace'));
    }

    /**
     * Créer un lieu de vote
     */
    public function createVotingPlace(Election $election)
    {
        $communes = Commune::where('is_active', true)->with('department.region')->get();
        $sousPrefectures = SousPrefecture::where('is_active', true)->with('department.region')->get();
        
        return view('elections.create-voting-place', compact('election', 'communes', 'sousPrefectures'));
    }

    /**
     * Modifier un lieu de vote
     */
    public function updateVotingPlace(Request $request, VotingPlace $votingPlace)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'address' => 'required|string|max:500',
                'commune_id' => 'nullable|exists:communes,id',
                'sous_prefecture_id' => 'nullable|exists:sous_prefectures,id',
                'description' => 'nullable|string',
                'is_active' => 'nullable|boolean'
            ]);

            $data = $request->all();
            $data['is_active'] = $request->boolean('is_active');

            $votingPlace->update($data);

            return response()->json([
                'success' => true,
                'message' => 'Lieu de vote modifié avec succès !',
                    'votingPlace' => $votingPlace->load(['commune.department.region'])
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la modification du lieu de vote: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Supprimer un lieu de vote
     */
    public function destroyVotingPlace(VotingPlace $votingPlace)
    {
        try {
            $votingPlace->delete();

            return response()->json([
                'success' => true,
                'message' => 'Lieu de vote supprimé avec succès !'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la suppression du lieu de vote: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Récupérer un bureau de vote spécifique
     */
    public function showVotingOffice(VotingOffice $votingOffice)
    {
        try {
            $votingOffice->load(['votingPlace.commune.department.region']);
            
            return response()->json([
                'success' => true,
                'votingOffice' => $votingOffice
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la récupération du bureau de vote: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Créer un bureau de vote
     */
    public function storeVotingOffice(Request $request, Election $election)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'code' => 'nullable|string|max:50',
                'voting_place_id' => 'required|exists:voting_places,id',
                'max_voters' => 'nullable|integer|min:1',
                'registered_voters' => 'nullable|integer|min:0',
                'description' => 'nullable|string',
                'is_active' => 'nullable|boolean'
            ]);

            $data = $request->all();
            $data['is_active'] = $request->boolean('is_active', true);
            $data['election_id'] = $election->id;

            $votingOffice = VotingOffice::create($data);

            // Si c'est une requête AJAX (modal) ET qu'on n'a pas de voting_place_id spécifique, retourner du JSON
            if ($request->ajax() && !$request->has('voting_place_id')) {
                return response()->json([
                    'success' => true,
                    'message' => 'Bureau de vote créé avec succès !',
                    'votingOffice' => $votingOffice->load(['votingPlace.commune.department.region'])
                ]);
            }

            // Si c'est une requête normale (page) ou qu'on a un voting_place_id, rediriger vers la liste des bureaux de vote
            if ($request->voting_place_id) {
                // Redirection vers la liste filtrée par lieu de vote
                return redirect()->route('elections.voting-offices', [
                    'election' => $election->id,
                    'voting_place_id' => $votingOffice->voting_place_id
                ])->with('success', 'Bureau de vote créé avec succès !');
            } else {
                // Redirection vers la liste générale des bureaux de vote
                return redirect()->route('elections.voting-offices', $election->id)
                    ->with('success', 'Bureau de vote créé avec succès !');
            }

        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur de validation',
                    'errors' => $e->errors()
                ], 422);
            }
            
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Une erreur est survenue lors de la création du bureau de vote: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()->with('error', 'Une erreur est survenue lors de la création du bureau de vote: ' . $e->getMessage());
        }
    }

    /**
     * Modifier un bureau de vote
     */
    public function updateVotingOffice(Request $request, VotingOffice $votingOffice)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'code' => 'nullable|string|max:50',
                'voting_place_id' => 'required|exists:voting_places,id',
                'max_voters' => 'nullable|integer|min:1',
                'registered_voters' => 'nullable|integer|min:0',
                'description' => 'nullable|string',
                'is_active' => 'nullable|boolean'
            ]);

            $data = $request->all();
            $data['is_active'] = $request->boolean('is_active');

            $votingOffice->update($data);

            return response()->json([
                'success' => true,
                'message' => 'Bureau de vote modifié avec succès !',
                'votingOffice' => $votingOffice->load(['votingPlace.commune.department.region'])
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la modification du bureau de vote: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Supprimer un bureau de vote
     */
    public function destroyVotingOffice(VotingOffice $votingOffice)
    {
        try {
            $votingOffice->delete();

            return response()->json([
                'success' => true,
                'message' => 'Bureau de vote supprimé avec succès !'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la suppression du bureau de vote: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Récupérer un candidat spécifique
     */
    public function showCandidate(Candidate $candidate)
    {
        try {
            $candidate->load(['election.electionType', 'votingOffice']);
            
            // Calculer l'âge si la date de naissance est disponible
            if ($candidate->birth_date) {
                $candidate->age = \Carbon\Carbon::parse($candidate->birth_date)->age;
            }
            
            return response()->json([
                'success' => true,
                'candidate' => $candidate
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la récupération du candidat: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Créer un candidat
     */
    public function storeCandidate(Request $request)
    {
        try {
            $request->validate([
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'nickname' => 'nullable|string|max:255',
                'gender' => 'required|in:male,female',
                'birth_date' => 'nullable|date',
                'political_party' => 'nullable|string|max:255',
                'phone' => 'nullable|string|max:20',
                'email' => 'nullable|email|max:255',
                'address' => 'nullable|string|max:500',
                'biography' => 'nullable|string',
                'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'election_id' => 'required|exists:elections,id',
                'is_active' => 'nullable|boolean'
            ]);

            $data = $request->all();
            $data['is_active'] = $request->boolean('is_active', true);

            // Gérer le téléchargement de la photo
            if ($request->hasFile('photo')) {
                $photo = $request->file('photo');
                $photoName = time() . '_' . preg_replace('/\s+/', '_', $photo->getClientOriginalName());
                \Storage::disk('public')->putFileAs('candidates', $photo, $photoName);
                $data['photo'] = $photoName;
            }

            $candidate = Candidate::create($data);

            // Si c'est une requête AJAX (modal), retourner du JSON
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Candidat créé avec succès !',
                    'candidate' => $candidate->load('election')
                ]);
            }

            // Si c'est une requête normale (page), rediriger vers la liste des candidats
            return redirect()->route('elections.candidates', $request->election_id)
                ->with('success', 'Candidat créé avec succès !');
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur de validation',
                    'errors' => $e->errors()
                ], 422);
            }
            
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Une erreur est survenue lors de la création du candidat: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()->with('error', 'Une erreur est survenue lors de la création du candidat: ' . $e->getMessage());
        }
    }

    /**
     * Afficher le formulaire d'édition d'un candidat
     */
    public function editCandidate(Election $election, Candidate $candidate)
    {
        // Vérifier que le candidat appartient à cette élection
        if ($candidate->election_id !== $election->id) {
            abort(404);
        }

        return view('elections.edit-candidate', compact('election', 'candidate'));
    }

    /**
     * Modifier un candidat
     */
    public function updateCandidate(Request $request, Election $election, Candidate $candidate)
    {
        try {
            $request->validate([
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'nickname' => 'nullable|string|max:255',
                'gender' => 'required|in:male,female',
                'birth_date' => 'nullable|date',
                'political_party' => 'nullable|string|max:255',
                'phone' => 'nullable|string|max:20',
                'email' => 'nullable|email|max:255',
                'address' => 'nullable|string|max:500',
                'biography' => 'nullable|string',
                'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'is_active' => 'nullable|boolean'
            ]);

            $data = $request->all();
            $data['is_active'] = $request->boolean('is_active');

            // Gérer le téléchargement de la photo
            if ($request->hasFile('photo')) {
                // Supprimer l'ancienne photo si elle existe
                if ($candidate->photo && \Storage::disk('public')->exists('candidates/' . $candidate->photo)) {
                    \Storage::disk('public')->delete('candidates/' . $candidate->photo);
                }

                $photo = $request->file('photo');
                $photoName = time() . '_' . preg_replace('/\s+/', '_', $photo->getClientOriginalName());
                \Storage::disk('public')->putFileAs('candidates', $photo, $photoName);
                $data['photo'] = $photoName;
            }

            $candidate->update($data);

            // Si c'est une requête AJAX (modal), retourner du JSON
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Candidat modifié avec succès !',
                    'candidate' => $candidate->load('election')
                ]);
            }

            // Si c'est une requête normale (page), rediriger vers la liste des candidats
            return redirect()->route('elections.candidates', $candidate->election_id)
                ->with('success', 'Candidat modifié avec succès !');
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur de validation',
                    'errors' => $e->errors()
                ], 422);
            }
            
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Une erreur est survenue lors de la modification du candidat: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()->with('error', 'Une erreur est survenue lors de la modification du candidat: ' . $e->getMessage());
        }
    }

    /**
     * Supprimer un candidat
     */
    public function destroyCandidate(Candidate $candidate)
    {
        try {
            // Supprimer le fichier photo si présent
            if ($candidate->photo && \Storage::disk('public')->exists('candidates/' . $candidate->photo)) {
                \Storage::disk('public')->delete('candidates/' . $candidate->photo);
            }

            $candidate->delete();

            return response()->json([
                'success' => true,
                'message' => 'Candidat supprimé avec succès !'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la suppression du candidat: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Filtrer les lieux de vote selon le rôle de l'utilisateur
     */
    private function filterVotingPlacesByUserRole($query, $user, $electionId)
    {
        $primaryRole = $user->getPrimaryRole($electionId);
        
        if (!$primaryRole) {
            // Aucun rôle actif, ne rien afficher
            return $query->whereRaw('1 = 0');
        }

        switch ($primaryRole) {
            case 'region_supervisor':
                $regionIds = $user->getAssignedRegions($electionId)->pluck('id');
                return $query->whereHas('commune.department', function($q) use ($regionIds) {
                    $q->whereIn('region_id', $regionIds);
                });

            case 'department_supervisor':
                $departmentIds = $user->getAssignedDepartments($electionId)->pluck('id');
                return $query->whereHas('commune', function($q) use ($departmentIds) {
                    $q->whereIn('department_id', $departmentIds);
                });

            case 'sous_prefecture_supervisor':
                $sousPrefectureIds = $user->getAssignedSousPrefectures($electionId)->pluck('id');
                return $query->whereIn('sous_prefecture_id', $sousPrefectureIds);

            case 'commune_supervisor':
                $communeIds = $user->getAssignedCommunes($electionId)->pluck('id');
                return $query->whereIn('commune_id', $communeIds);

            case 'voting_place_supervisor':
                $votingPlaceIds = $user->getAssignedVotingPlaces($electionId)->pluck('id');
                return $query->whereIn('id', $votingPlaceIds);

            case 'voting_office_supervisor':
                // Pour les superviseurs de bureau, on affiche les lieux qui contiennent leurs bureaux
                $votingOfficeIds = $user->getAssignedVotingOffices($electionId)->pluck('id');
                return $query->whereHas('votingOffices', function($q) use ($votingOfficeIds) {
                    $q->whereIn('id', $votingOfficeIds);
                });

            default:
                return $query->whereRaw('1 = 0');
        }
    }

    /**
     * Filtrer les bureaux de vote selon le rôle de l'utilisateur
     */
    private function filterVotingOfficesByUserRole($query, $user, $electionId)
    {
        $primaryRole = $user->getPrimaryRole($electionId);
        
        if (!$primaryRole) {
            return $query->whereRaw('1 = 0');
        }

        switch ($primaryRole) {
            case 'region_supervisor':
                $regionIds = $user->getAssignedRegions($electionId)->pluck('id');
                return $query->whereHas('votingPlace.commune.department', function($q) use ($regionIds) {
                    $q->whereIn('region_id', $regionIds);
                });

            case 'department_supervisor':
                $departmentIds = $user->getAssignedDepartments($electionId)->pluck('id');
                return $query->whereHas('votingPlace.commune', function($q) use ($departmentIds) {
                    $q->whereIn('department_id', $departmentIds);
                });

            case 'commune_supervisor':
                $communeIds = $user->getAssignedCommunes($electionId)->pluck('id');
                return $query->whereHas('votingPlace', function($q) use ($communeIds) {
                    $q->whereIn('commune_id', $communeIds);
                });

            case 'voting_place_supervisor':
                $votingPlaceIds = $user->getAssignedVotingPlaces($electionId)->pluck('id');
                return $query->whereIn('voting_place_id', $votingPlaceIds);

            case 'voting_office_supervisor':
                $votingOfficeIds = $user->getAssignedVotingOffices($electionId)->pluck('id');
                return $query->whereIn('id', $votingOfficeIds);

            default:
                return $query->whereRaw('1 = 0');
        }
    }
}
