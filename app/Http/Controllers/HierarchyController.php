<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Region;
use App\Models\Department;
use App\Models\Commune;
use App\Models\SousPrefecture;
use App\Models\VotingPlace;
use App\Models\VotingOffice;

class HierarchyController extends Controller
{
    /**
     * Display the hierarchy management dashboard.
     */
    public function index()
    {
        $regions = Region::with('departments')->get();
        $totalRegions = Region::count();
        $totalDepartments = Department::count();
        $totalCommunes = Commune::count();
        $totalSousPrefectures = SousPrefecture::count();
        $totalVotingPlaces = VotingPlace::count();
        $totalVotingOffices = VotingOffice::count();

        return view('hierarchy.index', compact(
            'regions',
            'totalRegions',
            'totalDepartments',
            'totalCommunes',
            'totalSousPrefectures',
            'totalVotingPlaces',
            'totalVotingOffices'
        ));
    }

    /**
     * Display regions management.
     */
    public function regions()
    {
        $regions = Region::with('departments')->paginate(10);
        return view('hierarchy.regions', compact('regions'));
    }

    /**
     * Display departments management.
     */
    public function departments(Request $request)
    {
        $query = Department::with(['region', 'communes', 'sousPrefectures']);
        
        // Filtrer par région si spécifiée
        if ($request->has('region') && $request->region) {
            $query->where('region_id', $request->region);
        }
        
        $departments = $query->paginate(10);
        $regions = Region::where('is_active', true)->get();
        
        return view('hierarchy.departments', compact('departments', 'regions'));
    }

    /**
     * Display communes management.
     */
    public function communes(Request $request)
    {
        $query = Commune::with(['sousPrefecture.department.region']);
        
        // Filtrer par département si spécifié
        if ($request->has('department') && $request->department) {
            $query->where('department_id', $request->department);
        }
        // Filtrer par région si spécifiée
        elseif ($request->has('region') && $request->region) {
            $query->whereHas('department', function($q) use ($request) {
                $q->where('region_id', $request->region);
            });
        }
        
        $communes = $query->paginate(10);
        $departments = Department::where('is_active', true)->with('region')->get();
        $regions = Region::where('is_active', true)->get();
        
        return view('hierarchy.communes', compact('communes', 'departments', 'regions'));
    }

    /**
     * Display sous prefectures management.
     */
    public function sousPrefectures(Request $request)
    {
        $query = SousPrefecture::with(['department.region']);
        if ($request->has('department') && $request->department) {
            $query->where('department_id', $request->department);
        } elseif ($request->has('region') && $request->region) {
            $query->whereHas('department', function($q) use ($request) {
                $q->where('region_id', $request->region);
            });
        }
        $sousPrefectures = $query->paginate(10);
        $departments = Department::where('is_active', true)->with('region')->get(); // Pour le modal
        return view('hierarchy.sous-prefectures', compact('sousPrefectures', 'departments'));
    }


    // ========== RÉGIONS CRUD ==========
    
    /**
     * Store a newly created region.
     */
    public function storeRegion(Request $request)
    {
        try {
            \Log::info('StoreRegion - Données reçues:', $request->all());
            
            $request->validate([
                'name' => 'required|string|max:255',
                'code' => 'required|string|max:10|unique:regions,code',
                'description' => 'nullable|string',
                'is_active' => 'nullable|boolean'
            ]);

            $data = $request->all();
            $data['is_active'] = $request->boolean('is_active');
            
            \Log::info('StoreRegion - Données traitées:', $data);

            $region = Region::create($data);
            
            \Log::info('StoreRegion - Région créée avec succès:', $region->toArray());

            // Si c'est une requête AJAX, retourner une réponse JSON
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Région créée avec succès !',
                    'region' => $region
                ]);
            }

            return redirect()->route('hierarchy.regions')->with('success', 'Région créée avec succès !');
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('StoreRegion - Erreur de validation:', $e->errors());
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur de validation',
                    'errors' => $e->errors()
                ], 422);
            }
            
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            \Log::error('StoreRegion - Erreur générale:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Une erreur est survenue lors de la création de la région: ' . $e->getMessage()
                ], 500);
            }
            
            return back()->withErrors(['error' => 'Une erreur est survenue lors de la création de la région: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Update the specified region.
     */
    public function updateRegion(Request $request, Region $region)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'code' => 'required|string|max:10|unique:regions,code,' . $region->id,
                'description' => 'nullable|string',
                'is_active' => 'nullable|boolean'
            ]);

            $data = $request->all();
            $data['is_active'] = $request->boolean('is_active');

            $region->update($data);

            // Si c'est une requête AJAX, retourner une réponse JSON
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Région mise à jour avec succès !',
                    'region' => $region
                ]);
            }

            return redirect()->route('hierarchy.regions')->with('success', 'Région mise à jour avec succès !');
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur de validation',
                    'errors' => $e->errors()
                ], 422);
            }
            
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Une erreur est survenue lors de la mise à jour de la région.'
                ], 500);
            }
            
            return back()->withErrors(['error' => 'Une erreur est survenue lors de la mise à jour de la région.'])->withInput();
        }
    }

    /**
     * Remove the specified region.
     */
    public function destroyRegion(Region $region)
    {
        $region->delete();

        return redirect()->route('hierarchy.regions')->with('success', 'Région supprimée avec succès !');
    }

    // ========== DÉPARTEMENTS CRUD ==========
    
    /**
     * Store a newly created department.
     */
    public function storeDepartment(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'code' => 'required|string|max:10|unique:departments,code',
                'region_id' => 'required|exists:regions,id',
                'description' => 'nullable|string',
                'is_active' => 'nullable|boolean'
            ]);

            $data = $request->all();
            $data['is_active'] = $request->boolean('is_active');

            $department = Department::create($data);

            // Si c'est une requête AJAX, retourner une réponse JSON
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Département créé avec succès !',
                    'department' => $department->load('region')
                ]);
            }

            return redirect()->route('hierarchy.departments')->with('success', 'Département créé avec succès !');
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur de validation',
                    'errors' => $e->errors()
                ], 422);
            }
            
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Une erreur est survenue lors de la création du département.'
                ], 500);
            }
            
            return back()->withErrors(['error' => 'Une erreur est survenue lors de la création du département.'])->withInput();
        }
    }

    /**
     * Update the specified department.
     */
    public function updateDepartment(Request $request, Department $department)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'code' => 'required|string|max:10|unique:departments,code,' . $department->id,
                'region_id' => 'required|exists:regions,id',
                'description' => 'nullable|string',
                'is_active' => 'nullable|boolean'
            ]);

            $data = $request->all();
            $data['is_active'] = $request->boolean('is_active');

            $department->update($data);

            // Si c'est une requête AJAX, retourner une réponse JSON
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Département mis à jour avec succès !',
                    'department' => $department->load('region')
                ]);
            }

            return redirect()->route('hierarchy.departments')->with('success', 'Département mis à jour avec succès !');
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur de validation',
                    'errors' => $e->errors()
                ], 422);
            }
            
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Une erreur est survenue lors de la mise à jour du département.'
                ], 500);
            }
            
            return back()->withErrors(['error' => 'Une erreur est survenue lors de la mise à jour du département.'])->withInput();
        }
    }

    /**
     * Remove the specified department.
     */
    public function destroyDepartment(Department $department)
    {
        $department->delete();

        return redirect()->route('hierarchy.departments')->with('success', 'Département supprimé avec succès !');
    }

    // ========== COMMUNES CRUD ==========
    
    /**
     * Store a newly created commune.
     */
    public function storeCommune(Request $request)
    {
        \Log::info('=== DÉBUT CRÉATION COMMUNE ===');
        \Log::info('Request data:', $request->all());
        \Log::info('Request headers:', $request->headers->all());
        \Log::info('Is AJAX:', ['ajax' => $request->ajax()]);
        \Log::info('Request method:', ['method' => $request->method()]);
        
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'code' => 'required|string|max:10|unique:communes,code',
                'department_id' => 'required|exists:departments,id',
                'sous_prefecture_id' => 'required|exists:sous_prefectures,id',
                'description' => 'nullable|string',
                'is_active' => 'nullable|boolean'
            ]);
            
            \Log::info('Validation réussie');
            
            $data = $request->all();
            $data['is_active'] = $request->boolean('is_active');
            
            \Log::info('Data to create:', $data);

            $commune = Commune::create($data);
            
            \Log::info('Commune créée avec ID:', ['id' => $commune->id]);

            // Si c'est une requête AJAX, retourner une réponse JSON
            if ($request->ajax()) {
                $response = response()->json([
                    'success' => true,
                    'message' => 'Commune créée avec succès !',
                    'commune' => $commune->load('sousPrefecture.department.region')
                ]);
                
                \Log::info('Réponse JSON préparée');
                return $response;
            }

            // Pour les requêtes non-AJAX, rediriger vers la sous-préfecture
            return redirect()->route('hierarchy.sous-prefectures.show', $commune->sousPrefecture)->with('success', 'Commune créée avec succès !');
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Erreur de validation:', $e->errors());
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur de validation',
                    'errors' => $e->errors()
                ], 422);
            }
            
            return back()->withErrors($e->errors())->withInput();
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
                    'message' => 'Une erreur est survenue lors de la création de la commune.'
                ], 500);
            }
            
            return back()->withErrors(['error' => 'Une erreur est survenue lors de la création de la commune.'])->withInput();
        } finally {
            \Log::info('=== FIN CRÉATION COMMUNE ===');
        }
    }

    /**
     * Update the specified commune.
     */
    public function updateCommune(Request $request, Commune $commune)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'code' => 'required|string|max:10|unique:communes,code,' . $commune->id,
                'department_id' => 'required|exists:departments,id',
                'sous_prefecture_id' => 'required|exists:sous_prefectures,id',
                'description' => 'nullable|string',
                'is_active' => 'nullable|boolean'
            ]);

            $data = $request->all();
            $data['is_active'] = $request->boolean('is_active');

            $commune->update($data);

            // Si c'est une requête AJAX, retourner une réponse JSON
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Commune mise à jour avec succès !',
                    'commune' => $commune->load('sousPrefecture.department.region')
                ]);
            }

            return redirect()->route('hierarchy.communes')->with('success', 'Commune mise à jour avec succès !');
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur de validation',
                    'errors' => $e->errors()
                ], 422);
            }
            
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Une erreur est survenue lors de la mise à jour de la commune.'
                ], 500);
            }
            
            return back()->withErrors(['error' => 'Une erreur est survenue lors de la mise à jour de la commune.'])->withInput();
        }
    }

    /**
     * Remove the specified commune.
     */
    public function destroyCommune(Commune $commune)
    {
        $commune->delete();

        return redirect()->route('hierarchy.communes')->with('success', 'Commune supprimée avec succès !');
    }

    // ========== SOUS-PRÉFECTURES CRUD ==========
    
    /**
     * Store a newly created sous prefecture.
     */
    public function storeSousPrefecture(Request $request)
    {
        try {
            \Log::info('StoreSousPrefecture - Données reçues:', $request->all());
            
            $request->validate([
                'name' => 'required|string|max:255',
                'code' => 'required|string|max:10|unique:sous_prefectures,code',
                'department_id' => 'required|exists:departments,id',
                'description' => 'nullable|string',
                'is_active' => 'nullable|boolean'
            ]);

            $data = $request->all();
            $data['is_active'] = $request->boolean('is_active');
            \Log::info('StoreSousPrefecture - Données traitées:', $data);

            $sousPrefecture = SousPrefecture::create($data);
            \Log::info('StoreSousPrefecture - Sous-préfecture créée avec succès:', $sousPrefecture->toArray());

            // Si c'est une requête AJAX, retourner une réponse JSON
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Sous-préfecture créée avec succès !',
                    'sousPrefecture' => $sousPrefecture->load('department.region')
                ]);
            }

            return redirect()->route('hierarchy.departments.show', $sousPrefecture->department)->with('success', 'Sous-préfecture créée avec succès !');
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('StoreSousPrefecture - Erreur de validation:', $e->errors());
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur de validation',
                    'errors' => $e->errors()
                ], 422);
            }
            
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            \Log::error('StoreSousPrefecture - Erreur générale:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Une erreur est survenue lors de la création de la sous-préfecture.'
                ], 500);
            }
            
            return back()->withErrors(['error' => 'Une erreur est survenue lors de la création de la sous-préfecture.'])->withInput();
        }
    }

    /**
     * Update the specified sous prefecture.
     */
    public function updateSousPrefecture(Request $request, SousPrefecture $sousPrefecture)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'code' => 'required|string|max:10|unique:sous_prefectures,code,' . $sousPrefecture->id,
                'department_id' => 'required|exists:departments,id',
                'description' => 'nullable|string',
                'is_active' => 'nullable|boolean'
            ]);

            $data = $request->all();
            $data['is_active'] = $request->boolean('is_active');

            $sousPrefecture->update($data);

            // Si c'est une requête AJAX, retourner une réponse JSON
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Sous-préfecture mise à jour avec succès !',
                    'sousPrefecture' => $sousPrefecture->load('department.region')
                ]);
            }

            return redirect()->route('hierarchy.sous-prefectures')->with('success', 'Sous-préfecture mise à jour avec succès !');
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur de validation',
                    'errors' => $e->errors()
                ], 422);
            }
            
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Une erreur est survenue lors de la mise à jour de la sous-préfecture.'
                ], 500);
            }
            
            return back()->withErrors(['error' => 'Une erreur est survenue lors de la mise à jour de la sous-préfecture.'])->withInput();
        }
    }

    /**
     * Remove the specified sous prefecture.
     */
    public function destroySousPrefecture(SousPrefecture $sousPrefecture)
    {
        $sousPrefecture->delete();

        return redirect()->route('hierarchy.sous-prefectures')->with('success', 'Sous-préfecture supprimée avec succès !');
    }

    // ========== NAVIGATION HIÉRARCHIQUE ==========
    
    /**
     * Afficher les détails d'une région avec ses départements
     */
    public function showRegionDetails(Region $region)
    {
        $region->load('departments.sousPrefectures.communes.votingPlaces');
        
        $totalDepartments = $region->departments()->count();
        
        // Les communes appartiennent aux sous-préfectures
        $totalSousPrefectures = 0;
        $totalCommunes = 0;
        $totalVotingPlaces = 0;
        
        foreach ($region->departments as $department) {
            $totalSousPrefectures += $department->sousPrefectures()->count();
            
            foreach ($department->sousPrefectures as $sousPrefecture) {
                $totalCommunes += $sousPrefecture->communes()->count();
                
                foreach ($sousPrefecture->communes as $commune) {
                    $totalVotingPlaces += $commune->votingPlaces()->count();
                }
            }
        }

        return view('hierarchy.region-details', compact(
            'region', 
            'totalDepartments', 
            'totalSousPrefectures', 
            'totalCommunes', 
            'totalVotingPlaces'
        ));
    }

    /**
     * Afficher les détails d'un département avec ses sous-préfectures
     */
    public function showDepartmentDetails(Department $department)
    {
        $department->load(['region', 'sousPrefectures.communes.votingPlaces']);
        
        $totalSousPrefectures = $department->sousPrefectures()->count();
        
        // Les communes appartiennent aux sous-préfectures
        $totalCommunes = 0;
        $totalVotingPlaces = 0;
        
        foreach ($department->sousPrefectures as $sousPrefecture) {
            $totalCommunes += $sousPrefecture->communes()->count();
            
            foreach ($sousPrefecture->communes as $commune) {
                $totalVotingPlaces += $commune->votingPlaces()->count();
            }
        }

        return view('hierarchy.department-details', compact(
            'department', 
            'totalSousPrefectures', 
            'totalCommunes', 
            'totalVotingPlaces'
        ));
    }

    /**
     * Afficher les détails d'une sous-préfecture avec ses communes
     */
    public function showSousPrefectureDetails(SousPrefecture $sousPrefecture)
    {
        $sousPrefecture->load(['department.region', 'communes.votingPlaces']);
        
        $totalCommunes = $sousPrefecture->communes()->count();
        $totalVotingPlaces = $sousPrefecture->communes()->withCount('votingPlaces')->get()->sum('voting_places_count');

        return view('hierarchy.sous-prefecture-details', compact(
            'sousPrefecture', 
            'totalCommunes', 
            'totalVotingPlaces'
        ));
    }

    /**
     * Afficher les détails d'une commune avec ses lieux de vote
     */
    public function showCommuneDetails(Commune $commune)
    {
        // Charger la hiérarchie correcte: Commune → Sous-préfecture → Département → Région
        $commune->load(['sousPrefecture.department.region', 'votingPlaces.votingOffices']);
        
        $totalVotingPlaces = $commune->votingPlaces()->count();
        $totalVotingOffices = $commune->votingPlaces()->withCount('votingOffices')->get()->sum('voting_offices_count');

        return view('hierarchy.commune-details', compact(
            'commune', 
            'totalVotingPlaces', 
            'totalVotingOffices'
        ));
    }

    /**
     * Afficher le formulaire de création d'un lieu de vote
     */
    public function createVotingPlace(Commune $commune)
    {
        $commune->load(['sousPrefecture.department.region']);
        
        // Récupérer toutes les élections actives
        $elections = \App\Models\Election::where('is_active', true)
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->get();

        return view('hierarchy.create-voting-place', compact('commune', 'elections'));
    }

    /**
     * Enregistrer un nouveau lieu de vote
     */
    public function storeVotingPlace(Request $request, Commune $commune)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'description' => 'nullable|string|max:1000',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'election_id' => 'required|exists:elections,id',
            'is_active' => 'boolean'
        ]);

        $votingPlace = $commune->votingPlaces()->create([
            'name' => $request->name,
            'address' => $request->address,
            'description' => $request->description,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'election_id' => $request->election_id,
            'is_active' => $request->has('is_active')
        ]);

        return redirect()
            ->route('hierarchy.communes.show', $commune)
            ->with('success', 'Lieu de vote créé avec succès !');
    }

    /**
     * Afficher le formulaire de création d'une sous-préfecture pour un département
     */
    public function createSousPrefecture(Department $department)
    {
        $department->load('region');
        return view('hierarchy.create-sous-prefecture', compact('department'));
    }

    /**
     * Afficher le formulaire de création d'une commune pour une sous-préfecture
     */
    public function createCommune(SousPrefecture $sousPrefecture)
    {
        $sousPrefecture->load('department.region');
        return view('hierarchy.create-commune', compact('sousPrefecture'));
    }
}