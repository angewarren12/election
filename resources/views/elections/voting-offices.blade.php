@extends('layouts.dashboard-v2')

@section('title', request('voting_place_id') && $votingPlaces->firstWhere('id', request('voting_place_id')) ? 'Bureaux de vote - ' . $votingPlaces->firstWhere('id', request('voting_place_id'))->name . ' - ' . $election->name : 'Bureaux de vote - ' . $election->name)

@section('content')
<!-- Breadcrumb -->
@if(request('voting_place_id'))
    @php
        $filteredPlace = $votingPlaces->firstWhere('id', request('voting_place_id'));
    @endphp
    @if($filteredPlace)
        <nav class="flex mb-6" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="{{ route('elections.index') }}" class="text-gray-700 hover:text-blue-600">
                        <i class="fas fa-vote-yea mr-2"></i>Élections
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                        <a href="{{ route('elections.show', $election) }}" class="text-gray-700 hover:text-blue-600">{{ $election->name }}</a>
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                        <a href="{{ route('elections.voting-places', $election) }}" class="text-gray-700 hover:text-blue-600">Lieux de vote</a>
                    </div>
                </li>
                @if($filteredPlace->commune)
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <a href="{{ route('hierarchy.regions.show', $filteredPlace->commune->department->region) }}" class="text-gray-700 hover:text-blue-600">{{ $filteredPlace->commune->department->region->name }}</a>
                        </div>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <a href="{{ route('hierarchy.departments.show', $filteredPlace->commune->department) }}" class="text-gray-700 hover:text-blue-600">{{ $filteredPlace->commune->department->name }}</a>
                        </div>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <a href="{{ route('hierarchy.communes.show', $filteredPlace->commune) }}" class="text-gray-700 hover:text-blue-600">{{ $filteredPlace->commune->name }}</a>
                        </div>
                    </li>
                @elseif($filteredPlace->sousPrefecture)
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <a href="{{ route('hierarchy.regions.show', $filteredPlace->sousPrefecture->department->region) }}" class="text-gray-700 hover:text-blue-600">{{ $filteredPlace->sousPrefecture->department->region->name }}</a>
                        </div>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <a href="{{ route('hierarchy.departments.show', $filteredPlace->sousPrefecture->department) }}" class="text-gray-700 hover:text-blue-600">{{ $filteredPlace->sousPrefecture->department->name }}</a>
                        </div>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <a href="{{ route('hierarchy.sous-prefectures.details', $filteredPlace->sousPrefecture) }}" class="text-gray-700 hover:text-blue-600">{{ $filteredPlace->sousPrefecture->name }}</a>
                        </div>
                    </li>
                @endif
                <li aria-current="page">
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                        <span class="text-gray-500">{{ $filteredPlace->name }}</span>
                    </div>
                </li>
            </ol>
        </nav>
    @endif
@endif

<!-- En-tête -->
<div class="mb-8">
    <div class="metro-card">
        <div class="bg-gradient-to-r from-green-600 to-teal-600 px-6 py-6 rounded-t-xl">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                <div class="flex items-center mb-4 lg:mb-0">
                    <div class="w-16 h-16 bg-white bg-opacity-20 rounded-2xl flex items-center justify-center mr-3 sm:mr-4">
                        <i class="fas fa-vote-yea text-white text-2xl"></i>
                    </div>
                    <div>
                        @if(request('voting_place_id'))
                            @php
                                $filteredPlace = $votingPlaces->firstWhere('id', request('voting_place_id'));
                            @endphp
                            @if($filteredPlace)
                                <h1 class="text-3xl font-bold text-white mb-2">Bureaux de vote - {{ $filteredPlace->name }}</h1>
                                <p class="text-green-100">{{ $election->name }}</p>
                                @if($filteredPlace->commune)
                                    <p class="text-green-200 text-sm mt-1">
                                        <i class="fas fa-map-marker-alt mr-1"></i>
                                        {{ $filteredPlace->commune->department->region->name }} - 
                                        {{ $filteredPlace->commune->department->name }} - 
                                        COMMUNE DE {{ $filteredPlace->commune->name }}
                                    </p>
                                @elseif($filteredPlace->sousPrefecture)
                                    <p class="text-green-200 text-sm mt-1">
                                        <i class="fas fa-map-marker-alt mr-1"></i>
                                        {{ $filteredPlace->sousPrefecture->department->region->name }} - 
                                        {{ $filteredPlace->sousPrefecture->department->name }} - 
                                        SOUS-PRÉFECTURE DE {{ $filteredPlace->sousPrefecture->name }}
                                    </p>
                                @endif
                                <p class="text-green-200 text-sm mt-1">
                                    <i class="fas fa-map-marker-alt mr-1"></i>{{ $filteredPlace->address }}
                                </p>
                            @else
                                <h1 class="text-3xl font-bold text-white mb-2">Bureaux de vote</h1>
                                <p class="text-green-100">{{ $election->name }}</p>
                            @endif
                        @else
                            <h1 class="text-3xl font-bold text-white mb-2">Bureaux de vote</h1>
                            <p class="text-green-100">{{ $election->name }}</p>
                        @endif
                    </div>
                </div>
                <div class="flex flex-wrap gap-3">
                    @if(request('voting_place_id'))
                        <a href="{{ route('elections.voting-places', $election) }}" 
                           class="px-4 py-2 bg-white bg-opacity-20 hover:bg-opacity-30 text-white rounded-xl font-medium transition-all duration-200 flex items-center">
                            <i class="fas fa-arrow-left mr-2"></i>Retour aux lieux de vote
                        </a>
                    @else
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('elections.show', $election) }}" 
                               class="px-4 py-2 bg-white bg-opacity-20 hover:bg-opacity-30 text-white rounded-xl font-medium transition-all duration-200 flex items-center">
                                <i class="fas fa-arrow-left mr-2"></i>Retour à l'élection
                            </a>
                        @else
                            <a href="{{ route('dashboard.v2') }}" 
                               class="px-4 py-2 bg-white bg-opacity-20 hover:bg-opacity-30 text-white rounded-xl font-medium transition-all duration-200 flex items-center">
                                <i class="fas fa-arrow-left mr-2"></i>Retour au dashboard
                            </a>
                        @endif
                    @endif
                    {{-- Bouton "Retirer le filtre" masqué mais fonctionnalité de filtrage conservée --}}
                    <a href="{{ route('elections.results', $election) }}" 
                       class="px-4 py-2 bg-white text-purple-600 hover:bg-purple-50 rounded-xl font-medium transition-all duration-200 flex items-center">
                        <i class="fas fa-chart-bar mr-2"></i>Résultats
                    </a>
                    @if(auth()->user()->isAdmin())
                        @if(request('voting_place_id'))
                            <a href="{{ route('elections.voting-offices.create', [$election, request('voting_place_id')]) }}" 
                               class="px-4 py-2 bg-white text-green-600 hover:bg-green-50 rounded-xl font-medium transition-all duration-200 flex items-center">
                                <i class="fas fa-plus mr-2"></i>Nouveau bureau
                            </a>
                        @else
                            <button onclick="openVotingOfficeModal()" 
                                    class="px-4 py-2 bg-white text-green-600 hover:bg-green-50 rounded-xl font-medium transition-all duration-200 flex items-center">
                                <i class="fas fa-plus mr-2"></i>Nouveau bureau
                            </button>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>



<!-- Messages de succès/erreur -->
@if(session('success'))
<div class="mb-6">
    <div class="metro-card bg-green-50 border-l-4 border-green-400">
        <div class="px-4 py-3">
            <div class="flex items-center">
                <i class="fas fa-check-circle text-green-400 mr-3"></i>
                <p class="text-green-700 font-medium">{{ session('success') }}</p>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Information sur la zone d'affectation (pour les superviseurs) -->
@if(!auth()->user()->isAdmin())
<div class="metro-card mb-6">
    <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-xl font-semibold text-gray-900 flex items-center">
            <i class="fas fa-map-marker-alt text-green-600 mr-3"></i>
            Votre zone d'affectation
        </h2>
        <p class="text-sm text-gray-600 mt-2">
            <i class="fas fa-info-circle mr-2"></i>
            Les bureaux de vote affichés correspondent à votre zone d'affectation.
        </p>
        
        <!-- Information sur la zone d'affectation -->
        <div class="mt-4 p-4 bg-green-50 border border-green-200 rounded-xl">
            <div class="flex items-start">
                <i class="fas fa-user-check text-green-600 mr-3 mt-1"></i>
                <div>
                    <h4 class="text-sm font-semibold text-green-900 mb-1">Zone assignée</h4>
                    <p class="text-sm text-green-700">
                        @php
                            $user = auth()->user();
                            $assignedZone = $user->getAssignedZoneName($election->id);
                        @endphp
                        {{ $assignedZone ?: 'Aucune zone assignée' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Statistiques -->
<div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4 sm:gap-6 mb-8">
    @if(request('voting_place_id'))
        @php
            $filteredPlace = $votingPlaces->firstWhere('id', request('voting_place_id'));
        @endphp
        @if($filteredPlace)
        <div class="metro-card bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200">
            <div class="p-4 sm:p-6">
                <div class="flex items-center">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-blue-100 rounded-xl flex items-center justify-center mr-3 sm:mr-4">
                        <i class="fas fa-filter text-blue-600 text-sm sm:text-xl"></i>
                    </div>
                    <div>
                        <p class="text-xs sm:text-sm font-medium text-gray-500">Contexte</p>
                        <p class="text-sm sm:text-lg font-bold text-gray-900 break-words">{{ $filteredPlace->name }}</p>
                    </div>
                </div>
            </div>
        </div>
        @endif
    @endif
    <div class="metro-card">
        <div class="p-4 sm:p-4 sm:p-6">
            <div class="flex items-center">
                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-green-100 rounded-xl flex items-center justify-center mr-3 sm:mr-3 sm:mr-4">
                    <i class="fas fa-vote-yea text-green-600 text-sm sm:text-xl"></i>
                </div>
                <div>
                    <p class="text-xs sm:text-xs sm:text-sm font-medium text-gray-500">Total bureaux</p>
                    <p class="text-lg sm:text-lg sm:text-2xl font-bold text-gray-900">{{ $totalVotingOffices }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="metro-card">
        <div class="p-4 sm:p-6">
            <div class="flex items-center">
                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-blue-100 rounded-xl flex items-center justify-center mr-3 sm:mr-4">
                    <i class="fas fa-check-circle text-blue-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-xs sm:text-sm font-medium text-gray-500">Bureaux avec résultats</p>
                    <p class="text-lg sm:text-2xl font-bold text-gray-900">{{ $totalOfficesWithResults ?? 0 }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="metro-card">
        <div class="p-4 sm:p-6">
            <div class="flex items-center">
                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-orange-100 rounded-xl flex items-center justify-center mr-3 sm:mr-4">
                    <i class="fas fa-vote-yea text-orange-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-xs sm:text-sm font-medium text-gray-500">Total votants</p>
                    <p class="text-lg sm:text-2xl font-bold text-gray-900">{{ $totalVoters ?? 0 }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="metro-card">
        <div class="p-4 sm:p-6">
            <div class="flex items-center">
                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-purple-100 rounded-xl flex items-center justify-center mr-3 sm:mr-4">
                    <i class="fas fa-users text-purple-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-xs sm:text-sm font-medium text-gray-500">Total électeurs</p>
                    <p class="text-lg sm:text-2xl font-bold text-gray-900">{{ $totalRegisteredVoters }}</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="metro-card">
        <div class="p-4 sm:p-6">
            <div class="flex items-center">
                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-green-100 rounded-xl flex items-center justify-center mr-3 sm:mr-4">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-xs sm:text-sm font-medium text-gray-500">Total votes valides</p>
                    <p class="text-lg sm:text-2xl font-bold text-gray-900">{{ $totalValidVotes ?? 0 }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filtres détaillés -->
@if(auth()->user()->isAdmin())
<!-- Filtres avancés pour les admins -->
<div class="metro-card mb-6">
    <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-xl font-semibold text-gray-900 flex items-center">
            <i class="fas fa-filter text-green-600 mr-3"></i>
            Filtres avancés
        </h2>
        <p class="text-sm text-gray-600 mt-2">
            <i class="fas fa-info-circle mr-2"></i>
            Filtrez les bureaux de vote selon vos critères.
        </p>
    </div>
    <div class="p-4 sm:p-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3 sm:gap-4">
            <div class="flex flex-col sm:flex-row gap-3 sm:gap-4">
                <div class="flex-1">
                    <input type="text" 
                           placeholder="Rechercher un bureau de vote..." 
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200">
                </div>
                <div class="flex gap-2">
                    <select class="px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200">
                        <option value="">Tous les lieux</option>
                        @foreach($votingPlaces as $place)
                            <option value="{{ $place->id }}">{{ $place->name }}</option>
                        @endforeach
                    </select>
                    <select class="px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200">
                        <option value="">Toutes les régions</option>
                        <!-- Options des régions -->
                    </select>
                </div>
            </div>
@else
<!-- Filtres géographiques pour les superviseurs -->
<div class="metro-card mb-6">
    <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-xl font-semibold text-gray-900 flex items-center">
            <i class="fas fa-map-marker-alt text-green-600 mr-3"></i>
            Filtres géographiques
        </h2>
        <p class="text-sm text-gray-600 mt-2">
            <i class="fas fa-info-circle mr-2"></i>
            Filtrez les bureaux de vote selon votre zone d'affectation.
        </p>
    </div>
    <div class="p-4 sm:p-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3 sm:gap-4">
            <div class="flex flex-col sm:flex-row gap-3 sm:gap-4">
                <div class="flex-1">
                    <input type="text" 
                           placeholder="Rechercher un bureau de vote..." 
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200">
                </div>
                <div class="flex gap-2">
                    <select class="px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200">
                        <option value="">Tous les lieux</option>
                        @foreach($votingPlaces as $place)
                            @php
                                $isAssigned = auth()->user()->getAssignedVotingPlaces($election->id)->pluck('id')->contains($place->id);
                            @endphp
                            @if($isAssigned)
                                <option value="{{ $place->id }}">{{ $place->name }}</option>
                            @endif
                        @endforeach
                    </select>
                    @php
                        $user = auth()->user();
                        $primaryRole = $user->getPrimaryRole($election->id);
                    @endphp
                    @if($primaryRole === 'region_supervisor')
                    <select class="px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200">
                        <option value="">Tous les départements</option>
                        @foreach($user->getAssignedDepartments($election->id) as $department)
                            <option value="{{ $department->id }}">{{ $department->name }}</option>
                        @endforeach
                    </select>
                    @elseif($primaryRole === 'department_supervisor')
                    <select class="px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200">
                        <option value="">Toutes les communes</option>
                        @foreach($user->getAssignedCommunes($election->id) as $commune)
                            <option value="{{ $commune->id }}">{{ $commune->name }}</option>
                        @endforeach
                    </select>
                    @elseif($primaryRole === 'sous_prefecture_supervisor')
                    <select class="px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200">
                        <option value="">Toutes les sous-préfectures</option>
                        @foreach($user->getAssignedSousPrefectures($election->id) as $sousPrefecture)
                            <option value="{{ $sousPrefecture->id }}">{{ $sousPrefecture->name }}</option>
                        @endforeach
                    </select>
                    @endif
                </div>
            </div>
@endif
            <div class="flex gap-2">
                @if(auth()->user()->isAdmin())
                <button class="px-4 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl font-medium transition-all duration-200">
                    <i class="fas fa-filter mr-2"></i>Filtrer
                </button>
                <button class="px-4 py-3 bg-green-600 hover:bg-green-700 text-white rounded-xl font-medium transition-all duration-200">
                    <i class="fas fa-download mr-2"></i>Exporter
                </button>
                @else
                <button class="px-4 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl font-medium transition-all duration-200">
                    <i class="fas fa-search mr-2"></i>Rechercher
                </button>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Liste des bureaux de vote -->
<div class="metro-card">
    <div class="px-6 py-5 border-b border-gray-200">
        <h3 class="text-xl font-semibold text-gray-900">Bureaux de vote ({{ $votingOffices->total() }})</h3>
    </div>
    
    @if($votingOffices->count() > 0)
    <div class="divide-y divide-gray-200">
        @foreach($votingOffices as $office)
        <div class="p-4 sm:p-6 hover:bg-gray-50 transition-colors duration-200">
            <div class="flex items-start justify-between">
                <div class="flex items-start">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-green-100 rounded-xl flex items-center justify-center mr-3 sm:mr-4">
                        <i class="fas fa-vote-yea text-green-600"></i>
                    </div>
                    <div class="flex-1">
                        <h4 class="text-lg font-semibold text-gray-900 mb-2">{{ $office->name }}</h4>
                        <div class="flex flex-wrap items-center gap-3 sm:gap-4 text-sm text-gray-600 mb-3">
                            <span class="flex items-center">
                                <i class="fas fa-map-marker-alt mr-2"></i>
                                {{ $office->votingPlace->name }}
                            </span>
                            <span class="flex items-center">
                                <i class="fas fa-map-marker-alt mr-2"></i>
                                {{ $office->votingPlace->address }}
                            </span>
                            @if($office->votingPlace->commune)
                            <span class="flex items-center">
                                <i class="fas fa-building mr-2"></i>
                                {{ $office->votingPlace->commune->name }}
                            </span>
                            @endif
                        </div>
                        @php
                            // Calculer les statistiques depuis les résultats
                            $officeResults = $office->votingResults()->latest()->first();
                            $registeredVoters = $officeResults ? $officeResults->total_registered_voters : ($office->registered_voters ?? 0);
                            $totalVoters = $officeResults ? $officeResults->total_voters : 0;
                            $validVotes = $officeResults ? $officeResults->total_valid_votes : 0;
                        @endphp
                        <div class="grid grid-cols-3 gap-3 sm:gap-4 text-sm">
                            <div class="bg-blue-50 px-3 py-2 rounded-lg">
                                <div class="flex items-center">
                                    <i class="fas fa-user-check text-blue-600 mr-2"></i>
                                    <span class="font-medium">{{ $registeredVoters }} inscrits</span>
                                </div>
                            </div>
                            <div class="bg-orange-50 px-3 py-2 rounded-lg">
                                <div class="flex items-center">
                                    <i class="fas fa-vote-yea text-orange-600 mr-2"></i>
                                    <span class="font-medium">{{ $totalVoters }} votants</span>
                                </div>
                            </div>
                            <div class="bg-green-50 px-3 py-2 rounded-lg">
                                <div class="flex items-center">
                                    <i class="fas fa-check-circle text-green-600 mr-2"></i>
                                    <span class="font-medium">{{ $validVotes }} valides</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs sm:text-sm font-medium {{ $office->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        <i class="fas fa-circle mr-2 text-xs"></i>
                        {{ $office->is_active ? 'Actif' : 'Inactif' }}
                    </span>
                    <div class="flex gap-2">
                        @if($office->votingResults->count() > 0)
                        <a href="{{ route('elections.office-results', [$election, $office]) }}" 
                           class="p-2 text-purple-600 hover:bg-purple-100 rounded-lg transition-colors duration-200"
                           title="Voir les résultats">
                            <i class="fas fa-chart-bar"></i>
                        </a>
                        @endif
                        @if($election->isResultsEntryEnabled())
                        <a href="{{ route('elections.create-office-results', [$election, $office]) }}" 
                           class="p-2 text-green-600 hover:bg-green-100 rounded-lg transition-colors duration-200"
                           title="Saisir les résultats">
                            <i class="fas fa-vote-yea"></i>
                        </a>
                        @endif
                        @if(auth()->user()->canEditVotingOffices($election))
                            <button onclick="editVotingOffice({{ $office->id }})" 
                                    class="p-2 text-blue-600 hover:bg-blue-100 rounded-lg transition-colors duration-200"
                                    title="Modifier le bureau">
                                <i class="fas fa-edit"></i>
                            </button>
                        @endif
                        @if(auth()->user()->canDeleteVotingOffices($election))
                            <button onclick="deleteVotingOffice({{ $office->id }})" 
                                    class="p-2 text-red-600 hover:bg-red-100 rounded-lg transition-colors duration-200"
                                    title="Supprimer le bureau">
                                <i class="fas fa-trash"></i>
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    
    <!-- Pagination Responsive -->
    <div class="px-4 sm:px-6 py-4 border-t border-gray-200 bg-white">
        <div class="flex flex-col sm:flex-row justify-between items-center gap-3 sm:gap-4">
            <!-- Info de pagination -->
            <div class="text-sm text-gray-700 order-2 sm:order-1 text-center sm:text-left">
                Affichage de {{ $votingOffices->firstItem() ?? 0 }} à {{ $votingOffices->lastItem() ?? 0 }} 
                sur {{ $votingOffices->total() }} résultats
            </div>
            
            <!-- Pagination avec overflow -->
            <div class="order-1 sm:order-2 w-full sm:w-auto">
                <div class="overflow-x-auto">
                    <div class="min-w-max">
                        {{ $votingOffices->links('pagination::tailwind') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="p-12 text-center">
        <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-vote-yea text-gray-400 text-3xl"></i>
        </div>
        <h3 class="text-lg font-medium text-gray-900 mb-2">Aucun bureau de vote</h3>
        <p class="text-gray-500 mb-6">Commencez par créer votre premier bureau de vote pour cette élection.</p>
        @if(auth()->user()->canCreateVotingOffices($election))
            @if(request('voting_place_id'))
                <a href="{{ route('elections.voting-offices.create', [$election, request('voting_place_id')]) }}" 
                   class="px-6 py-3 bg-green-600 hover:bg-green-700 text-white rounded-xl font-medium transition-all duration-200">
                    <i class="fas fa-plus mr-2"></i>Créer le premier bureau
                </a>
            @else
                <button onclick="openVotingOfficeModal()" 
                        class="px-6 py-3 bg-green-600 hover:bg-green-700 text-white rounded-xl font-medium transition-all duration-200">
                    <i class="fas fa-plus mr-2"></i>Créer le premier bureau
                </button>
            @endif
        @else
            <div class="px-6 py-3 bg-gray-100 text-gray-500 rounded-xl font-medium">
                <i class="fas fa-lock mr-2"></i>Permissions insuffisantes
            </div>
        @endif
    </div>
    @endif
</div>

<!-- Modal de création/édition de bureau de vote -->
<div x-data="votingOfficeModal()" 
     x-show="show" 
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 z-50 overflow-y-auto"
     style="display: none;">
    
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm" @click="show = false"></div>
    
    <!-- Modal Container -->
    <div class="flex min-h-full items-center justify-center p-4">
        <div class="relative w-full max-w-2xl">
            <!-- Modal Content -->
            <div class="metro-card overflow-hidden">
                <!-- Header -->
                <div class="bg-gradient-to-r from-green-600 to-teal-600 px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-white bg-opacity-20 rounded-xl flex items-center justify-center mr-3">
                                <i class="fas fa-vote-yea text-white text-lg"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-white" x-text="isEdit ? 'Modifier le bureau' : 'Nouveau bureau de vote'"></h3>
                                <p class="text-green-100 text-sm" x-text="isEdit ? 'Modifier les informations du bureau' : 'Créer un nouveau bureau de vote'"></p>
                            </div>
                        </div>
                        <button @click="show = false" 
                                class="text-white hover:text-green-200 transition-colors duration-200">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>
                </div>

                <!-- Form -->
                <form @submit.prevent="submitForm()" class="p-4 sm:p-6">
                    <div class="space-y-6">
                        <!-- Lieu de vote -->
                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-map-marker-alt text-green-600 mr-2"></i>Lieu de vote *
                            </label>
                            <select x-model="form.voting_place_id"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200"
                                    required>
                                <option value="">Sélectionner un lieu de vote</option>
                                @foreach($votingPlaces as $place)
                                    <option value="{{ $place->id }}">{{ $place->name }} - {{ $place->address }}</option>
                                @endforeach
                            </select>
                            <div x-show="errors.voting_place_id" class="mt-1 text-sm text-red-600" x-text="errors.voting_place_id"></div>
                        </div>

                        <!-- Nom du bureau -->
                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-vote-yea text-blue-600 mr-2"></i>Nom du bureau *
                            </label>
                            <input type="text" 
                                   x-model="form.name"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200"
                                   placeholder="Ex: Bureau 1"
                                   required>
                            <div x-show="errors.name" class="mt-1 text-sm text-red-600" x-text="errors.name"></div>
                        </div>

                        <!-- Code du bureau -->
                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-hashtag text-purple-600 mr-2"></i>Code du bureau
                            </label>
                            <input type="text" 
                                   x-model="form.code"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200"
                                   placeholder="Ex: BV001">
                        </div>

                        <!-- Capacité et électeurs inscrits -->
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-2 gap-3 sm:gap-4">
                            <div>
                                <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-users text-blue-600 mr-2"></i>Capacité maximale
                                </label>
                                <input type="number" 
                                       x-model="form.max_voters"
                                       min="1"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200"
                                       placeholder="Ex: 500 (optionnel)">
                                <div x-show="errors.max_voters" class="mt-1 text-sm text-red-600" x-text="errors.max_voters"></div>
                            </div>
                            <div>
                                <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-user-check text-green-600 mr-2"></i>Électeurs inscrits
                                </label>
                                <input type="number" 
                                       x-model="form.registered_voters"
                                       min="0"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200"
                                       placeholder="Ex: 450 (optionnel)">
                                <div x-show="errors.registered_voters" class="mt-1 text-sm text-red-600" x-text="errors.registered_voters"></div>
                            </div>
                        </div>

                        <!-- Description -->
                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-align-left text-gray-600 mr-2"></i>Description
                            </label>
                            <textarea x-model="form.description"
                                      rows="3"
                                      class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200"
                                      placeholder="Description du bureau de vote..."></textarea>
                        </div>

                        <!-- Statut -->
                        <div class="flex items-center">
                            <input type="checkbox" 
                                   x-model="form.is_active"
                                   class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded">
                            <label class="ml-2 block text-sm text-gray-700">
                                Bureau de vote actif
                            </label>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center justify-end space-x-3 mt-8 pt-6 border-t border-gray-200">
                        <button type="button" 
                                @click="show = false"
                                class="px-6 py-3 text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl font-medium transition-colors duration-200">
                            <i class="fas fa-times mr-2"></i>Annuler
                        </button>
                        <button type="submit" 
                                :disabled="loading"
                                class="px-6 py-3 bg-gradient-to-r from-green-600 to-teal-600 text-white rounded-xl font-medium hover:from-green-700 hover:to-teal-700 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-200">
                            <i class="fas fa-save mr-2" x-show="!loading"></i>
                            <i class="fas fa-spinner fa-spin mr-2" x-show="loading"></i>
                            <span x-text="loading ? 'Enregistrement...' : (isEdit ? 'Modifier' : 'Créer le bureau')"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Fonction Alpine.js pour le modal
function votingOfficeModal() {
    return {
        show: false,
        loading: false,
        isEdit: false,
        form: {
            name: '',
            code: '',
            voting_place_id: '',
            max_voters: '',
            registered_voters: '',
            description: '',
            is_active: true
        },
        errors: {},
        
        open() {
            this.show = true;
            this.resetForm();
        },
        
        openEdit(votingOffice) {
            this.isEdit = true;
            this.show = true;
            this.form = {
                id: votingOffice.id,
                name: votingOffice.name || '',
                code: votingOffice.code || '',
                voting_place_id: votingOffice.voting_place_id || '',
                max_voters: votingOffice.max_voters || '',
                registered_voters: votingOffice.registered_voters || '',
                description: votingOffice.description || '',
                is_active: votingOffice.is_active
            };
            this.errors = {};
        },
        
        close() {
            this.show = false;
            this.resetForm();
        },
        
        resetForm() {
            this.isEdit = false;
            this.form = {
                name: '',
                code: '',
                voting_place_id: '',
                max_voters: '',
                registered_voters: '',
                description: '',
                is_active: true
            };
            this.errors = {};
            this.loading = false;
        },
        
        async submitForm() {
            this.loading = true;
            this.errors = {};
            
            // Validation côté client
            if (!this.form.name) {
                this.errors.name = 'Le nom du bureau est requis';
                this.loading = false;
                return;
            }
            
            if (!this.form.voting_place_id) {
                this.errors.voting_place_id = 'Le lieu de vote est requis';
                this.loading = false;
                return;
            }
            
            // Validation optionnelle pour les chiffres
            if (this.form.max_voters && this.form.max_voters < 1) {
                this.errors.max_voters = 'Le nombre maximum d\'électeurs doit être supérieur à 0';
                this.loading = false;
                return;
            }
            
            if (this.form.registered_voters && this.form.registered_voters < 0) {
                this.errors.registered_voters = 'Le nombre d\'électeurs inscrits ne peut pas être négatif';
                this.loading = false;
                return;
            }
            
            
            try {
                const url = this.isEdit
                    ? `/api/voting-offices/${this.form.id}`
                    : '/api/voting-offices';
                
                const method = this.isEdit ? 'PUT' : 'POST';
                
                const response = await fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        ...this.form,
                        election_id: {{ $election->id }}
                    })
                });
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const data = await response.json();
                
                if (data.success) {
                    this.close();
                    window.location.reload();
                } else {
                    this.errors = data.errors || {};
                }
            } catch (error) {
                console.error('Erreur:', error);
                alert('Une erreur est survenue lors de l\'enregistrement du bureau de vote');
            } finally {
                this.loading = false;
            }
        }
    };
}

// Fonctions globales
function openVotingOfficeModal() {
    const modal = document.querySelector('[x-data*="votingOfficeModal"]');
    if (modal) {
        modal._x_dataStack[0].open();
    }
}

async function editVotingOffice(id) {
    try {
        const response = await fetch(`/api/voting-offices/${id}`, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const data = await response.json();
        
        if (data.success) {
            const modal = document.querySelector('[x-data*="votingOfficeModal"]');
            if (modal) {
                modal._x_dataStack[0].openEdit(data.votingOffice);
            }
        } else {
            alert('Erreur lors du chargement des données du bureau de vote');
        }
    } catch (error) {
        console.error('Erreur:', error);
        alert('Une erreur est survenue lors du chargement des données');
    }
}

async function deleteVotingOffice(id) {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce bureau de vote ? Cette action supprimera également tous les résultats de vote associés.')) {
        try {
            const response = await fetch(`/api/voting-offices/${id}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            const data = await response.json();
            
            if (data.success) {
                window.location.reload();
            } else {
                alert('Erreur lors de la suppression du bureau de vote: ' + data.message);
            }
        } catch (error) {
            console.error('Erreur:', error);
            alert('Une erreur est survenue lors de la suppression');
        }
    }
}
</script>
@endsection
