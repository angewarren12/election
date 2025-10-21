<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Region;
use App\Models\Department;
use App\Models\Commune;
use App\Models\SousPrefecture;
use App\Models\VotingPlace;
use App\Models\VotingOffice;
use App\Models\Election;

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
    public function regions(Request $request)
    {
        $query = Region::with('departments');
        
        // Recherche par nom ou code
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        
        $regions = $query->paginate(10)->appends($request->query());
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
        $query = Commune::with(['sousPrefecture.department.region', 'department.region']);
        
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
     * Show the form for editing the specified region.
     */
    public function editRegion(Region $region)
    {
        return view('hierarchy.edit-region', compact('region'));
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
     * Show the form for editing the specified department.
     */
    public function editDepartment(Department $department)
    {
        $regions = Region::where('is_active', true)->orderBy('name')->get();
        return view('hierarchy.edit-department', compact('department', 'regions'));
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

            // Redirection selon le contexte
            if ($request->has('redirect_to_region') && $request->redirect_to_region) {
                return redirect()->route('hierarchy.regions.show', $request->redirect_to_region)->with('success', 'Département mis à jour avec succès !');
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
    public function destroyDepartment(Request $request, Department $department)
    {
        $region = $department->region; // Sauvegarder avant suppression
        $department->delete();

        // Redirection selon le contexte
        if ($request->has('redirect_to_region') && $request->redirect_to_region && $region) {
            return redirect()->route('hierarchy.regions.show', $region)->with('success', 'Département supprimé avec succès !');
        }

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
                    'commune' => $commune->load('department.region')
                ]);
                
                \Log::info('Réponse JSON préparée');
                return $response;
            }

            // Pour les requêtes non-AJAX, rediriger vers la sous-préfecture
            return redirect()->route('hierarchy.departments.show', $commune->department)->with('success', 'Commune créée avec succès !');
            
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
     * Show the form for editing the specified commune.
     */
    public function editCommune(Commune $commune)
    {
        $departments = Department::where('is_active', true)->with('region')->orderBy('name')->get();
        $sousPrefectures = SousPrefecture::where('is_active', true)->orderBy('name')->get();
        return view('hierarchy.edit-commune', compact('commune', 'departments', 'sousPrefectures'));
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
                'sous_prefecture_id' => 'nullable|exists:sous_prefectures,id',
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
                    'commune' => $commune->load('department.region')
                ]);
            }

            // Redirection selon le contexte
            if ($request->has('redirect_to_department') && $request->redirect_to_department) {
                $department = $commune->department;
                return redirect()->route('hierarchy.departments.show', $department)->with('success', 'Commune mise à jour avec succès !');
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
    public function destroyCommune(Request $request, Commune $commune)
    {
        $department = $commune->department; // Sauvegarder avant suppression
        $commune->delete();

        // Redirection selon le contexte
        if ($request->has('redirect_to_department') && $request->redirect_to_department && $department) {
            return redirect()->route('hierarchy.departments.show', $department)->with('success', 'Commune supprimée avec succès !');
        }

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
     * Show the form for editing the specified sous prefecture.
     */
    public function editSousPrefecture(SousPrefecture $sousPrefecture)
    {
        $departments = Department::where('is_active', true)->with('region')->orderBy('name')->get();
        return view('hierarchy.edit-sous-prefecture', compact('sousPrefecture', 'departments'));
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

            // Redirection selon le contexte
            if ($request->has('redirect_to_department') && $request->redirect_to_department) {
                $department = $sousPrefecture->department;
                return redirect()->route('hierarchy.departments.show', $department)->with('success', 'Sous-préfecture mise à jour avec succès !');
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
    public function destroySousPrefecture(Request $request, SousPrefecture $sousPrefecture)
    {
        $department = $sousPrefecture->department; // Sauvegarder avant suppression
        $sousPrefecture->delete();

        // Redirection selon le contexte
        if ($request->has('redirect_to_department') && $request->redirect_to_department && $department) {
            return redirect()->route('hierarchy.departments.show', $department)->with('success', 'Sous-préfecture supprimée avec succès !');
        }

        return redirect()->route('hierarchy.sous-prefectures')->with('success', 'Sous-préfecture supprimée avec succès !');
    }

    // ========== NAVIGATION HIÉRARCHIQUE ==========
    
    /**
     * Afficher les détails d'une région avec ses départements
     */
    public function showRegionDetails(Region $region)
    {
        $region->load([
            'departments.sousPrefectures.votingPlaces.votingOffices',
            'departments.communes.votingPlaces.votingOffices'
        ]);
        
        $totalDepartments = $region->departments()->count();
        
        // Les communes et sous-préfectures appartiennent aux départements
        $totalSousPrefectures = 0;
        $totalCommunes = 0;
        $totalVotingPlaces = 0;
        
        foreach ($region->departments as $department) {
            $totalSousPrefectures += $department->sousPrefectures()->count();
            $totalCommunes += $department->communes()->count();
            
            // Lieux de vote des communes
            foreach ($department->communes as $commune) {
                $totalVotingPlaces += $commune->votingPlaces()->count();
            }
            
            // Lieux de vote des sous-prefectures
            foreach ($department->sousPrefectures as $sousPrefecture) {
                $totalVotingPlaces += $sousPrefecture->votingPlaces()->count();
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
     * Afficher les détails d'un département avec ses sous-préfectures et communes
     */
    public function showDepartmentDetails(Department $department)
    {
        // Charger les relations nécessaires
        $department->load([
            'region', 
            'sousPrefectures.votingPlaces.votingOffices',
            'communes.votingPlaces.votingOffices'
        ]);
        
        $totalSousPrefectures = $department->sousPrefectures()->count();
        $totalCommunes = $department->communes()->count();
        
        // Calculer les totaux
        $totalVotingPlacesCommunes = 0;
        $totalVotingPlacesSousPrefectures = 0;
        $totalVotingOffices = 0;
        
        // Lieux de vote des communes
        foreach ($department->communes as $commune) {
            $communeVotingPlaces = $commune->votingPlaces()->count();
            $totalVotingPlacesCommunes += $communeVotingPlaces;
            
            // Compter les bureaux de vote
            foreach ($commune->votingPlaces as $votingPlace) {
                $totalVotingOffices += $votingPlace->votingOffices()->count();
            }
        }
        
        // Lieux de vote des sous-prefectures
        foreach ($department->sousPrefectures as $sousPrefecture) {
            $sousPrefectureVotingPlaces = $sousPrefecture->votingPlaces()->count();
            $totalVotingPlacesSousPrefectures += $sousPrefectureVotingPlaces;
            
            // Compter les bureaux de vote des sous-prefectures
            foreach ($sousPrefecture->votingPlaces as $votingPlace) {
                $totalVotingOffices += $votingPlace->votingOffices()->count();
            }
        }

        $totalVotingPlaces = $totalVotingPlacesCommunes + $totalVotingPlacesSousPrefectures;

        return view('hierarchy.department-details', compact(
            'department', 
            'totalSousPrefectures', 
            'totalCommunes', 
            'totalVotingPlaces',
            'totalVotingPlacesCommunes',
            'totalVotingPlacesSousPrefectures',
            'totalVotingOffices'
        ));
    }

    

    /**
     * Afficher les détails d'une commune avec ses lieux de vote
     */
    public function showCommuneDetails(Commune $commune)
    {
        // Charger la hiérarchie correcte: Commune → Département → Région
        $commune->load(['department.region', 'votingPlaces.votingOffices']);
        
        $totalVotingPlaces = $commune->votingPlaces()->count();
        $totalVotingOffices = $commune->votingPlaces()->withCount('votingOffices')->get()->sum('voting_offices_count');

        return view('hierarchy.commune-details', compact(
            'commune', 
            'totalVotingPlaces', 
            'totalVotingOffices'
        ));
    }

    /**
     * Afficher les détails d'une sous-prefecture avec ses lieux de vote
     */
    public function showSousPrefectureDetails(SousPrefecture $sousPrefecture)
    {
        // Charger la hiérarchie correcte: Sous-prefecture → Département → Région
        $sousPrefecture->load(['department.region', 'votingPlaces.votingOffices']);
        
        $directVotingPlaces = $sousPrefecture->votingPlaces()->count();
        $totalVotingPlaces = $directVotingPlaces;
        
        $directVotingOffices = $sousPrefecture->votingPlaces()->withCount('votingOffices')->get()->sum('voting_offices_count');
        $totalVotingOffices = $directVotingOffices;

        return view('hierarchy.sous-prefecture-details', compact(
            'sousPrefecture', 
            'totalVotingPlaces', 
            'totalVotingOffices',
            'directVotingPlaces'
        ));
    }

    /**
     * Afficher le formulaire de création d'une commune pour un département
     */
    public function createCommuneForDepartment(Department $department)
    {
        // Charger les relations nécessaires
        $department->load('region');
        
        // Récupérer les élections actives
        $elections = Election::where('is_active', true)->get();
        
        return view('hierarchy.create-commune-department', compact('department', 'elections'));
    }

    /**
     * Enregistrer une nouvelle commune pour un département
     */
    public function storeCommuneForDepartment(Request $request, Department $department)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:communes,code',
            'description' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        $commune = Commune::create([
            'name' => $request->name,
            'code' => $request->code,
            'department_id' => $department->id,
            'description' => $request->description,
            'is_active' => $request->boolean('is_active', true)
        ]);

        return redirect()->route('hierarchy.departments.show', $department)
            ->with('success', 'Commune créée avec succès.');
    }

    /**
     * Afficher le formulaire de création d'un lieu de vote pour une commune
     */
    public function createVotingPlaceForCommune(Commune $commune)
    {
        $commune->load(['department.region']);
        
        // Récupérer toutes les élections actives
        $elections = \App\Models\Election::where('is_active', true)
            ->get();

        return view('hierarchy.create-voting-place-commune', compact('commune', 'elections'));
    }

    /**
     * Afficher le formulaire de création d'un lieu de vote pour une sous-prefecture
     */
    public function createVotingPlaceForSousPrefecture(SousPrefecture $sousPrefecture)
    {
        $sousPrefecture->load(['department.region']);
        
        // Récupérer toutes les élections actives
        $elections = \App\Models\Election::where('is_active', true)
            ->get();

        return view('hierarchy.create-voting-place-sous-prefecture', compact('sousPrefecture', 'elections'));
    }

    /**
     * Enregistrer un nouveau lieu de vote pour une commune
     */
    public function storeVotingPlaceForCommune(Request $request, Commune $commune)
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
     * Enregistrer un nouveau lieu de vote pour une sous-prefecture
     */
    public function storeVotingPlaceForSousPrefecture(Request $request, SousPrefecture $sousPrefecture)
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

        $votingPlace = $sousPrefecture->votingPlaces()->create([
            'name' => $request->name,
            'address' => $request->address,
            'description' => $request->description,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'election_id' => $request->election_id,
            'is_active' => $request->has('is_active')
        ]);

        return redirect()
            ->route('hierarchy.sous-prefectures.show', $sousPrefecture)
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

    /**
     * Show the form for editing the specified voting place from commune.
     */
    public function editVotingPlaceFromCommune(Commune $commune, VotingPlace $votingPlace)
    {
        $votingPlace->load(['commune.department.region', 'sousPrefecture.department.region']);
        $elections = \App\Models\Election::where('is_active', true)->get();
        
        return view('hierarchy.edit-voting-place', compact('votingPlace', 'elections'));
    }

    /**
     * Show the form for editing the specified voting place from sous-prefecture.
     */
    public function editVotingPlaceFromSousPrefecture(SousPrefecture $sousPrefecture, VotingPlace $votingPlace)
    {
        $votingPlace->load(['commune.department.region', 'sousPrefecture.department.region']);
        $elections = \App\Models\Election::where('is_active', true)->get();
        
        return view('hierarchy.edit-voting-place', compact('votingPlace', 'elections'));
    }

    /**
     * Update the specified voting place from commune.
     */
    public function updateVotingPlaceFromCommune(Request $request, Commune $commune, VotingPlace $votingPlace)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'address' => 'required|string|max:500',
                'description' => 'nullable|string|max:1000',
                'latitude' => 'nullable|numeric|between:-90,90',
                'longitude' => 'nullable|numeric|between:-180,180',
                'election_id' => 'required|exists:elections,id',
                'is_active' => 'boolean'
            ]);

            $data = $request->all();
            $data['is_active'] = $request->boolean('is_active', true);

            $votingPlace->update($data);

            return redirect()->route('hierarchy.communes.show', $commune)
                ->with('success', 'Lieu de vote modifié avec succès !');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Une erreur est survenue lors de la modification du lieu de vote: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Update the specified voting place from sous-prefecture.
     */
    public function updateVotingPlaceFromSousPrefecture(Request $request, SousPrefecture $sousPrefecture, VotingPlace $votingPlace)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'address' => 'required|string|max:500',
                'description' => 'nullable|string|max:1000',
                'latitude' => 'nullable|numeric|between:-90,90',
                'longitude' => 'nullable|numeric|between:-180,180',
                'election_id' => 'required|exists:elections,id',
                'is_active' => 'boolean'
            ]);

            $data = $request->all();
            $data['is_active'] = $request->boolean('is_active', true);

            $votingPlace->update($data);

            // Redirection selon le contexte
            if ($request->has('redirect_to_sous_prefecture') && $request->redirect_to_sous_prefecture) {
                return redirect()->route('hierarchy.sous-prefectures.details', $sousPrefecture)
                    ->with('success', 'Lieu de vote modifié avec succès !');
            }

            return redirect()->route('hierarchy.sous-prefectures.details', $sousPrefecture)
                ->with('success', 'Lieu de vote modifié avec succès !');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Une erreur est survenue lors de la modification du lieu de vote: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Remove the specified voting place from commune.
     */
    public function destroyVotingPlaceFromCommune(Commune $commune, VotingPlace $votingPlace)
    {
        try {
            $votingPlace->delete();

            return redirect()->route('hierarchy.communes.show', $commune)
                ->with('success', 'Lieu de vote supprimé avec succès !');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Une erreur est survenue lors de la suppression du lieu de vote: ' . $e->getMessage()]);
        }
    }

    /**
     * Remove the specified voting place from sous-prefecture.
     */
    public function destroyVotingPlaceFromSousPrefecture(SousPrefecture $sousPrefecture, VotingPlace $votingPlace)
    {
        try {
            $votingPlace->delete();

            return redirect()->route('hierarchy.sous-prefectures.details', $sousPrefecture)
                ->with('success', 'Lieu de vote supprimé avec succès !');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Une erreur est survenue lors de la suppression du lieu de vote: ' . $e->getMessage()]);
        }
    }
}