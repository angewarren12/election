@extends('layouts.dashboard-v2')

@section('title', 'Génération de Rapports - ' . $election->name)

@push('styles')
<style>
    .report-card {
        transition: all 0.3s ease;
        cursor: pointer;
        position: relative;
    }
    .report-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
    .report-card.selected {
        border-color: #F2C811;
        box-shadow: 0 0 0 3px rgba(242, 200, 17, 0.3);
        background: linear-gradient(135deg, #FEF3C7 0%, #FDE68A 100%);
        transform: translateY(-2px);
    }
    .report-card.selected::before {
        content: '✓';
        position: absolute;
        top: 8px;
        right: 8px;
        background: #F2C811;
        color: white;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 12px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }
    .format-option {
        transition: all 0.2s ease;
        position: relative;
    }
    .format-option.selected {
        background: linear-gradient(135deg, #F2C811 0%, #F59E0B 100%);
        color: white;
        border-color: #F2C811;
        transform: translateY(-2px);
        box-shadow: 0 8px 25px -5px rgba(242, 200, 17, 0.4);
    }
    .format-option.selected::before {
        content: '✓';
        position: absolute;
        top: 8px;
        right: 8px;
        background: rgba(255,255,255,0.2);
        color: white;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 10px;
    }
    .filters-panel {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease;
    }
    .filters-panel.open {
        max-height: 1000px;
    }
    .spinner {
        animation: spin 1s linear infinite;
    }
    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    
    /* Styles pour les filtres modernes */
    .modern-select {
        position: relative;
        background: white;
        border: 2px solid #E5E7EB;
        border-radius: 12px;
        transition: all 0.3s ease;
        min-height: 48px;
        display: block;
        width: 100%;
    }
    .modern-select:hover {
        border-color: #F2C811 !important;
        box-shadow: 0 4px 12px rgba(242, 200, 17, 0.15) !important;
    }
    .modern-select:focus-within {
        border-color: #F2C811 !important;
        box-shadow: 0 0 0 3px rgba(242, 200, 17, 0.1) !important;
    }
    .modern-select select {
        width: 100% !important;
        padding: 12px 40px 12px 16px !important;
        border: none !important;
        background: transparent !important;
        font-size: 14px !important;
        color: #374151 !important;
        cursor: pointer !important;
        outline: none !important;
        min-height: 48px !important;
        appearance: none !important;
        -webkit-appearance: none !important;
        -moz-appearance: none !important;
        border-radius: 12px !important;
    }
    .modern-select::after {
        content: '▼' !important;
        position: absolute !important;
        right: 16px !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        color: #6B7280 !important;
        font-size: 12px !important;
        pointer-events: none !important;
        z-index: 1 !important;
    }
    .modern-select select:disabled {
        background: #f9fafb !important;
        color: #9ca3af !important;
        cursor: not-allowed !important;
    }
    .modern-select select:disabled::after {
        color: #d1d5db !important;
    }
    
    /* Forcer les styles sur les selects */
    select.modern-select {
        border: 2px solid #E5E7EB !important;
        border-radius: 12px !important;
        background: white !important;
        padding: 12px 40px 12px 16px !important;
        font-size: 14px !important;
        color: #374151 !important;
        min-height: 48px !important;
        appearance: none !important;
        -webkit-appearance: none !important;
        -moz-appearance: none !important;
    }
    select.modern-select:hover {
        border-color: #F2C811 !important;
        box-shadow: 0 4px 12px rgba(242, 200, 17, 0.15) !important;
    }
    select.modern-select:focus {
        border-color: #F2C811 !important;
        box-shadow: 0 0 0 3px rgba(242, 200, 17, 0.1) !important;
        outline: none !important;
    }
    
    /* Nouveaux styles pour les filtres refaits */
    .filter-section {
        position: relative;
    }
    
    .filter-card {
        background: white;
        border: 2px solid #f1f5f9;
        border-radius: 16px;
        padding: 20px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .filter-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #3b82f6, #8b5cf6, #6366f1);
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .filter-card:hover {
        border-color: #cbd5e1;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        transform: translateY(-2px);
    }
    
    .filter-card:hover::before {
        opacity: 1;
    }
    
    .filter-label-new {
        display: flex;
        align-items: center;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 12px;
        font-size: 14px;
    }
    
    .filter-select-new {
        width: 100%;
        padding: 14px 50px 14px 16px;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        background: white;
        font-size: 14px;
        color: #374151;
        transition: all 0.3s ease;
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        min-height: 52px;
    }
    
    .filter-select-new:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        outline: none;
    }
    
    .filter-select-new:disabled {
        background: #f8fafc;
        color: #94a3b8;
        cursor: not-allowed;
    }
    
    .filter-select-arrow {
        position: absolute;
        right: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: #64748b;
        pointer-events: none;
        z-index: 1;
    }
    
    .filter-input-new {
        width: 100%;
        padding: 14px 50px 14px 16px;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        background: white;
        font-size: 14px;
        color: #374151;
        transition: all 0.3s ease;
        min-height: 52px;
    }
    
    .filter-input-new:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        outline: none;
    }
    
    .filter-input-icon {
        position: absolute;
        right: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: #64748b;
        pointer-events: none;
    }
    
    .filter-help {
        margin-top: 8px;
        font-size: 12px;
        color: #64748b;
        font-style: italic;
    }
    
    /* Animation pour le toggle */
    #toggleIcon.rotated {
        transform: rotate(180deg);
    }
    
    /* Styles pour les filtres masqués */
    .filters-panel {
        display: none;
        animation: slideDown 0.3s ease;
    }
    
    .filters-panel.show {
        display: block;
    }
    
    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .modern-input {
        position: relative;
        background: white;
        border: 2px solid #E5E7EB;
        border-radius: 12px;
        transition: all 0.3s ease;
    }
    .modern-input:hover {
        border-color: #F2C811;
        box-shadow: 0 4px 12px rgba(242, 200, 17, 0.15);
    }
    .modern-input:focus-within {
        border-color: #F2C811;
        box-shadow: 0 0 0 3px rgba(242, 200, 17, 0.1);
    }
    .modern-input input {
        width: 100%;
        padding: 12px 16px;
        border: none;
        background: transparent;
        font-size: 14px;
        color: #374151;
        outline: none;
    }
    
    .filter-label {
        display: block;
        font-weight: 600;
        color: #374151;
        margin-bottom: 8px;
        font-size: 14px;
    }
    
    .filter-group {
        background: #F9FAFB;
        border: 1px solid #E5E7EB;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 16px;
    }
    
    .filter-group-title {
        font-weight: 700;
        color: #1F2937;
        margin-bottom: 16px;
        font-size: 16px;
        display: flex;
        align-items: center;
    }
    .filter-group-title i {
        margin-right: 8px;
        color: #F2C811;
    }
</style>
@endpush

@section('content')
<!-- Header Section -->
<div class="mb-6">
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-yellow-500 via-orange-500 to-red-500 shadow-2xl">
        <div class="absolute inset-0 bg-black opacity-10"></div>
        
        <div class="relative px-6 py-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                <div class="flex items-center mb-4 lg:mb-0">
                    <div class="w-16 h-16 bg-white bg-opacity-20 backdrop-blur-sm rounded-2xl flex items-center justify-center mr-4 shadow-lg">
                        <i class="fas fa-file-alt text-white text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-white mb-1">Génération de Rapports</h1>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-vote-yea text-orange-200"></i>
                            <span class="text-orange-100 text-lg font-medium">{{ $election->name }}</span>
                            <span class="text-xs bg-white bg-opacity-20 px-2 py-1 rounded-full text-white">
                                {{ $election->electionType->name ?? 'Type non défini' }}
                            </span>
                        </div>
                    </div>
                </div>
                
                <!-- Actions -->
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('elections.show', $election) }}" 
                       class="group px-4 py-2 bg-white bg-opacity-20 hover:bg-opacity-30 backdrop-blur-sm text-white rounded-xl font-medium transition-all duration-300 flex items-center shadow-lg">
                        <i class="fas fa-arrow-left mr-2 group-hover:-translate-x-1 transition-transform"></i>
                        Retour à l'élection
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Résumé de sélection -->
<div id="selectionSummary" class="mb-6 hidden">
    <div class="bg-gradient-to-r from-yellow-50 to-orange-50 border border-yellow-200 rounded-xl p-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <div class="w-10 h-10 bg-yellow-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-check-circle text-yellow-600"></i>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900">Sélection actuelle</h3>
                    <p class="text-sm text-gray-600">
                        <span id="selectedTypeText">Aucun type sélectionné</span> • 
                        <span id="selectedFormatText">Aucun format sélectionné</span>
                    </p>
                </div>
            </div>
            <button id="clearSelection" class="text-sm text-gray-500 hover:text-gray-700">
                <i class="fas fa-times mr-1"></i>
                Effacer
            </button>
        </div>
    </div>
</div>

<!-- Sélection du type de rapport -->
<div class="mb-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
        <i class="fas fa-chart-pie text-yellow-600 mr-3"></i>
        Choisir le type de rapport
    </h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4" id="reportTypesGrid">
        <!-- Rapport Synthèse -->
        <div class="report-card bg-white rounded-xl shadow-sm border-2 border-gray-200 p-6 cursor-pointer" data-type="synthesis">
            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                    <i class="fas fa-chart-pie text-white text-2xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Synthèse Globale</h3>
                <p class="text-sm text-gray-600 mb-3">Vue d'ensemble complète de l'élection avec KPIs et graphiques</p>
                <div class="flex items-center justify-center">
                    <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded-full">Recommandé</span>
                </div>
            </div>
        </div>

        <!-- Rapport Détaillé -->
        <div class="report-card bg-white rounded-xl shadow-sm border-2 border-gray-200 p-6 cursor-pointer" data-type="detailed">
            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                    <i class="fas fa-list-alt text-white text-2xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Détaillé par Bureau</h3>
                <p class="text-sm text-gray-600 mb-3">Liste complète de tous les bureaux avec résultats détaillés</p>
            </div>
        </div>

        <!-- Rapport Géographique -->
        <div class="report-card bg-white rounded-xl shadow-sm border-2 border-gray-200 p-6 cursor-pointer" data-type="geographic">
            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                    <i class="fas fa-map-marked-alt text-white text-2xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Géographique</h3>
                <p class="text-sm text-gray-600 mb-3">Analyse par région, département et commune</p>
            </div>
        </div>

        <!-- Rapport Comparatif -->
        <div class="report-card bg-white rounded-xl shadow-sm border-2 border-gray-200 p-6 cursor-pointer" data-type="comparative">
            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                    <i class="fas fa-balance-scale text-white text-2xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Comparatif Candidats</h3>
                <p class="text-sm text-gray-600 mb-3">Performance de chaque candidat par zone</p>
            </div>
        </div>

        <!-- Rapport Participation -->
        <div class="report-card bg-white rounded-xl shadow-sm border-2 border-gray-200 p-6 cursor-pointer" data-type="participation">
            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                    <i class="fas fa-chart-line text-white text-2xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Participation</h3>
                <p class="text-sm text-gray-600 mb-3">Analyse détaillée de la participation électorale</p>
            </div>
        </div>

        <!-- Rapport Anomalies -->
        <div class="report-card bg-white rounded-xl shadow-sm border-2 border-gray-200 p-6 cursor-pointer" data-type="anomalies">
            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-to-br from-red-500 to-red-600 rounded-xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                    <i class="fas fa-exclamation-triangle text-white text-2xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Anomalies</h3>
                <p class="text-sm text-gray-600 mb-3">Audit et détection d'incohérences</p>
            </div>
        </div>

        <!-- Rapport Exécutif -->
        <div class="report-card bg-white rounded-xl shadow-sm border-2 border-gray-200 p-6 cursor-pointer" data-type="executive">
            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                    <i class="fas fa-crown text-white text-2xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Exécutif</h3>
                <p class="text-sm text-gray-600 mb-3">Résumé ultra-compact pour décideurs (1 page)</p>
            </div>
        </div>
    </div>
</div>

<!-- Panneau de filtres refait -->
<div class="mb-8">
    <div class="bg-gradient-to-br from-white to-gray-50 rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
        <!-- Header avec gradient -->
        <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-600 px-8 py-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center mr-4">
                        <i class="fas fa-filter text-white text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-white">Filtres Avancés</h3>
                        <p class="text-blue-100 text-sm">Personnalisez votre rapport avec des filtres précis</p>
                    </div>
                </div>
                <button id="toggleFilters" class="bg-white/20 hover:bg-white/30 text-white px-4 py-2 rounded-xl transition-all duration-200 flex items-center">
                    <i class="fas fa-chevron-down mr-2 transform transition-transform duration-200" id="toggleIcon"></i>
                    <span class="font-medium">Ouvrir</span>
                </button>
            </div>
        </div>
        
        <div class="filters-panel px-8 py-8" id="filtersPanel">
            <!-- Filtres géographiques -->
            <div class="filter-section mb-8">
                <div class="flex items-center mb-6">
                    <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center mr-4">
                        <i class="fas fa-map-marker-alt text-white"></i>
                    </div>
                    <div>
                        <h4 class="text-lg font-semibold text-gray-900">Zone Géographique</h4>
                        <p class="text-sm text-gray-600">Sélectionnez les zones d'intérêt</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Régions -->
                    <div class="filter-card">
                        <label class="filter-label-new">
                            <i class="fas fa-globe-africa text-blue-600 mr-2"></i>
                            Régions
                        </label>
                        <div class="relative">
                            <select id="regionFilter" class="filter-select-new" multiple>
                                <option value="">Toutes les régions</option>
                                @foreach($regions as $region)
                                    <option value="{{ $region->id }}">{{ $region->name }}</option>
                                @endforeach
                            </select>
                            <div class="filter-select-arrow">
                                <i class="fas fa-chevron-down"></i>
                            </div>
                        </div>
                        <div class="filter-help">Sélectionnez une ou plusieurs régions</div>
                    </div>

                    <!-- Départements -->
                    <div class="filter-card">
                        <label class="filter-label-new">
                            <i class="fas fa-building text-purple-600 mr-2"></i>
                            Départements
                        </label>
                        <div class="relative">
                            <select id="departmentFilter" class="filter-select-new" multiple disabled>
                                <option value="">Tous les départements</option>
                            </select>
                            <div class="filter-select-arrow">
                                <i class="fas fa-chevron-down"></i>
                            </div>
                        </div>
                        <div class="filter-help">Dépend de la sélection des régions</div>
                    </div>

                    <!-- Communes -->
                    <div class="filter-card">
                        <label class="filter-label-new">
                            <i class="fas fa-home text-orange-600 mr-2"></i>
                            Communes
                        </label>
                        <div class="relative">
                            <select id="communeFilter" class="filter-select-new" multiple disabled>
                                <option value="">Toutes les communes</option>
                            </select>
                            <div class="filter-select-arrow">
                                <i class="fas fa-chevron-down"></i>
                            </div>
                        </div>
                        <div class="filter-help">Dépend de la sélection des départements</div>
                    </div>
                </div>
            </div>

            <!-- Filtres candidats -->
            <div class="filter-section mb-8">
                <div class="flex items-center mb-6">
                    <div class="w-10 h-10 bg-gradient-to-br from-pink-500 to-rose-600 rounded-xl flex items-center justify-center mr-4">
                        <i class="fas fa-users text-white"></i>
                    </div>
                    <div>
                        <h4 class="text-lg font-semibold text-gray-900">Candidats</h4>
                        <p class="text-sm text-gray-600">Filtrez par candidats spécifiques</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div class="filter-card">
                        <label class="filter-label-new">
                            <i class="fas fa-user-tie text-indigo-600 mr-2"></i>
                            Liste des Candidats
                        </label>
                        <div class="relative">
                            <select id="candidateFilter" class="filter-select-new" multiple>
                                <option value="">Tous les candidats</option>
                                @foreach($candidates as $candidate)
                                    <option value="{{ $candidate->id }}">{{ $candidate->first_name }} {{ $candidate->last_name }}</option>
                                @endforeach
                            </select>
                            <div class="filter-select-arrow">
                                <i class="fas fa-chevron-down"></i>
                            </div>
                        </div>
                        <div class="filter-help">Sélectionnez un ou plusieurs candidats</div>
                    </div>
                    
                    <!-- Statistiques des candidats -->
                    <div class="filter-card bg-gradient-to-br from-blue-50 to-indigo-50 border-blue-200">
                        <div class="flex items-center mb-3">
                            <i class="fas fa-chart-pie text-blue-600 mr-2"></i>
                            <span class="font-medium text-gray-900">Statistiques</span>
                        </div>
                        <div class="space-y-2">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Total candidats:</span>
                                <span class="font-semibold text-blue-600">{{ $candidates->count() }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Sélectionnés:</span>
                                <span class="font-semibold text-green-600" id="selectedCandidatesCount">0</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filtres temporels -->
            <div class="filter-section mb-8">
                <div class="flex items-center mb-6">
                    <div class="w-10 h-10 bg-gradient-to-br from-yellow-500 to-orange-600 rounded-xl flex items-center justify-center mr-4">
                        <i class="fas fa-calendar-alt text-white"></i>
                    </div>
                    <div>
                        <h4 class="text-lg font-semibold text-gray-900">Période</h4>
                        <p class="text-sm text-gray-600">Définissez la période d'analyse</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div class="filter-card">
                        <label class="filter-label-new">
                            <i class="fas fa-calendar-plus text-green-600 mr-2"></i>
                            Date de début
                        </label>
                        <div class="relative">
                            <input type="date" id="startDateFilter" class="filter-input-new">
                            <div class="filter-input-icon">
                                <i class="fas fa-calendar"></i>
                            </div>
                        </div>
                        <div class="filter-help">Date de début de la période</div>
                    </div>
                    
                    <div class="filter-card">
                        <label class="filter-label-new">
                            <i class="fas fa-calendar-minus text-red-600 mr-2"></i>
                            Date de fin
                        </label>
                        <div class="relative">
                            <input type="date" id="endDateFilter" class="filter-input-new">
                            <div class="filter-input-icon">
                                <i class="fas fa-calendar"></i>
                            </div>
                        </div>
                        <div class="filter-help">Date de fin de la période</div>
                    </div>
                </div>
            </div>

            <!-- Actions et informations -->
            <div class="bg-gradient-to-r from-gray-50 to-blue-50 rounded-xl p-6 border border-gray-200">
                <div class="flex flex-col lg:flex-row items-center justify-between gap-4">
                    <div class="flex items-center text-sm text-gray-600">
                        <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-info-circle text-blue-600"></i>
                        </div>
                        <span>Les filtres sont optionnels. Laissez vide pour inclure toutes les données disponibles.</span>
                    </div>
                    
                    <div class="flex gap-3">
                        <button id="resetFilters" class="px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl transition-all duration-200 flex items-center font-medium">
                            <i class="fas fa-undo mr-2"></i>
                            Réinitialiser
                        </button>
                        <button id="applyFilters" class="px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white rounded-xl transition-all duration-200 flex items-center font-medium shadow-lg">
                            <i class="fas fa-check mr-2"></i>
                            Appliquer les filtres
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Sélection du format -->
<div class="mb-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
        <i class="fas fa-download text-green-600 mr-3"></i>
        Choisir le format d'export
    </h2>
    
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4" id="formatSelector">
        <div class="format-option bg-white rounded-xl shadow-sm border-2 border-gray-200 p-4 cursor-pointer text-center" data-format="pdf">
            <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-file-pdf text-red-600 text-xl"></i>
            </div>
            <h3 class="font-semibold text-gray-900">PDF</h3>
            <p class="text-xs text-gray-600">Mise en page pro</p>
        </div>

        <div class="format-option bg-white rounded-xl shadow-sm border-2 border-gray-200 p-4 cursor-pointer text-center" data-format="excel">
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-file-excel text-green-600 text-xl"></i>
            </div>
            <h3 class="font-semibold text-gray-900">Excel</h3>
            <p class="text-xs text-gray-600">Feuilles multiples</p>
        </div>

        <div class="format-option bg-white rounded-xl shadow-sm border-2 border-gray-200 p-4 cursor-pointer text-center" data-format="csv">
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-file-csv text-blue-600 text-xl"></i>
            </div>
            <h3 class="font-semibold text-gray-900">CSV</h3>
            <p class="text-xs text-gray-600">Import facile</p>
        </div>

        <div class="format-option bg-white rounded-xl shadow-sm border-2 border-gray-200 p-4 cursor-pointer text-center" data-format="word">
            <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-file-word text-indigo-600 text-xl"></i>
            </div>
            <h3 class="font-semibold text-gray-900">Word</h3>
            <p class="text-xs text-gray-600">Document éditable</p>
        </div>
    </div>
</div>

<!-- Bouton de génération -->
<div class="mb-8 text-center">
    <button id="generateReportBtn" 
            class="px-8 py-4 bg-gradient-to-r from-yellow-500 to-orange-500 hover:from-yellow-600 hover:to-orange-600 text-white font-bold text-lg rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none"
            disabled>
        <i class="fas fa-magic mr-2"></i>
        Générer le rapport
    </button>
    
    <p class="text-sm text-gray-600 mt-2">
        Sélectionnez un type de rapport et un format pour commencer
    </p>
</div>

<!-- Historique des rapports -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
            <i class="fas fa-history text-purple-600 mr-2"></i>
            Historique des rapports générés
        </h3>
    </div>
    
    <div class="p-6">
        @if($reports->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Format</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Taille</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($reports as $report)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ $report->type_name }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ strtoupper($report->format) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $report->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $report->formatted_file_size }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($report->status === 'completed')
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                            Terminé
                                        </span>
                                    @elseif($report->status === 'pending')
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                            En cours
                                        </span>
                                    @else
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                            Échec
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    @if($report->isReady())
                                        <a href="{{ $report->getDownloadUrl() }}" 
                                           class="text-blue-600 hover:text-blue-900 mr-3">
                                            <i class="fas fa-download"></i>
                                        </a>
                                        <button onclick="deleteReport({{ $report->id }})" 
                                                class="text-red-600 hover:text-red-900">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-8">
                <i class="fas fa-file-alt text-gray-400 text-4xl mb-4"></i>
                <p class="text-gray-600">Aucun rapport généré pour cette élection</p>
            </div>
        @endif
    </div>
</div>

<!-- Loading overlay -->
<div id="loadingOverlay" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
    <div class="bg-white rounded-xl p-6 shadow-2xl">
        <div class="flex items-center space-x-3">
            <i class="fas fa-spinner spinner text-yellow-600 text-2xl"></i>
            <span class="text-gray-900 font-medium">Génération du rapport en cours...</span>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Variables globales
    const electionId = {{ $election->id }};
    let selectedReportType = null;
    let selectedFormat = null;
    
    // Initialisation
    document.addEventListener('DOMContentLoaded', function() {
        initializeReportGenerator();
    });
    
    function initializeReportGenerator() {
        // Event listeners pour les cartes de types de rapports
        document.querySelectorAll('.report-card').forEach(card => {
            card.addEventListener('click', function() {
                selectReportType(this.dataset.type);
            });
        });
        
        // Event listeners pour les formats
        document.querySelectorAll('.format-option').forEach(option => {
            option.addEventListener('click', function() {
                selectFormat(this.dataset.format);
            });
        });
        
        // Event listeners pour les filtres
        document.getElementById('toggleFilters').addEventListener('click', toggleFilters);
        document.getElementById('resetFilters').addEventListener('click', resetFilters);
        
        // Event listener pour le bouton de génération
        document.getElementById('generateReportBtn').addEventListener('click', generateReport);
        
        // Event listeners pour les filtres géographiques
        document.getElementById('regionFilter').addEventListener('change', updateDepartmentFilter);
        document.getElementById('departmentFilter').addEventListener('change', updateCommuneFilter);
        
        // Event listener pour effacer la sélection
        document.getElementById('clearSelection').addEventListener('click', clearSelection);
    }
    
    function updateSelectionSummary() {
        const summary = document.getElementById('selectionSummary');
        const typeText = document.getElementById('selectedTypeText');
        const formatText = document.getElementById('selectedFormatText');
        
        if (selectedReportType || selectedFormat) {
            summary.classList.remove('hidden');
            
            // Mettre à jour les textes
            const typeNames = {
                'synthesis': 'Synthèse Globale',
                'detailed': 'Détaillé par Bureau',
                'geographic': 'Géographique',
                'comparative': 'Comparatif Candidats',
                'participation': 'Participation',
                'anomalies': 'Anomalies',
                'executive': 'Exécutif'
            };
            
            typeText.textContent = selectedReportType ? typeNames[selectedReportType] : 'Aucun type sélectionné';
            formatText.textContent = selectedFormat ? selectedFormat.toUpperCase() : 'Aucun format sélectionné';
        } else {
            summary.classList.add('hidden');
        }
    }
    
    function clearSelection() {
        // Désélectionner tous les types
        document.querySelectorAll('.report-card').forEach(card => {
            card.classList.remove('selected');
        });
        
        // Désélectionner tous les formats
        document.querySelectorAll('.format-option').forEach(option => {
            option.classList.remove('selected');
        });
        
        selectedReportType = null;
        selectedFormat = null;
        
        updateSelectionSummary();
        updateGenerateButton();
    }
    
    function selectReportType(type) {
        // Désélectionner toutes les cartes
        document.querySelectorAll('.report-card').forEach(card => {
            card.classList.remove('selected');
        });
        
        // Sélectionner la carte cliquée
        document.querySelector(`[data-type="${type}"]`).classList.add('selected');
        
        selectedReportType = type;
        updateSelectionSummary();
        updateGenerateButton();
    }
    
    function selectFormat(format) {
        // Désélectionner tous les formats
        document.querySelectorAll('.format-option').forEach(option => {
            option.classList.remove('selected');
        });
        
        // Sélectionner le format cliqué
        document.querySelector(`[data-format="${format}"]`).classList.add('selected');
        
        selectedFormat = format;
        updateSelectionSummary();
        updateGenerateButton();
    }
    
    function updateGenerateButton() {
        const btn = document.getElementById('generateReportBtn');
        const text = document.querySelector('#generateReportBtn + p');
        
        if (selectedReportType && selectedFormat) {
            btn.disabled = false;
            btn.classList.remove('opacity-50', 'cursor-not-allowed');
            btn.classList.add('hover:shadow-xl', 'hover:-translate-y-1');
            
            const typeNames = {
                'synthesis': 'Synthèse Globale',
                'detailed': 'Détaillé par Bureau',
                'geographic': 'Géographique',
                'comparative': 'Comparatif Candidats',
                'participation': 'Participation',
                'anomalies': 'Anomalies',
                'executive': 'Exécutif'
            };
            
            text.textContent = `Prêt à générer le rapport "${typeNames[selectedReportType]}" en ${selectedFormat.toUpperCase()}`;
        } else {
            btn.disabled = true;
            btn.classList.add('opacity-50', 'cursor-not-allowed');
            btn.classList.remove('hover:shadow-xl', 'hover:-translate-y-1');
            text.textContent = 'Sélectionnez un type de rapport et un format pour commencer';
        }
    }
    
    function toggleFilters() {
        const panel = document.getElementById('filtersPanel');
        const btn = document.getElementById('toggleFilters');
        const icon = btn.querySelector('i');
        
        panel.classList.toggle('open');
        
        if (panel.classList.contains('open')) {
            btn.innerHTML = '<i class="fas fa-chevron-up mr-1"></i>Fermer les filtres';
        } else {
            btn.innerHTML = '<i class="fas fa-chevron-down mr-1"></i>Ouvrir les filtres';
        }
    }
    
    function resetFilters() {
        document.getElementById('regionFilter').value = '';
        document.getElementById('departmentFilter').value = '';
        document.getElementById('communeFilter').value = '';
        document.getElementById('candidateFilter').value = '';
        document.getElementById('startDateFilter').value = '';
        document.getElementById('endDateFilter').value = '';
        
        // Réinitialiser les dépendances
        updateDepartmentFilter();
        updateCommuneFilter();
    }
    
    async function updateDepartmentFilter() {
        const regionIds = Array.from(document.getElementById('regionFilter').selectedOptions).map(option => option.value).filter(Boolean);
        const departmentSelect = document.getElementById('departmentFilter');
        
        if (regionIds.length === 0) {
            departmentSelect.disabled = true;
            departmentSelect.innerHTML = '<option value="">Tous les départements</option>';
            updateCommuneFilter();
            return;
        }
        
        try {
            // Charger les départements pour les régions sélectionnées
            const response = await fetch(`/api/departments?region_ids=${regionIds.join(',')}`, {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            });
            
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }
            
            const departments = await response.json();
            
            departmentSelect.innerHTML = '<option value="">Tous les départements</option>';
            if (Array.isArray(departments)) {
                departments.forEach(dept => {
                    departmentSelect.innerHTML += `<option value="${dept.id}">${dept.name}</option>`;
                });
            }
            
            departmentSelect.disabled = false;
            updateCommuneFilter();
        } catch (error) {
            console.error('Erreur lors du chargement des départements:', error);
            departmentSelect.disabled = true;
            departmentSelect.innerHTML = '<option value="">Erreur de chargement</option>';
        }
    }
    
    async function updateCommuneFilter() {
        const departmentIds = Array.from(document.getElementById('departmentFilter').selectedOptions).map(option => option.value).filter(Boolean);
        const communeSelect = document.getElementById('communeFilter');
        
        if (departmentIds.length === 0) {
            communeSelect.disabled = true;
            communeSelect.innerHTML = '<option value="">Toutes les communes</option>';
            return;
        }
        
        try {
            // Charger les communes pour les départements sélectionnés
            const response = await fetch(`/api/communes?department_ids=${departmentIds.join(',')}`, {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            });
            
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }
            
            const communes = await response.json();
            
            communeSelect.innerHTML = '<option value="">Toutes les communes</option>';
            if (Array.isArray(communes)) {
                communes.forEach(commune => {
                    communeSelect.innerHTML += `<option value="${commune.id}">${commune.name}</option>`;
                });
            }
            
            communeSelect.disabled = false;
        } catch (error) {
            console.error('Erreur lors du chargement des communes:', error);
            communeSelect.disabled = true;
            communeSelect.innerHTML = '<option value="">Erreur de chargement</option>';
        }
    }
    
    async function generateReport() {
        if (!selectedReportType || !selectedFormat) {
            return;
        }
        
        try {
            showLoading();
            
            // Collecter les filtres
            const filters = {
                region_id: Array.from(document.getElementById('regionFilter').selectedOptions).map(option => option.value).filter(Boolean),
                department_id: Array.from(document.getElementById('departmentFilter').selectedOptions).map(option => option.value).filter(Boolean),
                commune_id: Array.from(document.getElementById('communeFilter').selectedOptions).map(option => option.value).filter(Boolean),
                candidate_id: Array.from(document.getElementById('candidateFilter').selectedOptions).map(option => option.value).filter(Boolean),
                start_date: document.getElementById('startDateFilter').value,
                end_date: document.getElementById('endDateFilter').value,
            };
            
            // Appel API
            const response = await fetch(`/reports/generate/${electionId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                },
                body: JSON.stringify({
                    type: selectedReportType,
                    format: selectedFormat,
                    filters: filters,
                }),
            });
            
            const data = await response.json();
            
            if (data.success) {
                // Télécharger automatiquement le fichier
                window.location.href = data.download_url;
                
                // Recharger la page pour mettre à jour l'historique
                setTimeout(() => {
                    location.reload();
                }, 2000);
            } else {
                alert('Erreur: ' + data.message);
            }
            
        } catch (error) {
            console.error('Erreur:', error);
            alert('Erreur lors de la génération du rapport');
        } finally {
            hideLoading();
        }
    }
    
    function deleteReport(reportId) {
        if (confirm('Êtes-vous sûr de vouloir supprimer ce rapport ?')) {
            fetch(`/reports/${reportId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                },
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Erreur: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                alert('Erreur lors de la suppression');
            });
        }
    }
    
    function showLoading() {
        document.getElementById('loadingOverlay').classList.remove('hidden');
    }
    
    function hideLoading() {
        document.getElementById('loadingOverlay').classList.add('hidden');
    }
</script>
@endpush
