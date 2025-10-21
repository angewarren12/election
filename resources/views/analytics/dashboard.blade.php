@extends('layouts.dashboard-v2')

@section('title', 'Analytics - ' . $election->name)

@push('styles')
<style>
    .kpi-card {
        transition: all 0.3s ease;
    }
    .kpi-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
    .chart-container {
        position: relative;
        min-height: 350px;
    }
    .spinner {
        animation: spin 1s linear infinite;
    }
    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    .pulse {
        animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: .5; }
    }
</style>
@endpush

@section('content')
<!-- Header Section -->
<div class="mb-6">
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-600 shadow-2xl">
        <div class="absolute inset-0 bg-black opacity-10"></div>
        
        <div class="relative px-6 py-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                <div class="flex items-center mb-4 lg:mb-0">
                    <div class="w-16 h-16 bg-white bg-opacity-20 backdrop-blur-sm rounded-2xl flex items-center justify-center mr-4 shadow-lg">
                        <i class="fas fa-chart-line text-white text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-white mb-1">Analytics Dashboard</h1>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-vote-yea text-purple-200"></i>
                            <span class="text-purple-100 text-lg font-medium">{{ $election->name }}</span>
                            <span class="text-xs bg-white bg-opacity-20 px-2 py-1 rounded-full text-white">
                                {{ $election->electionType->name ?? 'Type non défini' }}
                            </span>
                        </div>
                    </div>
                </div>
                
                <!-- Actions -->
                <div class="flex flex-wrap gap-2">
                    <div class="relative">
                        <select id="electionSelector" 
                                class="px-4 py-2 bg-white bg-opacity-20 backdrop-blur-sm text-white rounded-xl border border-white border-opacity-30 focus:outline-none focus:ring-2 focus:ring-white focus:ring-opacity-50 appearance-none pr-10">
                            @foreach($elections as $elec)
                                <option value="{{ $elec->id }}" {{ $elec->id == $election->id ? 'selected' : '' }} class="text-gray-900">
                                    {{ $elec->name }}
                                </option>
                            @endforeach
                        </select>
                        <i class="fas fa-chevron-down absolute right-3 top-1/2 transform -translate-y-1/2 text-white pointer-events-none"></i>
                    </div>
                    
                    <button id="refreshBtn" 
                            class="group px-4 py-2 bg-white bg-opacity-20 hover:bg-opacity-30 backdrop-blur-sm text-white rounded-xl font-medium transition-all duration-300 flex items-center shadow-lg">
                        <i class="fas fa-sync-alt mr-2 group-hover:rotate-180 transition-transform duration-500"></i>
                        Actualiser
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Indicateur de refresh -->
<div id="refreshIndicator" class="mb-6 bg-white rounded-xl shadow-sm border border-gray-200 px-4 py-3 flex items-center justify-between">
    <div class="flex items-center space-x-3">
        <div id="autoRefreshStatus" class="flex items-center">
            <div class="w-2 h-2 bg-green-500 rounded-full mr-2 pulse"></div>
            <span class="text-sm text-gray-600">Auto-refresh activé</span>
        </div>
        <span class="text-gray-300">|</span>
        <div class="flex items-center text-sm text-gray-600">
            <i class="fas fa-clock mr-2 text-gray-400"></i>
            Dernier refresh: <span id="lastRefresh" class="ml-1 font-medium">--:--</span>
        </div>
        <span class="text-gray-300">|</span>
        <div class="flex items-center text-sm text-gray-600">
            <i class="fas fa-hourglass-half mr-2 text-gray-400"></i>
            Prochain dans: <span id="countdown" class="ml-1 font-medium">30s</span>
        </div>
    </div>
    <button id="toggleAutoRefresh" class="text-sm text-indigo-600 hover:text-indigo-700 font-medium">
        Désactiver
    </button>
</div>

<!-- KPIs Grid (6 cartes) -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-6" id="kpisContainer">
    <!-- KPI: Électeurs inscrits -->
    <div class="kpi-card bg-white rounded-xl shadow-sm border-l-4 border-blue-500 p-4">
        <div class="flex items-center justify-between mb-2">
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-users text-blue-600 text-xl"></i>
            </div>
            <div id="sparkline-registered" class="w-24 h-12"></div>
        </div>
        <div class="mt-3">
            <p class="text-sm font-medium text-gray-600">Électeurs inscrits</p>
            <p id="kpi-registered" class="text-3xl font-bold text-gray-900">--</p>
        </div>
    </div>

    <!-- KPI: Votants -->
    <div class="kpi-card bg-white rounded-xl shadow-sm border-l-4 border-green-500 p-4">
        <div class="flex items-center justify-between mb-2">
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-vote-yea text-green-600 text-xl"></i>
            </div>
            <div id="sparkline-voters" class="w-24 h-12"></div>
        </div>
        <div class="mt-3">
            <p class="text-sm font-medium text-gray-600">Votants</p>
            <p id="kpi-voters" class="text-3xl font-bold text-gray-900">--</p>
        </div>
    </div>

    <!-- KPI: Taux de participation -->
    <div class="kpi-card bg-white rounded-xl shadow-sm border-l-4 border-purple-500 p-4">
        <div class="flex items-center justify-between mb-2">
            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-chart-line text-purple-600 text-xl"></i>
            </div>
            <div id="sparkline-participation" class="w-24 h-12"></div>
        </div>
        <div class="mt-3">
            <p class="text-sm font-medium text-gray-600">Taux de participation</p>
            <p id="kpi-participation" class="text-3xl font-bold text-gray-900">--%</p>
        </div>
    </div>

    <!-- KPI: Suffrages exprimés -->
    <div class="kpi-card bg-white rounded-xl shadow-sm border-l-4 border-indigo-500 p-4">
        <div class="flex items-center justify-between mb-2">
            <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-check-circle text-indigo-600 text-xl"></i>
            </div>
        </div>
        <div class="mt-3">
            <p class="text-sm font-medium text-gray-600">Suffrages exprimés</p>
            <p id="kpi-valid" class="text-3xl font-bold text-gray-900">--</p>
        </div>
    </div>

    <!-- KPI: Bulletins blancs -->
    <div class="kpi-card bg-white rounded-xl shadow-sm border-l-4 border-yellow-500 p-4">
        <div class="flex items-center justify-between mb-2">
            <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-file-alt text-yellow-600 text-xl"></i>
            </div>
        </div>
        <div class="mt-3">
            <p class="text-sm font-medium text-gray-600">Bulletins blancs</p>
            <p id="kpi-blank" class="text-3xl font-bold text-gray-900">--</p>
        </div>
    </div>

    <!-- KPI: Bulletins nuls -->
    <div class="kpi-card bg-white rounded-xl shadow-sm border-l-4 border-red-500 p-4">
        <div class="flex items-center justify-between mb-2">
            <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-times-circle text-red-600 text-xl"></i>
            </div>
        </div>
        <div class="mt-3">
            <p class="text-sm font-medium text-gray-600">Bulletins nuls</p>
            <p id="kpi-invalid" class="text-3xl font-bold text-gray-900">--</p>
        </div>
    </div>
</div>

<!-- Graphiques principaux (2 colonnes) -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <!-- Graphique: Résultats par candidat -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-chart-bar text-indigo-600 mr-2"></i>
                Résultats par candidat
            </h3>
        </div>
        <div class="chart-container">
            <div id="candidateResultsChart"></div>
        </div>
    </div>

    <!-- Graphique: Participation par région -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-map-marked-alt text-green-600 mr-2"></i>
                Participation par région
            </h3>
        </div>
        <div class="chart-container">
            <div id="regionalParticipationChart"></div>
        </div>
    </div>
</div>

<!-- Graphique: Tendances temporelles (pleine largeur) -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
    <div class="flex items-center justify-between mb-4">
        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
            <i class="fas fa-chart-area text-purple-600 mr-2"></i>
            Évolution de la participation
        </h3>
    </div>
    <div class="chart-container">
        <div id="trendsChart"></div>
    </div>
</div>

<!-- Tableaux détaillés -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Top régions -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
            <i class="fas fa-trophy text-yellow-600 mr-2"></i>
            Top 5 Régions
        </h3>
        <div id="topRegionsTable" class="space-y-2">
            <!-- Sera rempli par JavaScript -->
        </div>
    </div>

    <!-- Statistiques additionnelles -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
            <i class="fas fa-info-circle text-blue-600 mr-2"></i>
            Statistiques générales
        </h3>
        <div id="additionalStats" class="space-y-3">
            <!-- Sera rempli par JavaScript -->
        </div>
    </div>
</div>

<!-- Loading overlay -->
<div id="loadingOverlay" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
    <div class="bg-white rounded-xl p-6 shadow-2xl">
        <div class="flex items-center space-x-3">
            <i class="fas fa-spinner spinner text-indigo-600 text-2xl"></i>
            <span class="text-gray-900 font-medium">Chargement des données...</span>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- ApexCharts CDN -->
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<!-- Script séparé qui sera créé dans la prochaine étape -->
<script>
    // Variables globales
    const electionId = {{ $election->id }};
    let autoRefreshEnabled = true;
    let refreshInterval = null;
    let countdownInterval = null;
    let countdownSeconds = 30;
    
    // Charts instances
    let candidateChart = null;
    let regionalChart = null;
    let trendsChart = null;
    let sparklines = {};
    
    // Le reste du code sera ajouté dans analytics-dashboard.js
</script>
<script src="{{ asset('js/analytics-dashboard.js') }}"></script>
@endpush

