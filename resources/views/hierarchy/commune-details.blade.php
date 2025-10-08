@extends('layouts.dashboard-v2')

@section('title', 'Détails de la Commune - ' . $commune->name)

@section('content')
<div class="space-y-6">
    <!-- En-tête avec breadcrumb -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <nav class="flex mb-4" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="{{ route('hierarchy.index') }}" class="text-gray-700 hover:text-blue-600">
                            <i class="fas fa-home mr-2"></i>Hiérarchie
                        </a>
                    </li>
                    @if($commune->sousPrefecture)
                        @if($commune->sousPrefecture->department)
                            @if($commune->sousPrefecture->department->region)
                            <li>
                                <div class="flex items-center">
                                    <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                                    <a href="{{ route('hierarchy.regions.show', $commune->sousPrefecture->department->region) }}" class="text-gray-700 hover:text-blue-600">{{ $commune->sousPrefecture->department->region->name }}</a>
                                </div>
                            </li>
                            @endif
                            <li>
                                <div class="flex items-center">
                                    <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                                    <a href="{{ route('hierarchy.departments.show', $commune->sousPrefecture->department) }}" class="text-gray-700 hover:text-blue-600">{{ $commune->sousPrefecture->department->name }}</a>
                                </div>
                            </li>
                        @endif
                        <li>
                            <div class="flex items-center">
                                <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                                <a href="{{ route('hierarchy.sous-prefectures.show', $commune->sousPrefecture) }}" class="text-gray-700 hover:text-blue-600">{{ $commune->sousPrefecture->name }}</a>
                            </div>
                        </li>
                    @endif
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <a href="{{ route('hierarchy.communes') }}" class="text-gray-700 hover:text-blue-600">Communes</a>
                        </div>
                    </li>
                    <li aria-current="page">
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <span class="text-gray-500">{{ $commune->name }}</span>
                        </div>
                    </li>
                </ol>
            </nav>
            
            <h1 class="text-3xl font-bold text-gray-900">{{ $commune->name }}</h1>
            <p class="mt-2 text-gray-600">Code: {{ $commune->code }}</p>
            @if($commune->sousPrefecture)
                <p class="mt-1 text-gray-600">
                    Sous-préfecture: {{ $commune->sousPrefecture->name }}
                    @if($commune->sousPrefecture->department)
                        - Département: {{ $commune->sousPrefecture->department->name }}
                    @endif
                </p>
            @endif
            @if($commune->description)
                <p class="mt-2 text-gray-700">{{ $commune->description }}</p>
            @endif
        </div>
        
        <div class="mt-4 sm:mt-0 flex space-x-3">
            <a href="{{ route('hierarchy.communes.voting-places.create', $commune) }}" 
               class="flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-xl transition-colors duration-200">
                <i class="fas fa-plus mr-2"></i>Créer un lieu de vote
            </a>
            @if($commune->sousPrefecture)
                <a href="{{ route('hierarchy.sous-prefectures.show', $commune->sousPrefecture) }}" 
                   class="flex items-center px-4 py-2 text-gray-600 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors duration-200">
                    <i class="fas fa-arrow-left mr-2"></i>Retour à la sous-préfecture
                </a>
            @elseif($commune->sousPrefecture && $commune->sousPrefecture->department)
                <a href="{{ route('hierarchy.departments.show', $commune->sousPrefecture->department) }}" 
                   class="flex items-center px-4 py-2 text-gray-600 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors duration-200">
                    <i class="fas fa-arrow-left mr-2"></i>Retour au département
                </a>
            @else
                <a href="{{ route('hierarchy.communes') }}" 
                   class="flex items-center px-4 py-2 text-gray-600 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors duration-200">
                    <i class="fas fa-arrow-left mr-2"></i>Retour aux communes
                </a>
            @endif
        </div>
    </div>

    <!-- Statistiques de la commune -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="metro-card">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center mr-4">
                        <i class="fas fa-map-marker-alt text-red-600 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Lieux de vote</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $totalVotingPlaces }}</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="metro-card">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center mr-4">
                        <i class="fas fa-vote-yea text-indigo-600 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Bureaux de vote</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $totalVotingOffices }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des lieux de vote -->
    <div class="metro-card">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-xl font-semibold text-gray-900 flex items-center">
                <i class="fas fa-map-marker-alt text-red-600 mr-3"></i>
                Lieux de vote de la commune {{ $commune->name }}
            </h2>
        </div>
        
        <div class="p-6">
            @if($commune->votingPlaces->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($commune->votingPlaces as $votingPlace)
                    <div class="metro-card group hover:shadow-lg transition-all duration-300">
                        <div class="p-6">
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex-1">
                                    <h3 class="text-lg font-bold text-gray-900 mb-1">{{ $votingPlace->name }}</h3>
                                    <p class="text-sm text-gray-600">{{ $votingPlace->address }}</p>
                                </div>
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $votingPlace->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $votingPlace->is_active ? 'Actif' : 'Inactif' }}
                                </span>
                            </div>
                            
                            <div class="space-y-2 mb-4">
                                <div class="flex items-center text-sm text-gray-600">
                                    <i class="fas fa-vote-yea mr-2 text-indigo-500"></i>
                                    <span>{{ $votingPlace->votingOffices->count() }} bureau(x) de vote</span>
                                </div>
                                @if($votingPlace->description)
                                    <p class="text-sm text-gray-600 line-clamp-2">{{ $votingPlace->description }}</p>
                                @endif
                                @if($votingPlace->latitude && $votingPlace->longitude)
                                    <div class="flex items-center text-sm text-gray-600">
                                        <i class="fas fa-map-pin mr-2 text-blue-500"></i>
                                        <span>{{ $votingPlace->latitude }}, {{ $votingPlace->longitude }}</span>
                                    </div>
                                @endif
                            </div>
                            
                            <div class="flex justify-between items-center">
                                @if($votingPlace->election)
                                    <a href="{{ route('elections.voting-places', ['election' => $votingPlace->election, 'voting_place_id' => $votingPlace->id, 'from' => 'commune', 'commune_id' => $commune->id]) }}" 
                                       class="text-red-600 hover:text-red-800 text-sm font-medium">
                                        Voir dans l'élection <i class="fas fa-arrow-right ml-1"></i>
                                    </a>
                                @else
                                    <span class="text-gray-500 text-sm">Non assigné à une élection</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12">
                    <div class="mx-auto w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-map-marker-alt text-2xl text-gray-400"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Aucun lieu de vote trouvé</h3>
                    <p class="text-gray-600 mb-6">Cette commune ne contient pas encore de lieux de vote.</p>
                    <a href="{{ route('hierarchy.communes.voting-places.create', $commune) }}" 
                       class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-xl transition-colors duration-200">
                        <i class="fas fa-plus mr-2"></i>Créer un lieu de vote
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
