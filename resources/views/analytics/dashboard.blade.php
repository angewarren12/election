@extends('layouts.dashboard-v2')

@section('title', 'Analytics Dashboard - ' . $election->name)

@section('content')
<!-- En-tête avec gradient moderne -->
<div class="mb-8">
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-purple-600 via-indigo-600 to-blue-600 shadow-2xl">
        <!-- Pattern décoratif -->
        <div class="absolute inset-0 bg-black opacity-10">
            <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,<svg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"><g fill="none" fill-rule="evenodd"><g fill="%23ffffff" fill-opacity="0.1"><circle cx="30" cy="30" r="2"/></g></svg>');"></div>
        </div>
        
        <div class="relative px-8 py-8">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                <div class="flex items-center mb-6 lg:mb-0">
                    <div class="w-20 h-20 bg-white bg-opacity-20 backdrop-blur-sm rounded-3xl flex items-center justify-center mr-6 shadow-lg">
                        <i class="fas fa-chart-line text-white text-3xl"></i>
                    </div>
                    <div>
                        <h1 class="text-4xl font-bold text-white mb-3 tracking-tight">Analytics Dashboard</h1>
                        <div class="flex items-center space-x-4">
                            <div class="flex items-center">
                                <i class="fas fa-vote-yea text-purple-200 mr-2"></i>
                                <span class="text-purple-100 text-lg font-medium">{{ $election->name }}</span>
                            </div>
                            <div class="w-1 h-1 bg-purple-300 rounded-full"></div>
                            <span class="text-purple-200">{{ $election->electionType->name ?? 'Type non défini' }}</span>
                        </div>
                        @if($election->start_date)
                        <div class="mt-3 flex items-center text-purple-200">
                            <i class="fas fa-calendar-alt mr-2"></i>
                            <span class="text-sm">
                                {{ \Carbon\Carbon::parse($election->start_date)->format('d/m/Y') }}
                                @if($election->end_date)
                                    - {{ \Carbon\Carbon::parse($election->end_date)->format('d/m/Y') }}
                                @endif
                            </span>
                        </div>
                        @endif
                    </div>
                </div>
                
                <!-- Actions avec design moderne -->
                <div class="flex flex-wrap gap-3">
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('analytics.select') }}" 
                           class="group px-5 py-3 bg-white bg-opacity-20 hover:bg-opacity-30 backdrop-blur-sm text-white rounded-xl font-medium transition-all duration-300 flex items-center shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                            <i class="fas fa-arrow-left mr-2 group-hover:-translate-x-1 transition-transform"></i>
                            Changer d'Élection
                        </a>
                    @else
                        <a href="{{ route('dashboard.v2') }}" 
                           class="group px-5 py-3 bg-white bg-opacity-20 hover:bg-opacity-30 backdrop-blur-sm text-white rounded-xl font-medium transition-all duration-300 flex items-center shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                            <i class="fas fa-arrow-left mr-2 group-hover:-translate-x-1 transition-transform"></i>
                            Retour au Dashboard
                        </a>
                    @endif
                    <a href="{{ route('analytics.regional', $election) }}" 
                       class="group px-5 py-3 bg-white bg-opacity-20 hover:bg-opacity-30 backdrop-blur-sm text-white rounded-xl font-medium transition-all duration-300 flex items-center shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        <i class="fas fa-map-marked-alt mr-2 group-hover:scale-110 transition-transform"></i>
                        Rapports Régionaux
                    </a>
                    <a href="{{ route('analytics.comparison', $election) }}" 
                       class="group px-5 py-3 bg-white bg-opacity-20 hover:bg-opacity-30 backdrop-blur-sm text-white rounded-xl font-medium transition-all duration-300 flex items-center shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        <i class="fas fa-balance-scale mr-2 group-hover:scale-110 transition-transform"></i>
                        Comparaisons
                    </a>
                    <a href="{{ route('analytics.predictions', $election) }}" 
                       class="group px-5 py-3 bg-white text-purple-600 hover:bg-purple-50 rounded-xl font-medium transition-all duration-300 flex items-center shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        <i class="fas fa-crystal-ball mr-2 group-hover:rotate-12 transition-transform"></i>
                        Prédictions
                    </a>
                    
                    @if(auth()->user()->isAdmin())
                    <!-- Bouton de filtrage -->
                    <button onclick="toggleFilters()" 
                            class="group px-5 py-3 bg-white bg-opacity-20 hover:bg-opacity-30 backdrop-blur-sm text-white rounded-xl font-medium transition-all duration-300 flex items-center shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        <i class="fas fa-filter mr-2 group-hover:scale-110 transition-transform"></i>
                        Filtres
                    </button>
                    
                    <!-- Bouton d'export -->
                    <button onclick="exportDashboard()" 
                            class="group px-5 py-3 bg-white bg-opacity-20 hover:bg-opacity-30 backdrop-blur-sm text-white rounded-xl font-medium transition-all duration-300 flex items-center shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        <i class="fas fa-download mr-2 group-hover:scale-110 transition-transform"></i>
                        Exporter
                    </button>
                    @else
                    <!-- Bouton de filtrage pour superviseurs -->
                    <button onclick="toggleFilters()" 
                            class="group px-5 py-3 bg-white bg-opacity-20 hover:bg-opacity-30 backdrop-blur-sm text-white rounded-xl font-medium transition-all duration-300 flex items-center shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        <i class="fas fa-map-marker-alt mr-2 group-hover:scale-110 transition-transform"></i>
                        Zone d'affectation
                    </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Section de Filtres -->
@if(auth()->user()->isAdmin())
<div id="filtersSection" class="mb-8 hidden">
    <div class="metro-card">
        <div class="px-6 py-5 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-slate-50">
            <h3 class="text-lg font-bold text-gray-900 flex items-center">
                <i class="fas fa-filter text-gray-600 mr-3"></i>
                Filtres et Options d'Affichage
            </h3>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Filtre par région -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Région</label>
                    <select id="regionFilter" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Toutes les régions</option>
                        @if(isset($regions))
                            @foreach($regions as $region)
                                <option value="{{ $region->id }}">{{ $region->name }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
                
                <!-- Filtre par département -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Département</label>
                    <select id="departmentFilter" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Tous les départements</option>
                    </select>
                </div>
                
                <!-- Filtre par commune -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Commune</label>
                    <select id="communeFilter" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Toutes les communes</option>
                    </select>
                </div>
            </div>
            
            <div class="mt-6 flex justify-between items-center">
                <div class="flex space-x-4">
                    <button onclick="applyFilters()" 
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="fas fa-search mr-2"></i>Appliquer les Filtres
                    </button>
                    <button onclick="clearFilters()" 
                            class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                        <i class="fas fa-times mr-2"></i>Effacer
                    </button>
                </div>
                
                <div class="flex items-center space-x-4">
                    <label class="flex items-center">
                        <input type="checkbox" id="showOnlyActive" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-700">Bureaux actifs uniquement</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" id="showParticipationRate" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500" checked>
                        <span class="ml-2 text-sm text-gray-700">Afficher taux de participation</span>
                    </label>
                </div>
            </div>
        </div>
    </div>
</div>
@else
<!-- Filtres pour superviseurs -->
<div id="filtersSection" class="mb-8 hidden">
    <div class="metro-card">
        <div class="px-6 py-5 border-b border-gray-200 bg-gradient-to-r from-blue-50 to-indigo-50">
            <h3 class="text-lg font-bold text-gray-900 flex items-center">
                <i class="fas fa-map-marker-alt text-blue-600 mr-3"></i>
                Filtres de votre zone d'affectation
            </h3>
            <p class="text-sm text-gray-600 mt-2">
                <i class="fas fa-info-circle mr-2"></i>
                Filtrez les données selon votre zone d'affectation.
            </p>
        </div>
        <div class="p-6">
            <!-- Information sur la zone d'affectation -->
            <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-xl">
                <div class="flex items-start">
                    <i class="fas fa-user-check text-blue-600 mr-3 mt-1"></i>
                    <div>
                        <h4 class="text-sm font-semibold text-blue-900 mb-1">Votre zone d'affectation</h4>
                        <p class="text-sm text-blue-700">
                            @php
                                $user = auth()->user();
                                $assignedZone = $user->getAssignedZoneName($election->id);
                            @endphp
                            {{ $assignedZone ?: 'Aucune zone assignée' }}
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="flex items-center space-x-4">
                <label class="flex items-center">
                    <input type="checkbox" id="showOnlyActive" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                    <span class="ml-2 text-sm text-gray-700">Bureaux actifs uniquement</span>
                </label>
                <label class="flex items-center">
                    <input type="checkbox" id="showParticipationRate" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500" checked>
                    <span class="ml-2 text-sm text-gray-700">Afficher taux de participation</span>
                </label>
            </div>
        </div>
    </div>
</div>
@endif

<!-- KPIs Principaux avec animations -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Candidats -->
    <div class="group metro-card hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
        <div class="p-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mr-4 shadow-lg group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-users text-white text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 mb-1">Candidats</p>
                        <p class="text-3xl font-bold text-gray-900 counter" data-target="{{ $kpis['total_candidates'] ?? 0 }}">0</p>
                    </div>
                </div>
                <div class="text-right">
                    <div class="w-3 h-3 bg-blue-500 rounded-full animate-pulse"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Lieux de Vote -->
    <div class="group metro-card hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
        <div class="p-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-14 h-14 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center mr-4 shadow-lg group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-map-marker-alt text-white text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 mb-1">Lieux de Vote</p>
                        <p class="text-3xl font-bold text-gray-900 counter" data-target="{{ $kpis['total_voting_places'] ?? 0 }}">0</p>
                    </div>
                </div>
                <div class="text-right">
                    <div class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bureaux de Vote -->
    <div class="group metro-card hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
        <div class="p-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center mr-4 shadow-lg group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-building text-white text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 mb-1">Bureaux de Vote</p>
                        <p class="text-3xl font-bold text-gray-900 counter" data-target="{{ $kpis['total_voting_offices'] ?? 0 }}">0</p>
                    </div>
                </div>
                <div class="text-right">
                    <div class="w-3 h-3 bg-purple-500 rounded-full animate-pulse"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Taux de Participation avec barre de progression -->
    <div class="group metro-card hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
        <div class="p-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-14 h-14 bg-gradient-to-br from-orange-500 to-orange-600 rounded-2xl flex items-center justify-center mr-4 shadow-lg group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-percentage text-white text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 mb-1">Participation</p>
                        <p class="text-3xl font-bold text-gray-900 counter" data-target="{{ $kpis['participation_rate'] ?? 0 }}">0</p>
                        <p class="text-xs text-gray-400">%</p>
                    </div>
                </div>
                <div class="text-right">
                    <div class="w-3 h-3 bg-orange-500 rounded-full animate-pulse"></div>
                </div>
            </div>
            <!-- Barre de progression -->
            <div class="mt-4">
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="bg-gradient-to-r from-orange-500 to-orange-600 h-2 rounded-full transition-all duration-1000 ease-out participation-bar" 
                         style="width: {{ $kpis['participation_rate'] ?? 0 }}%"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistiques par Lieu de Vote -->
<div class="mb-8">
    <div class="metro-card hover:shadow-xl transition-all duration-300">
        <div class="px-6 py-5 border-b border-gray-200 bg-gradient-to-r from-indigo-50 to-purple-50">
            <h3 class="text-xl font-bold text-gray-900 flex items-center">
                <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center mr-3">
                    <i class="fas fa-map-marker-alt text-white"></i>
                </div>
                Statistiques par Lieu de Vote
            </h3>
            <p class="text-sm text-gray-600 mt-1">Performance et participation par lieu de vote</p>
        </div>
        <div class="p-6">
            @if(isset($votingPlacesStats) && count($votingPlacesStats) > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($votingPlacesStats as $place)
                <div class="group bg-gradient-to-br from-white to-gray-50 rounded-2xl p-6 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1 border border-gray-100">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center mr-3 shadow-lg group-hover:scale-110 transition-transform duration-300">
                                <i class="fas fa-vote-yea text-white"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 text-lg">{{ $place->name }}</h4>
                                <p class="text-sm text-gray-600">{{ $place->commune->name ?? 'Commune non définie' }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></div>
                        </div>
                    </div>
                    
                    <div class="space-y-3">
                        <!-- Bureaux de vote -->
                        <div class="flex justify-between items-center p-3 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl">
                            <div class="flex items-center">
                                <i class="fas fa-building text-blue-600 mr-2"></i>
                                <span class="text-sm font-medium text-gray-700">Bureaux</span>
                            </div>
                            <span class="font-bold text-gray-900">{{ $place->votingOffices->count() }}</span>
                        </div>
                        
                        <!-- Électeurs inscrits -->
                        <div class="flex justify-between items-center p-3 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl">
                            <div class="flex items-center">
                                <i class="fas fa-users text-green-600 mr-2"></i>
                                <span class="text-sm font-medium text-gray-700">Inscrits</span>
                            </div>
                            <span class="font-bold text-gray-900 counter" data-target="{{ $place->votingOffices->sum('registered_voters') }}">0</span>
                        </div>
                        
                        <!-- Votes exprimés -->
                        <div class="flex justify-between items-center p-3 bg-gradient-to-r from-purple-50 to-indigo-50 rounded-xl">
                            <div class="flex items-center">
                                <i class="fas fa-vote-yea text-purple-600 mr-2"></i>
                                <span class="text-sm font-medium text-gray-700">Votes</span>
                            </div>
                            <span class="font-bold text-gray-900 counter" data-target="{{ $place->votingOffices->flatMap->votingResults->sum('total_voters') }}">0</span>
                        </div>
                        
                        <!-- Taux de participation -->
                        @php
                            $registeredVoters = $place->votingOffices->sum('registered_voters');
                            $totalVoters = $place->votingOffices->flatMap->votingResults->sum('total_voters');
                            $participationRate = $registeredVoters > 0 ? ($totalVoters / $registeredVoters) * 100 : 0;
                        @endphp
                        <div class="p-3 bg-gradient-to-r from-orange-50 to-red-50 rounded-xl">
                            <div class="flex justify-between items-center mb-2">
                                <div class="flex items-center">
                                    <i class="fas fa-percentage text-orange-600 mr-2"></i>
                                    <span class="text-sm font-medium text-gray-700">Participation</span>
                                </div>
                                <span class="font-bold text-gray-900">{{ number_format($participationRate, 1) }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-gradient-to-r from-orange-500 to-red-500 h-2 rounded-full transition-all duration-1000 ease-out" 
                                     style="width: {{ $participationRate }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-12">
                <div class="w-20 h-20 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-map-marker-alt text-gray-400 text-3xl"></i>
                </div>
                <h4 class="text-lg font-medium text-gray-900 mb-2">Aucune donnée de lieu de vote</h4>
                <p class="text-gray-500">Les statistiques par lieu de vote apparaîtront ici.</p>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Statistiques par Bureau de Vote -->
<div class="mb-8">
    <div class="metro-card hover:shadow-xl transition-all duration-300">
        <div class="px-6 py-5 border-b border-gray-200 bg-gradient-to-r from-cyan-50 to-blue-50">
            <h3 class="text-xl font-bold text-gray-900 flex items-center">
                <div class="w-10 h-10 bg-gradient-to-br from-cyan-500 to-blue-600 rounded-xl flex items-center justify-center mr-3">
                    <i class="fas fa-building text-white"></i>
                </div>
                Statistiques par Bureau de Vote
            </h3>
            <p class="text-sm text-gray-600 mt-1">Performance détaillée par bureau de vote</p>
        </div>
        <div class="p-6">
            @if(isset($votingOfficesStats) && count($votingOfficesStats) > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bureau</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lieu</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Inscrits</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Votes</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Participation</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($votingOfficesStats as $office)
                        @php
                            $registeredVoters = $office->registered_voters ?? 0;
                            $totalVoters = $office->votingResults->sum('total_voters') ?? 0;
                            $participationRate = $registeredVoters > 0 ? ($totalVoters / $registeredVoters) * 100 : 0;
                            $statusColor = $participationRate >= 70 ? 'green' : ($participationRate >= 50 ? 'yellow' : 'red');
                        @endphp
                        <tr class="hover:bg-gray-50 transition-colors duration-200">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-gradient-to-br from-cyan-500 to-blue-600 rounded-lg flex items-center justify-center mr-3">
                                        <i class="fas fa-building text-white text-sm"></i>
                                    </div>
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">{{ $office->name }}</div>
                                        <div class="text-sm text-gray-500">Bureau #{{ $office->id }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $office->votingPlace->name ?? 'Non défini' }}</div>
                                <div class="text-sm text-gray-500">{{ $office->votingPlace->commune->name ?? 'Commune non définie' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900 counter" data-target="{{ $registeredVoters }}">0</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900 counter" data-target="{{ $totalVoters }}">0</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-16 bg-gray-200 rounded-full h-2 mr-3">
                                        <div class="bg-gradient-to-r from-{{ $statusColor }}-500 to-{{ $statusColor }}-600 h-2 rounded-full transition-all duration-1000 ease-out" 
                                             style="width: {{ $participationRate }}%"></div>
                                    </div>
                                    <span class="text-sm font-medium text-gray-900">{{ number_format($participationRate, 1) }}%</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    {{ $statusColor === 'green' ? 'bg-green-100 text-green-800' : 
                                       ($statusColor === 'yellow' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                    {{ $statusColor === 'green' ? 'Excellent' : ($statusColor === 'yellow' ? 'Moyen' : 'Faible') }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-12">
                <div class="w-20 h-20 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-building text-gray-400 text-3xl"></i>
                </div>
                <h4 class="text-lg font-medium text-gray-900 mb-2">Aucune donnée de bureau de vote</h4>
                <p class="text-gray-500">Les statistiques par bureau de vote apparaîtront ici.</p>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Graphiques et Analyses -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
    <!-- Résultats par Candidat -->
    <div class="metro-card hover:shadow-xl transition-all duration-300">
        <div class="px-6 py-5 border-b border-gray-200 bg-gradient-to-r from-blue-50 to-indigo-50">
            <h3 class="text-xl font-bold text-gray-900 flex items-center">
                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center mr-3">
                    <i class="fas fa-chart-pie text-white"></i>
                </div>
                Résultats par Candidat
            </h3>
            <p class="text-sm text-gray-600 mt-1">Répartition des votes par candidat</p>
        </div>
        <div class="p-6">
            @if(isset($candidateResults) && $candidateResults->count() > 0)
            <div class="space-y-4">
                @php
                    $totalVotes = $candidateResults->sum('total_votes');
                    $colors = ['from-blue-500 to-blue-600', 'from-green-500 to-green-600', 'from-purple-500 to-purple-600', 'from-orange-500 to-orange-600', 'from-red-500 to-red-600'];
                @endphp
                @foreach($candidateResults as $index => $result)
                @php
                    $percentage = $totalVotes > 0 ? ($result->total_votes / $totalVotes) * 100 : 0;
                    $colorClass = $colors[$index % count($colors)];
                @endphp
                <div class="group flex items-center justify-between p-5 bg-gradient-to-r from-gray-50 to-gray-100 rounded-2xl hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-gradient-to-br {{ $colorClass }} rounded-2xl flex items-center justify-center mr-4 shadow-lg group-hover:scale-110 transition-transform duration-300">
                            <span class="text-white font-bold text-sm">
                                {{ $result->candidate->first_name[0] }}{{ $result->candidate->last_name[0] }}
                            </span>
                        </div>
                        <div>
                            <p class="font-bold text-gray-900 text-lg">{{ $result->candidate->first_name }} {{ $result->candidate->last_name }}</p>
                            <p class="text-sm text-gray-600">{{ $result->candidate->political_party ?? 'Indépendant' }}</p>
                            <div class="mt-2">
                                <div class="w-32 bg-gray-200 rounded-full h-2">
                                    <div class="bg-gradient-to-r {{ $colorClass }} h-2 rounded-full transition-all duration-1000 ease-out" 
                                         style="width: {{ $percentage }}%"></div>
                                </div>
                                <span class="text-xs text-gray-500 mt-1 block">{{ number_format($percentage, 1) }}%</span>
                            </div>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-2xl font-bold text-gray-900 counter" data-target="{{ $result->total_votes }}">0</p>
                        <p class="text-sm text-gray-500">votes</p>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-12">
                <div class="w-20 h-20 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-chart-pie text-gray-400 text-3xl"></i>
                </div>
                <h4 class="text-lg font-medium text-gray-900 mb-2">Aucun résultat disponible</h4>
                <p class="text-gray-500">Les résultats des candidats apparaîtront ici une fois les votes comptabilisés.</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Top Régions par Participation -->
    <div class="metro-card hover:shadow-xl transition-all duration-300">
        <div class="px-6 py-5 border-b border-gray-200 bg-gradient-to-r from-green-50 to-emerald-50">
            <h3 class="text-xl font-bold text-gray-900 flex items-center">
                <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center mr-3">
                    <i class="fas fa-map-marked-alt text-white"></i>
                </div>
                Top Régions par Participation
            </h3>
            <p class="text-sm text-gray-600 mt-1">Classement des régions par taux de participation</p>
        </div>
        <div class="p-6">
            @if(isset($topRegions) && count($topRegions) > 0)
            <div class="space-y-4">
                @foreach($topRegions as $index => $regionData)
                @php
                    $medalColors = [
                        0 => 'from-yellow-400 to-yellow-500', // Or
                        1 => 'from-gray-300 to-gray-400',     // Argent
                        2 => 'from-orange-400 to-orange-500'  // Bronze
                    ];
                    $medalColor = $medalColors[$index] ?? 'from-green-500 to-green-600';
                    $medalIcon = $index < 3 ? ['fas fa-medal', 'fas fa-medal', 'fas fa-medal'][$index] : 'fas fa-map-marker-alt';
                @endphp
                <div class="group flex items-center justify-between p-5 bg-gradient-to-r from-gray-50 to-gray-100 rounded-2xl hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-gradient-to-br {{ $medalColor }} rounded-2xl flex items-center justify-center mr-4 shadow-lg group-hover:scale-110 transition-transform duration-300">
                            @if($index < 3)
                                <i class="{{ $medalIcon }} text-white text-lg"></i>
                            @else
                                <span class="text-white font-bold text-sm">{{ $index + 1 }}</span>
                            @endif
                        </div>
                        <div>
                            <p class="font-bold text-gray-900 text-lg">{{ $regionData['region']->name }}</p>
                            <p class="text-sm text-gray-600">{{ number_format($regionData['total_votes']) }} votes exprimés</p>
                            <div class="mt-2">
                                <div class="w-32 bg-gray-200 rounded-full h-2">
                                    <div class="bg-gradient-to-r {{ $medalColor }} h-2 rounded-full transition-all duration-1000 ease-out" 
                                         style="width: {{ $regionData['participation_rate'] }}%"></div>
                                </div>
                                <span class="text-xs text-gray-500 mt-1 block">{{ $regionData['participation_rate'] }}% participation</span>
                            </div>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-2xl font-bold text-gray-900">{{ $regionData['participation_rate'] }}%</p>
                        <p class="text-sm text-gray-500">participation</p>
                        @if($index < 3)
                            <div class="mt-2">
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                    {{ $index === 0 ? 'bg-yellow-100 text-yellow-800' : 
                                       ($index === 1 ? 'bg-gray-100 text-gray-800' : 'bg-orange-100 text-orange-800') }}">
                                    {{ $index === 0 ? '🥇 1er' : ($index === 1 ? '🥈 2ème' : '🥉 3ème') }}
                                </span>
                            </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-12">
                <div class="w-20 h-20 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-map-marked-alt text-gray-400 text-3xl"></i>
                </div>
                <h4 class="text-lg font-medium text-gray-900 mb-2">Aucune donnée de participation</h4>
                <p class="text-gray-500">Les statistiques de participation par région apparaîtront ici.</p>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Statistiques Détaillées -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Participation Totale -->
    <div class="metro-card hover:shadow-xl transition-all duration-300">
        <div class="px-6 py-5 border-b border-gray-200 bg-gradient-to-r from-purple-50 to-indigo-50">
            <h3 class="text-xl font-bold text-gray-900 flex items-center">
                <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-indigo-600 rounded-xl flex items-center justify-center mr-3">
                    <i class="fas fa-vote-yea text-white"></i>
                </div>
                Participation Totale
            </h3>
            <p class="text-sm text-gray-600 mt-1">Détail des votes et participation</p>
        </div>
        <div class="p-6">
            <div class="space-y-6">
                <!-- Votes exprimés -->
                <div class="text-center p-4 bg-gradient-to-r from-purple-50 to-indigo-50 rounded-2xl">
                    <div class="text-4xl font-bold text-purple-600 mb-2 counter" data-target="{{ $kpis['total_votes'] ?? 0 }}">0</div>
                    <p class="text-gray-600 font-medium">Votes exprimés (total)</p>
                </div>
                
                <!-- Votes valides -->
                <div class="text-center p-4 bg-gradient-to-r from-green-50 to-emerald-50 rounded-2xl">
                    <div class="text-3xl font-bold text-green-600 mb-2 counter" data-target="{{ $kpis['total_valid_votes'] ?? 0 }}">0</div>
                    <p class="text-gray-600 font-medium">Votes valides</p>
                </div>
                
                <!-- Votes blancs/nuls -->
                <div class="text-center p-4 bg-gradient-to-r from-orange-50 to-red-50 rounded-2xl">
                    <div class="text-2xl font-bold text-orange-600 mb-2 counter" data-target="{{ ($kpis['total_votes'] ?? 0) - ($kpis['total_valid_votes'] ?? 0) }}">0</div>
                    <p class="text-gray-600 font-medium">Votes blancs/nuls</p>
                </div>
                
                <!-- Électeurs inscrits -->
                <div class="text-center p-4 bg-gradient-to-r from-gray-50 to-slate-50 rounded-2xl">
                    <div class="text-3xl font-bold text-gray-900 mb-2 counter" data-target="{{ $kpis['total_registered'] ?? 0 }}">0</div>
                    <p class="text-gray-600 font-medium">Électeurs inscrits</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Informations Élection -->
    <div class="metro-card hover:shadow-xl transition-all duration-300">
        <div class="px-6 py-5 border-b border-gray-200 bg-gradient-to-r from-blue-50 to-cyan-50">
            <h3 class="text-xl font-bold text-gray-900 flex items-center">
                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-cyan-600 rounded-xl flex items-center justify-center mr-3">
                    <i class="fas fa-info-circle text-white"></i>
                </div>
                Informations Élection
            </h3>
            <p class="text-sm text-gray-600 mt-1">Détails de l'élection en cours</p>
        </div>
        <div class="p-6">
            <div class="space-y-4">
                <div class="flex items-center justify-between p-3 bg-gradient-to-r from-blue-50 to-cyan-50 rounded-xl">
                    <div class="flex items-center">
                        <i class="fas fa-vote-yea text-blue-600 mr-3"></i>
                        <span class="text-gray-700 font-medium">Type:</span>
                    </div>
                    <span class="font-bold text-gray-900">{{ $election->electionType->name ?? 'Non défini' }}</span>
                </div>
                
                <div class="flex items-center justify-between p-3 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-green-600 mr-3"></i>
                        <span class="text-gray-700 font-medium">Statut:</span>
                    </div>
                    <span class="px-3 py-1 rounded-full text-sm font-bold
                        {{ $election->status === 'active' ? 'bg-green-100 text-green-800' : 
                           ($election->status === 'completed' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800') }}">
                        {{ ucfirst($election->status) }}
                    </span>
                </div>
                
                @if($election->start_date)
                <div class="flex items-center justify-between p-3 bg-gradient-to-r from-purple-50 to-indigo-50 rounded-xl">
                    <div class="flex items-center">
                        <i class="fas fa-calendar-alt text-purple-600 mr-3"></i>
                        <span class="text-gray-700 font-medium">Début:</span>
                    </div>
                    <span class="font-bold text-gray-900">{{ \Carbon\Carbon::parse($election->start_date)->format('d/m/Y') }}</span>
                </div>
                @endif
                
                @if($election->end_date)
                <div class="flex items-center justify-between p-3 bg-gradient-to-r from-orange-50 to-red-50 rounded-xl">
                    <div class="flex items-center">
                        <i class="fas fa-calendar-check text-orange-600 mr-3"></i>
                        <span class="text-gray-700 font-medium">Fin:</span>
                    </div>
                    <span class="font-bold text-gray-900">{{ \Carbon\Carbon::parse($election->end_date)->format('d/m/Y') }}</span>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Actions Rapides -->
    <div class="metro-card hover:shadow-xl transition-all duration-300">
        <div class="px-6 py-5 border-b border-gray-200 bg-gradient-to-r from-orange-50 to-red-50">
            <h3 class="text-xl font-bold text-gray-900 flex items-center">
                <div class="w-10 h-10 bg-gradient-to-br from-orange-500 to-red-600 rounded-xl flex items-center justify-center mr-3">
                    <i class="fas fa-bolt text-white"></i>
                </div>
                Actions Rapides
            </h3>
            <p class="text-sm text-gray-600 mt-1">Accès rapide aux fonctionnalités</p>
        </div>
        <div class="p-6">
            <div class="space-y-4">
                <a href="{{ route('analytics.regional', $election) }}" 
                   class="group w-full flex items-center justify-center px-6 py-4 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-2xl hover:from-blue-600 hover:to-blue-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                    <i class="fas fa-map-marked-alt mr-3 group-hover:scale-110 transition-transform"></i>
                    <span class="font-bold">Rapports Régionaux</span>
                </a>
                <a href="{{ route('analytics.comparison', $election) }}" 
                   class="group w-full flex items-center justify-center px-6 py-4 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-2xl hover:from-green-600 hover:to-green-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                    <i class="fas fa-balance-scale mr-3 group-hover:scale-110 transition-transform"></i>
                    <span class="font-bold">Comparaisons</span>
                </a>
                <a href="{{ route('analytics.predictions', $election) }}" 
                   class="group w-full flex items-center justify-center px-6 py-4 bg-gradient-to-r from-purple-500 to-purple-600 text-white rounded-2xl hover:from-purple-600 hover:to-purple-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                    <i class="fas fa-crystal-ball mr-3 group-hover:rotate-12 transition-transform"></i>
                    <span class="font-bold">Prédictions</span>
                </a>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Animation des compteurs
    function animateCounters() {
        const counters = document.querySelectorAll('.counter');
        
        counters.forEach(counter => {
            const target = parseInt(counter.getAttribute('data-target'));
            const duration = 2000; // 2 secondes
            const increment = target / (duration / 16); // 60 FPS
            let current = 0;
            
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                counter.textContent = Math.floor(current).toLocaleString();
            }, 16);
        });
    }
    
    // Animation des barres de progression
    function animateProgressBars() {
        const progressBars = document.querySelectorAll('.participation-bar');
        
        progressBars.forEach(bar => {
            const width = bar.style.width;
            bar.style.width = '0%';
            
            setTimeout(() => {
                bar.style.width = width;
            }, 500);
        });
    }
    
    // Animation d'entrée des cartes
    function animateCards() {
        const cards = document.querySelectorAll('.metro-card');
        
        cards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            
            setTimeout(() => {
                card.style.transition = 'all 0.6s ease-out';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 100);
        });
    }
    
    // Initialiser les animations
    setTimeout(() => {
        animateCards();
        animateCounters();
        animateProgressBars();
    }, 300);
    
    // Auto-refresh des données toutes les 30 secondes
    setInterval(function() {
        // Ici on pourrait ajouter une requête AJAX pour mettre à jour les données
        console.log('Mise à jour des données...');
        
        // Animation de rafraîchissement
        const refreshIcon = document.createElement('div');
        refreshIcon.className = 'fixed top-4 right-4 bg-blue-500 text-white p-3 rounded-full shadow-lg z-50';
        refreshIcon.innerHTML = '<i class="fas fa-sync-alt animate-spin"></i>';
        document.body.appendChild(refreshIcon);
        
        setTimeout(() => {
            refreshIcon.remove();
        }, 2000);
    }, 30000);
    
    // Effet de parallaxe sur l'en-tête
    window.addEventListener('scroll', function() {
        const scrolled = window.pageYOffset;
        const header = document.querySelector('.bg-gradient-to-br');
        if (header) {
            header.style.transform = `translateY(${scrolled * 0.5}px)`;
        }
    });
    
    // Tooltips pour les statistiques
    const tooltipElements = document.querySelectorAll('[data-tooltip]');
    tooltipElements.forEach(element => {
        element.addEventListener('mouseenter', function() {
            const tooltip = document.createElement('div');
            tooltip.className = 'absolute bg-gray-900 text-white px-3 py-2 rounded-lg text-sm z-50';
            tooltip.textContent = this.getAttribute('data-tooltip');
            tooltip.style.top = this.offsetTop - 40 + 'px';
            tooltip.style.left = this.offsetLeft + 'px';
            document.body.appendChild(tooltip);
            
            this.addEventListener('mouseleave', function() {
                tooltip.remove();
            });
        });
    });
    
    // Animation des icônes au survol
    const iconElements = document.querySelectorAll('.fas, .far, .fab');
    iconElements.forEach(icon => {
        icon.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.2) rotate(5deg)';
            this.style.transition = 'transform 0.3s ease';
        });
        
        icon.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1) rotate(0deg)';
        });
    });
    
    // Effet de typing pour le titre
    const titleElement = document.querySelector('h1');
    if (titleElement) {
        const text = titleElement.textContent;
        titleElement.textContent = '';
        
        let i = 0;
        const typeWriter = () => {
            if (i < text.length) {
                titleElement.textContent += text.charAt(i);
                i++;
                setTimeout(typeWriter, 100);
            }
        };
        
        setTimeout(typeWriter, 1000);
    }
    
    // Notification de bienvenue
    if (window.notificationSystem) {
        setTimeout(() => {
            window.notificationSystem.success('Bienvenue sur le tableau de bord Analytics !', {
                duration: 4000
            });
        }, 2000);
    }
});

// Fonction pour exporter les données
function exportData(format) {
    if (format === 'pdf') {
        window.print();
    } else if (format === 'excel') {
        // Logique d'export Excel
        console.log('Export Excel en cours...');
    }
}

// Fonction pour rafraîchir les données
function refreshData() {
    location.reload();
}

// Fonction pour changer la vue
function toggleView(view) {
    const cards = document.querySelectorAll('.metro-card');
    cards.forEach(card => {
        if (view === 'compact') {
            card.classList.add('compact-view');
        } else {
            card.classList.remove('compact-view');
        }
    });
}

// Fonction pour basculer l'affichage des filtres
function toggleFilters() {
    const filtersSection = document.getElementById('filtersSection');
    if (filtersSection.classList.contains('hidden')) {
        filtersSection.classList.remove('hidden');
        filtersSection.scrollIntoView({ behavior: 'smooth' });
    } else {
        filtersSection.classList.add('hidden');
    }
}

// Fonction pour appliquer les filtres
function applyFilters() {
    const regionFilter = document.getElementById('regionFilter').value;
    const departmentFilter = document.getElementById('departmentFilter').value;
    const communeFilter = document.getElementById('communeFilter').value;
    const showOnlyActive = document.getElementById('showOnlyActive').checked;
    const showParticipationRate = document.getElementById('showParticipationRate').checked;
    
    // Ici on pourrait faire une requête AJAX pour filtrer les données
    console.log('Filtres appliqués:', {
        region: regionFilter,
        department: departmentFilter,
        commune: communeFilter,
        showOnlyActive: showOnlyActive,
        showParticipationRate: showParticipationRate
    });
    
    // Animation de confirmation
    if (window.notificationSystem) {
        window.notificationSystem.success('Filtres appliqués avec succès !', {
            duration: 2000
        });
    }
}

// Fonction pour effacer les filtres
function clearFilters() {
    document.getElementById('regionFilter').value = '';
    document.getElementById('departmentFilter').value = '';
    document.getElementById('communeFilter').value = '';
    document.getElementById('showOnlyActive').checked = false;
    document.getElementById('showParticipationRate').checked = true;
    
    if (window.notificationSystem) {
        window.notificationSystem.info('Filtres effacés', {
            duration: 2000
        });
    }
}

// Fonction pour exporter le dashboard
function exportDashboard() {
    // Créer un menu déroulant pour le format d'export
    const exportMenu = document.createElement('div');
    exportMenu.className = 'fixed top-20 right-4 bg-white rounded-lg shadow-lg border border-gray-200 py-2 z-50';
    exportMenu.innerHTML = `
        <button onclick="exportData('pdf')" class="w-full px-4 py-2 text-left hover:bg-gray-100 flex items-center">
            <i class="fas fa-file-pdf text-red-600 mr-3"></i>
            Exporter en PDF
        </button>
        <button onclick="exportData('excel')" class="w-full px-4 py-2 text-left hover:bg-gray-100 flex items-center">
            <i class="fas fa-file-excel text-green-600 mr-3"></i>
            Exporter en Excel
        </button>
        <button onclick="exportData('csv')" class="w-full px-4 py-2 text-left hover:bg-gray-100 flex items-center">
            <i class="fas fa-file-csv text-blue-600 mr-3"></i>
            Exporter en CSV
        </button>
    `;
    
    document.body.appendChild(exportMenu);
    
    // Fermer le menu en cliquant ailleurs
    setTimeout(() => {
        document.addEventListener('click', function closeMenu(e) {
            if (!exportMenu.contains(e.target)) {
                exportMenu.remove();
                document.removeEventListener('click', closeMenu);
            }
        });
    }, 100);
}
</script>

<style>
/* Animations personnalisées */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes pulse {
    0%, 100% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.05);
    }
}

.metro-card {
    animation: fadeInUp 0.6s ease-out;
}

.counter {
    font-variant-numeric: tabular-nums;
}

.participation-bar {
    transition: width 1s ease-out;
}

/* Effet de glassmorphism pour l'en-tête */
.backdrop-blur-sm {
    backdrop-filter: blur(8px);
}

/* Animations au survol */
.group:hover .group-hover\:scale-110 {
    transform: scale(1.1);
}

.group:hover .group-hover\:-translate-x-1 {
    transform: translateX(-4px);
}

.group:hover .group-hover\:rotate-12 {
    transform: rotate(12deg);
}

/* Responsive design */
@media (max-width: 768px) {
    .metro-card {
        margin-bottom: 1rem;
    }
    
    .grid {
        gap: 1rem;
    }
}

/* Mode sombre (optionnel) */
@media (prefers-color-scheme: dark) {
    .metro-card {
        background: #1f2937;
        color: #f9fafb;
    }
}
</style>
@endpush









