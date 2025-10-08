<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ElectionController;
use App\Http\Controllers\HierarchyController;
use App\Http\Controllers\VotingResultController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\RoleManagementController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\TrendRequestController;
use App\Http\Controllers\TrendRecordController;
use App\Http\Controllers\TrendNotificationController;

// Route de test
Route::get('/test', [TestController::class, 'index']);



// Page d'accueil avec redirection intelligente
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard.v2');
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

// Routes API pour les opérations CRUD (AJAX) - Avec authentification et permissions
Route::middleware(['auth'])->group(function () {
    // API pour les régions (admin seulement)
    Route::post('/api/regions', [HierarchyController::class, 'storeRegion'])->middleware('permission:create_entities');
    Route::put('/api/regions/{region}', [HierarchyController::class, 'updateRegion'])->middleware('permission:edit_entities');
    Route::delete('/api/regions/{region}', [HierarchyController::class, 'destroyRegion'])->middleware('permission:delete_entities');

    // API pour les départements (admin seulement)
    Route::post('/api/departments', [HierarchyController::class, 'storeDepartment'])->middleware('permission:create_entities');
    Route::put('/api/departments/{department}', [HierarchyController::class, 'updateDepartment'])->middleware('permission:edit_entities');
    Route::delete('/api/departments/{department}', [HierarchyController::class, 'destroyDepartment'])->middleware('permission:delete_entities');

    // API pour les communes (admin seulement)
    Route::post('/api/communes', [HierarchyController::class, 'storeCommune'])->middleware('permission:create_entities');
    Route::put('/api/communes/{commune}', [HierarchyController::class, 'updateCommune'])->middleware('permission:edit_entities');
    Route::delete('/api/communes/{commune}', [HierarchyController::class, 'destroyCommune'])->middleware('permission:delete_entities');

    // API pour les sous-préfectures (admin seulement)
    Route::post('/api/sous-prefectures', [HierarchyController::class, 'storeSousPrefecture'])->middleware('permission:create_entities');
    Route::put('/api/sous-prefectures/{sousPrefecture}', [HierarchyController::class, 'updateSousPrefecture'])->middleware('permission:edit_entities');
    Route::delete('/api/sous-prefectures/{sousPrefecture}', [HierarchyController::class, 'destroySousPrefecture'])->middleware('permission:delete_entities');

    // API pour les élections (admin seulement)
    Route::post('/api/elections', [ElectionController::class, 'store'])->middleware('permission:create_entities');
    Route::put('/api/elections/{election}', [ElectionController::class, 'update'])->middleware('permission:edit_entities');
    Route::delete('/api/elections/{election}', [ElectionController::class, 'destroy'])->middleware('permission:delete_entities');

    // API pour les lieux de vote (admin seulement)
    Route::get('/api/voting-places/{votingPlace}', [ElectionController::class, 'showVotingPlace'])->middleware('permission:view_assigned');
    Route::post('/api/voting-places', [ElectionController::class, 'storeVotingPlace'])->middleware('permission:create_entities');
    Route::put('/api/voting-places/{votingPlace}', [ElectionController::class, 'updateVotingPlace'])->middleware('permission:edit_entities');
    Route::delete('/api/voting-places/{votingPlace}', [ElectionController::class, 'destroyVotingPlace'])->middleware('permission:delete_entities');

    // API pour les bureaux de vote (admin seulement)
    Route::get('/api/voting-offices/{votingOffice}', [ElectionController::class, 'showVotingOffice'])->middleware('permission:view_assigned');
    Route::post('/api/voting-offices', [ElectionController::class, 'storeVotingOffice'])->middleware('permission:create_entities');
    Route::put('/api/voting-offices/{votingOffice}', [ElectionController::class, 'updateVotingOffice'])->middleware('permission:edit_entities');
    Route::delete('/api/voting-offices/{votingOffice}', [ElectionController::class, 'destroyVotingOffice'])->middleware('permission:delete_entities');

    // API pour les candidats (admin seulement)
    Route::get('/api/candidates/{candidate}', [ElectionController::class, 'showCandidate'])->middleware('permission:view_assigned');
    Route::post('/api/candidates', [ElectionController::class, 'storeCandidate'])->middleware('permission:create_entities');
    Route::put('/api/candidates/{candidate}', [ElectionController::class, 'updateCandidate'])->middleware('permission:edit_entities');
    Route::delete('/api/candidates/{candidate}', [ElectionController::class, 'destroyCandidate'])->middleware('permission:delete_entities');
            });

// Routes protégées par authentification
Route::middleware(['auth'])->group(function () {
    // Route principale - Tableau de bord
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Route Dashboard V2
    Route::get('/dashboard-v2', function () {
        return view('dashboard-v2');
    })->name('dashboard.v2');

    // Routes pour les élections
    Route::resource('elections', ElectionController::class)->middleware('permission:admin_only');
    
    // Route spéciale pour la vue d'ensemble de l'élection (accessible aux superviseurs)
    Route::get('/elections/{election}', [ElectionController::class, 'show'])->name('elections.show')->middleware('permission:view_assigned');
    
    // Routes de visualisation (accessibles aux superviseurs)
    Route::get('/elections/{election}/voting-places', [ElectionController::class, 'votingPlaces'])->name('elections.voting-places')->middleware('permission:view_assigned');
    Route::get('/elections/{election}/voting-offices', [ElectionController::class, 'votingOffices'])->name('elections.voting-offices')->middleware('permission:view_assigned');
    Route::get('/elections/{election}/candidates', [ElectionController::class, 'candidates'])->name('elections.candidates')->middleware('permission:view_assigned');
    
    // Routes de création (admin seulement)
    Route::get('/elections/{election}/voting-places/create', [ElectionController::class, 'createVotingPlace'])->name('elections.voting-places.create')->middleware('permission:create_entities');
    Route::post('/elections/{election}/voting-places', [ElectionController::class, 'storeVotingPlace'])->name('elections.voting-places.store')->middleware('permission:create_entities');
    Route::get('/elections/{election}/voting-places/{votingPlace}/voting-offices/create', [ElectionController::class, 'createVotingOffice'])->name('elections.voting-offices.create')->middleware('permission:create_entities');
    Route::post('/elections/{election}/voting-offices', [ElectionController::class, 'storeVotingOffice'])->name('elections.voting-offices.store')->middleware('permission:create_entities');
    Route::get('/elections/{election}/candidates/create', [ElectionController::class, 'createCandidate'])->name('elections.candidates.create')->middleware('permission:create_entities');
    Route::post('/elections/{election}/candidates', [ElectionController::class, 'storeCandidate'])->name('elections.candidates.store')->middleware('permission:create_entities');
    
    // Routes d'édition et suppression (admin seulement)
    Route::put('/elections/{election}/voting-places/{votingPlace}', [ElectionController::class, 'updateVotingPlace'])->name('elections.voting-places.update')->middleware('permission:edit_entities');
    Route::delete('/elections/{election}/voting-places/{votingPlace}', [ElectionController::class, 'destroyVotingPlace'])->name('elections.voting-places.destroy')->middleware('permission:delete_entities');
    Route::put('/elections/{election}/voting-offices/{votingOffice}', [ElectionController::class, 'updateVotingOffice'])->name('elections.voting-offices.update')->middleware('permission:edit_entities');
    Route::delete('/elections/{election}/voting-offices/{votingOffice}', [ElectionController::class, 'destroyVotingOffice'])->name('elections.voting-offices.destroy')->middleware('permission:delete_entities');
    Route::get('/elections/{election}/candidates/{candidate}/edit', [ElectionController::class, 'editCandidate'])->name('elections.candidates.edit')->middleware('permission:edit_entities');
    Route::put('/elections/{election}/candidates/{candidate}', [ElectionController::class, 'updateCandidate'])->name('elections.candidates.update')->middleware('permission:edit_entities');
    Route::delete('/elections/{election}/candidates/{candidate}', [ElectionController::class, 'destroyCandidate'])->name('elections.candidates.destroy')->middleware('permission:delete_entities');
    
    // Routes pour les résultats (superviseurs peuvent gérer)
    Route::get('/elections/{election}/results', [ElectionController::class, 'results'])->name('elections.results')->middleware('permission:view_assigned');
    Route::get('/elections/{election}/voting-places/{votingPlace}/results', [ElectionController::class, 'votingPlaceResults'])->name('elections.voting-place-results')->middleware('permission:manage_results');

    // Routes pour les pages d'erreur
    Route::get('/404', [App\Http\Controllers\ErrorController::class, 'notFound'])->name('errors.404');
    Route::get('/500', [App\Http\Controllers\ErrorController::class, 'serverError'])->name('errors.500');
    Route::get('/403', [App\Http\Controllers\ErrorController::class, 'forbidden'])->name('errors.403');
    Route::get('/419', [App\Http\Controllers\ErrorController::class, 'csrfMismatch'])->name('errors.419');
    Route::get('/429', [App\Http\Controllers\ErrorController::class, 'tooManyRequests'])->name('errors.429');

    // Routes pour la hiérarchie géographique (admin seulement)
    Route::prefix('hierarchy')->name('hierarchy.')->middleware('permission:admin_only')->group(function () {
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

    // API publiques pour les communes (admin seulement)
    Route::post('/api/communes-public', [HierarchyController::class, 'storeCommune'])->middleware('permission:create_entities');
    Route::put('/api/communes-public/{commune}', [HierarchyController::class, 'updateCommune'])->middleware('permission:edit_entities');

    // Routes pour les résultats de vote (superviseurs peuvent gérer)
    Route::get('/elections/{election}/results', [VotingResultController::class, 'index'])->name('elections.results')->middleware('permission:view_assigned');
    Route::get('/elections/{election}/voting-places/{votingPlace}/results', [VotingResultController::class, 'showVotingPlaceResults'])->name('elections.voting-place-results')->middleware('permission:manage_results');
    Route::get('/elections/{election}/voting-offices/{votingOffice}/results', [VotingResultController::class, 'showOfficeResults'])->name('elections.office-results')->middleware('permission:manage_results');
    Route::get('/elections/{election}/voting-offices/{votingOffice}/results/create', [VotingResultController::class, 'createOfficeResults'])->name('elections.create-office-results')->middleware('permission:manage_results');
    Route::post('/elections/{election}/voting-offices/{votingOffice}/results', [VotingResultController::class, 'storeOfficeResults'])->name('elections.store-office-results')->middleware('permission:manage_results');
    Route::delete('/elections/{election}/voting-offices/{votingOffice}/results/reset', [VotingResultController::class, 'resetOfficeResults'])->name('elections.reset-office-results')->middleware('permission:manage_results');
    Route::get('/elections/{election}/results/export/pdf', [VotingResultController::class, 'exportPdf'])->name('elections.results.export-pdf')->middleware('permission:view_assigned');
    Route::get('/elections/{election}/results/export/excel', [VotingResultController::class, 'exportExcel'])->name('elections.results.export-excel')->middleware('permission:view_assigned');

    // Routes pour les résultats de vote (superviseurs peuvent gérer)
    Route::resource('voting-results', VotingResultController::class)->middleware('permission:manage_results');

        // Routes pour les analytics et rapports
        Route::prefix('analytics')->name('analytics.')->group(function () {
            // Page de sélection d'élection
            Route::get('/', [AnalyticsController::class, 'selectElection'])->name('select');
            
            // Routes avec election_id
            Route::get('/dashboard/{election}', [AnalyticsController::class, 'dashboard'])->name('dashboard');
            Route::get('/regional/{election}', [AnalyticsController::class, 'regionalReports'])->name('regional');
            Route::get('/comparison/{election}', [AnalyticsController::class, 'electionComparison'])->name('comparison');
            Route::get('/predictions/{election}', [AnalyticsController::class, 'predictions'])->name('predictions');
            
            // API pour les données en temps réel
            Route::get('/api/realtime/{election}', [AnalyticsController::class, 'realtimeData'])->name('realtime');
            
            // API pour l'export des rapports
            Route::get('/api/export/{election}', [AnalyticsController::class, 'exportReport'])->name('export');
        });

        // Routes pour la gestion des rôles (admin seulement)
        Route::prefix('admin')->name('admin.')->middleware(['auth', 'permission:admin_only'])->group(function () {
            Route::get('/role-management', [RoleManagementController::class, 'index'])->name('role-management');
            Route::get('/assign-role', [RoleManagementController::class, 'create'])->name('assign-role');
            Route::post('/assign-role', [RoleManagementController::class, 'store'])->name('assign-role.store');
            Route::post('/user-roles/{id}/deactivate', [RoleManagementController::class, 'deactivate'])->name('user-roles.deactivate');
            Route::post('/user-roles/{id}/activate', [RoleManagementController::class, 'activate'])->name('user-roles.activate');
            Route::get('/api/geographic-entities', [RoleManagementController::class, 'getGeographicEntities'])->name('api.geographic-entities');
            
            // Routes pour la gestion des utilisateurs
            Route::resource('users', UserManagementController::class);
            
            // API routes for modals
            Route::get('/api/roles', function() {
                return response()->json(\App\Models\Role::active()->get());
            });
            Route::get('/api/elections', function() {
                return response()->json(\App\Models\Election::orderBy('created_at', 'desc')->get());
            });
            
            // API simple pour les dropdowns
            Route::get('/api/dropdowns/elections', [UserManagementController::class, 'getElectionsForDropdown']);
            Route::get('/api/dropdowns/roles', [UserManagementController::class, 'getRolesForDropdown']);
            
            // API routes for dynamic dropdowns
            Route::get('/api/elections/{election}/roles', [UserManagementController::class, 'getElectionRoles']);
            Route::get('/api/elections/{election}/geographic-types/{role}', [UserManagementController::class, 'getGeographicTypes']);
            Route::get('/api/elections/{election}/geographic-entities/{type}', [UserManagementController::class, 'getGeographicEntities']);
            Route::get('/api/elections/{election}/geographic-entities/{type}/{parent_id}', [UserManagementController::class, 'getChildGeographicEntities']);
        });

    // Routes pour les tendances - SYSTÈME SIMPLE
    Route::prefix('trends')->name('trends.')->group(function () {
        // Routes Admin
        Route::middleware('permission:admin_only')->group(function () {
            Route::get('/', [App\Http\Controllers\TrendController::class, 'index'])->name('admin.index');
            Route::get('/create', [App\Http\Controllers\TrendController::class, 'create'])->name('admin.create');
            Route::post('/', [App\Http\Controllers\TrendController::class, 'store'])->name('admin.store');
            Route::get('/analytics', [App\Http\Controllers\TrendController::class, 'analytics'])->name('admin.analytics');
            Route::get('/report', [App\Http\Controllers\TrendController::class, 'generateReport'])->name('admin.report');
            Route::get('/{trendRequest}', [App\Http\Controllers\TrendController::class, 'show'])->name('admin.show');
            Route::get('/{trendRequest}/history', [App\Http\Controllers\TrendController::class, 'showHistory'])->name('admin.history');
            Route::get('/record/{trendRecord}/history', [App\Http\Controllers\TrendController::class, 'showRecordHistory'])->name('admin.record-history');
            Route::post('/{trendRequest}/complete', [App\Http\Controllers\TrendController::class, 'complete'])->name('admin.complete');
        });
        
        // Routes Superviseurs
        Route::middleware('permission:view_assigned')->group(function () {
            Route::get('/supervisor/dashboard', [App\Http\Controllers\TrendController::class, 'supervisorDashboard'])->name('supervisor.dashboard');
            Route::get('/supervisor/record/{trendRequest}', [App\Http\Controllers\TrendController::class, 'createRecord'])->name('supervisor.create-record');
            Route::post('/supervisor/record/{trendRequest}', [App\Http\Controllers\TrendController::class, 'storeRecord'])->name('supervisor.store-record');
            Route::get('/supervisor/history', [App\Http\Controllers\TrendController::class, 'history'])->name('supervisor.history');
        });
    });

    // API pour les notifications temps réel
    Route::prefix('api/trends')->group(function () {
        Route::get('/notifications/unread', [App\Http\Controllers\TrendController::class, 'getUnreadNotifications']);
    });
});
