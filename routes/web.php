<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ElectionController;
use App\Http\Controllers\HierarchyController;
use App\Http\Controllers\VotingResultController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TestController;

// Route de test
Route::get('/test', [TestController::class, 'index']);

// Page d'accueil avec redirection intelligente
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

// Routes d'authentification
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Routes API pour les sélections en cascade
Route::get('/api/departments', [AuthController::class, 'getDepartments']);
Route::get('/api/communes', [AuthController::class, 'getCommunes']);
Route::get('/api/sous-prefectures', [AuthController::class, 'getSousPrefectures']);
Route::get('/api/election-types', [ElectionController::class, 'getElectionTypes']);

// Routes API pour les opérations CRUD (AJAX) - Avec authentification
Route::middleware(['auth'])->group(function () {
    // API pour les régions
    Route::post('/api/regions', [HierarchyController::class, 'storeRegion']);
    Route::put('/api/regions/{region}', [HierarchyController::class, 'updateRegion']);
    Route::delete('/api/regions/{region}', [HierarchyController::class, 'destroyRegion']);

    // API pour les départements
    Route::post('/api/departments', [HierarchyController::class, 'storeDepartment']);
    Route::put('/api/departments/{department}', [HierarchyController::class, 'updateDepartment']);
    Route::delete('/api/departments/{department}', [HierarchyController::class, 'destroyDepartment']);

    // API pour les communes
    Route::post('/api/communes', [HierarchyController::class, 'storeCommune']);
    Route::put('/api/communes/{commune}', [HierarchyController::class, 'updateCommune']);
    Route::delete('/api/communes/{commune}', [HierarchyController::class, 'destroyCommune']);

    // API pour les sous-préfectures
    Route::post('/api/sous-prefectures', [HierarchyController::class, 'storeSousPrefecture']);
    Route::put('/api/sous-prefectures/{sousPrefecture}', [HierarchyController::class, 'updateSousPrefecture']);
    Route::delete('/api/sous-prefectures/{sousPrefecture}', [HierarchyController::class, 'destroySousPrefecture']);

// API pour les élections
Route::post('/api/elections', [ElectionController::class, 'store']);
Route::put('/api/elections/{election}', [ElectionController::class, 'update']);
Route::delete('/api/elections/{election}', [ElectionController::class, 'destroy']);

// API pour les lieux de vote
Route::get('/api/voting-places/{votingPlace}', [ElectionController::class, 'showVotingPlace']);
Route::post('/api/voting-places', [ElectionController::class, 'storeVotingPlace']);
Route::put('/api/voting-places/{votingPlace}', [ElectionController::class, 'updateVotingPlace']);
Route::delete('/api/voting-places/{votingPlace}', [ElectionController::class, 'destroyVotingPlace']);

                // API pour les bureaux de vote
                Route::get('/api/voting-offices/{votingOffice}', [ElectionController::class, 'showVotingOffice']);
                Route::post('/api/voting-offices', [ElectionController::class, 'storeVotingOffice']);
                Route::put('/api/voting-offices/{votingOffice}', [ElectionController::class, 'updateVotingOffice']);
                Route::delete('/api/voting-offices/{votingOffice}', [ElectionController::class, 'destroyVotingOffice']);

                // API pour les candidats
                Route::get('/api/candidates/{candidate}', [ElectionController::class, 'showCandidate']);
                Route::post('/api/candidates', [ElectionController::class, 'storeCandidate']);
                Route::put('/api/candidates/{candidate}', [ElectionController::class, 'updateCandidate']);
                Route::delete('/api/candidates/{candidate}', [ElectionController::class, 'destroyCandidate']);
            });

// Routes protégées par authentification
Route::middleware(['auth'])->group(function () {
    // Route principale - Tableau de bord
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Routes pour les élections
    Route::resource('elections', ElectionController::class);
    Route::get('/elections/{election}/voting-places', [ElectionController::class, 'votingPlaces'])->name('elections.voting-places');
    Route::get('/elections/{election}/voting-places/create', [ElectionController::class, 'createVotingPlace'])->name('elections.voting-places.create');
    Route::post('/elections/{election}/voting-places', [ElectionController::class, 'storeVotingPlace'])->name('elections.voting-places.store');
    Route::get('/elections/{election}/voting-offices', [ElectionController::class, 'votingOffices'])->name('elections.voting-offices');
    Route::get('/elections/{election}/voting-places/{votingPlace}/voting-offices/create', [ElectionController::class, 'createVotingOffice'])->name('elections.voting-offices.create');
    Route::post('/elections/{election}/voting-offices', [ElectionController::class, 'storeVotingOffice'])->name('elections.voting-offices.store');
    Route::get('/elections/{election}/candidates', [ElectionController::class, 'candidates'])->name('elections.candidates');
    Route::get('/elections/{election}/candidates/create', [ElectionController::class, 'createCandidate'])->name('elections.candidates.create');
    Route::post('/elections/{election}/candidates', [ElectionController::class, 'storeCandidate'])->name('elections.candidates.store');

    // Routes pour les pages d'erreur
    Route::get('/404', [App\Http\Controllers\ErrorController::class, 'notFound'])->name('errors.404');
    Route::get('/500', [App\Http\Controllers\ErrorController::class, 'serverError'])->name('errors.500');
    Route::get('/403', [App\Http\Controllers\ErrorController::class, 'forbidden'])->name('errors.403');
    Route::get('/419', [App\Http\Controllers\ErrorController::class, 'csrfMismatch'])->name('errors.419');
    Route::get('/429', [App\Http\Controllers\ErrorController::class, 'tooManyRequests'])->name('errors.429');

    // Routes pour la hiérarchie géographique
    Route::prefix('hierarchy')->name('hierarchy.')->group(function () {
        Route::get('/', [HierarchyController::class, 'index'])->name('index');
        
        // Régions
        Route::get('/regions', [HierarchyController::class, 'regions'])->name('regions');
        Route::post('/regions', [HierarchyController::class, 'storeRegion'])->name('regions.store');
        Route::put('/regions/{region}', [HierarchyController::class, 'updateRegion'])->name('regions.update');
        Route::delete('/regions/{region}', [HierarchyController::class, 'destroyRegion'])->name('regions.destroy');
        
        // Départements
        Route::get('/departments', [HierarchyController::class, 'departments'])->name('departments');
        Route::post('/departments', [HierarchyController::class, 'storeDepartment'])->name('departments.store');
        Route::put('/departments/{department}', [HierarchyController::class, 'updateDepartment'])->name('departments.update');
        Route::delete('/departments/{department}', [HierarchyController::class, 'destroyDepartment'])->name('departments.destroy');
        
        // Communes
        Route::get('/communes', [HierarchyController::class, 'communes'])->name('communes');
        Route::post('/communes', [HierarchyController::class, 'storeCommune'])->name('communes.store');
        Route::put('/communes/{commune}', [HierarchyController::class, 'updateCommune'])->name('communes.update');
        Route::delete('/communes/{commune}', [HierarchyController::class, 'destroyCommune'])->name('communes.destroy');
        
        // Sous-préfectures
        Route::get('/sous-prefectures', [HierarchyController::class, 'sousPrefectures'])->name('sous-prefectures');
        Route::post('/sous-prefectures', [HierarchyController::class, 'storeSousPrefecture'])->name('sous-prefectures.store');
        Route::put('/sous-prefectures/{sousPrefecture}', [HierarchyController::class, 'updateSousPrefecture'])->name('sous-prefectures.update');
        Route::delete('/sous-prefectures/{sousPrefecture}', [HierarchyController::class, 'destroySousPrefecture'])->name('sous-prefectures.destroy');
        
        // Navigation hiérarchique
        Route::get('/regions/{region}', [HierarchyController::class, 'showRegionDetails'])->name('regions.show');
        Route::get('/departments/{department}', [HierarchyController::class, 'showDepartmentDetails'])->name('departments.show');
        Route::get('/sous-prefectures/{sousPrefecture}', [HierarchyController::class, 'showSousPrefectureDetails'])->name('sous-prefectures.show');
        Route::get('/communes/{commune}', [HierarchyController::class, 'showCommuneDetails'])->name('communes.show');
        
        // Création de sous-préfecture depuis un département
        Route::get('/departments/{department}/sous-prefectures/create', [HierarchyController::class, 'createSousPrefecture'])->name('departments.sous-prefectures.create');
        
        // Création de commune depuis une sous-préfecture
        Route::get('/sous-prefectures/{sousPrefecture}/communes/create', [HierarchyController::class, 'createCommune'])->name('sous-prefectures.communes.create');
        
        // Gestion des lieux de vote
        Route::get('/communes/{commune}/voting-places/create', [HierarchyController::class, 'createVotingPlace'])->name('communes.voting-places.create');
        Route::post('/communes/{commune}/voting-places', [HierarchyController::class, 'storeVotingPlace'])->name('communes.voting-places.store');
        
        // API pour les sous-préfectures
        Route::get('/api/sous-prefectures', function(Request $request) {
            $query = \App\Models\SousPrefecture::where('is_active', true);
            
            if ($request->has('department_id')) {
                $query->where('department_id', $request->department_id);
            }
            
            return $query->get();
        });
        
    });

    // API publiques pour les communes (sans authentification)
    Route::post('/api/communes-public', [HierarchyController::class, 'storeCommune']);
    Route::put('/api/communes-public/{commune}', [HierarchyController::class, 'updateCommune']);

    // Routes pour les résultats de vote
            Route::get('/elections/{election}/results', [VotingResultController::class, 'index'])->name('elections.results');
            Route::get('/elections/{election}/voting-places/{votingPlace}/results', [VotingResultController::class, 'showVotingPlaceResults'])->name('elections.voting-place-results');
            Route::get('/elections/{election}/voting-offices/{votingOffice}/results', [VotingResultController::class, 'showOfficeResults'])->name('elections.office-results');
            Route::get('/elections/{election}/voting-offices/{votingOffice}/results/create', [VotingResultController::class, 'createOfficeResults'])->name('elections.create-office-results');
            Route::post('/elections/{election}/voting-offices/{votingOffice}/results', [VotingResultController::class, 'storeOfficeResults'])->name('elections.store-office-results');
            Route::delete('/elections/{election}/voting-offices/{votingOffice}/results/reset', [VotingResultController::class, 'resetOfficeResults'])->name('elections.reset-office-results');
            Route::get('/elections/{election}/results/export/pdf', [VotingResultController::class, 'exportPdf'])->name('elections.results.export-pdf');
            Route::get('/elections/{election}/results/export/excel', [VotingResultController::class, 'exportExcel'])->name('elections.results.export-excel');

    // Routes pour les résultats de vote
    Route::resource('voting-results', VotingResultController::class);
});
