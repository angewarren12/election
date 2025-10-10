@extends('layouts.dashboard-v2')

@section('title', 'Détails du Département')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- En-tête avec informations du département -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $department->name }}</h1>
                <p class="text-sm text-gray-600 mt-1">
                    <span class="font-semibold">Code:</span> {{ $department->code }}
                </p>
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('hierarchy.departments') }}" 
                   class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>Retour
                </a>
            </div>
        </div>

        <!-- Hiérarchie géographique -->
        <div class="bg-gray-50 rounded-lg p-4 mb-4">
            <h3 class="text-sm font-semibold text-gray-700 mb-2">Hiérarchie géographique</h3>
            <div class="flex items-center space-x-2 text-sm text-gray-600">
                <span class="font-medium">{{ $department->region->name }}</span>
                <i class="fas fa-chevron-right text-gray-400"></i>
                <span class="font-medium text-blue-600">{{ $department->name }}</span>
            </div>
        </div>

        <!-- Statistiques générales -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-blue-50 rounded-lg p-4">
                <div class="flex items-center">
                    <div class="p-2 bg-blue-100 rounded-lg">
                        <i class="fas fa-city text-blue-600"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-600">Sous-Préfectures</p>
                        <p class="text-2xl font-bold text-blue-600">{{ $totalSousPrefectures }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-purple-50 rounded-lg p-4">
                <div class="flex items-center">
                    <div class="p-2 bg-purple-100 rounded-lg">
                        <i class="fas fa-building text-purple-600"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-600">Communes</p>
                        <p class="text-2xl font-bold text-purple-600">{{ $totalCommunes }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-green-50 rounded-lg p-4">
                <div class="flex items-center">
                    <div class="p-2 bg-green-100 rounded-lg">
                        <i class="fas fa-map-marker-alt text-green-600"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-600">Lieux de Vote</p>
                        <p class="text-2xl font-bold text-green-600">{{ $totalVotingPlaces }}</p>
                        <p class="text-xs text-gray-500">
                            {{ $totalVotingPlacesCommunes }} communes + {{ $totalVotingPlacesSousPrefectures }} sous-préfectures
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-orange-50 rounded-lg p-4">
                <div class="flex items-center">
                    <div class="p-2 bg-orange-100 rounded-lg">
                        <i class="fas fa-vote-yea text-orange-600"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-600">Bureaux de Vote</p>
                        <p class="text-2xl font-bold text-orange-600">{{ $totalVotingOffices }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Section Communes et Sous-Préfectures -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Section Communes (Gauche) -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-bold text-gray-900">
                    <i class="fas fa-building text-purple-600 mr-2"></i>
                    Communes ({{ $totalCommunes }})
                </h2>
                <a href="{{ route('hierarchy.departments.communes.create', $department) }}" 
                   class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                    <i class="fas fa-plus mr-2"></i>Ajouter
                </a>
            </div>

            @if($totalCommunes > 0)
            <div class="space-y-4">
                @foreach($department->communes as $commune)
                <div class="metro-card rounded-2xl p-6 card-hover" x-data="{ showActions: false }">
                    <!-- Commune Header -->
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex-1">
                            <h3 class="text-lg font-bold text-gray-900 mb-1">{{ $commune->name }}</h3>
                            <p class="text-sm text-gray-600">Code: {{ $commune->code }}</p>
                        </div>
                        <div class="relative">
                            <button @click="showActions = !showActions" 
                                    class="p-2 text-gray-400 hover:text-gray-600 rounded-lg hover:bg-gray-100 transition-colors duration-200">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                            
                            <!-- Actions Dropdown -->
                            <div x-show="showActions" 
                                 @click.away="showActions = false"
                                 x-transition:enter="transition ease-out duration-100"
                                 x-transition:enter-start="transform opacity-0 scale-95"
                                 x-transition:enter-end="transform opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-75"
                                 x-transition:leave-start="transform opacity-100 scale-100"
                                 x-transition:leave-end="transform opacity-0 scale-95"
                                 class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg ring-1 ring-black ring-opacity-5 z-10">
                                <div class="py-1">
                                    <a href="{{ route('hierarchy.communes.show', $commune) }}" 
                                       class="flex items-center w-full px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        <i class="fas fa-eye mr-3 text-blue-500"></i>Voir détails
                                    </a>
                                    <a href="{{ route('hierarchy.communes.voting-places.create', $commune) }}" 
                                       class="flex items-center w-full px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        <i class="fas fa-plus mr-3 text-green-500"></i>Ajouter lieu
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Commune Info -->
                    <div class="space-y-3 mb-4">
                        @if($commune->description)
                        <p class="text-sm text-gray-600 line-clamp-2">{{ $commune->description }}</p>
                        @endif
                        
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-map-marker-alt mr-2 text-purple-500"></i>
                            <span>{{ $commune->votingPlaces->count() }} lieu(x) de vote</span>
                        </div>
                        
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-vote-yea mr-2 text-orange-500"></i>
                            <span>{{ $commune->votingPlaces->sum(function($vp) { return $vp->votingOffices->count(); }) }} bureau(x)</span>
                        </div>
                    </div>

                    <!-- Status Badge -->
                    <div class="flex items-center justify-between">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $commune->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            <div class="w-2 h-2 rounded-full mr-2 {{ $commune->is_active ? 'bg-green-400' : 'bg-red-400' }}"></div>
                            {{ $commune->is_active ? 'Active' : 'Inactive' }}
                        </span>
                        
                        <a href="{{ route('hierarchy.communes.show', $commune) }}" 
                           class="text-purple-600 hover:text-purple-800 text-sm font-medium">
                            Voir détails <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-building text-4xl mb-4"></i>
                <p>Aucune commune dans ce département</p>
            </div>
            @endif
        </div>

        <!-- Section Sous-Préfectures (Droite) -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-bold text-gray-900">
                    <i class="fas fa-city text-blue-600 mr-2"></i>
                    Sous-Préfectures ({{ $totalSousPrefectures }})
                </h2>
                <a href="{{ route('hierarchy.departments.sous-prefectures.create', $department) }}" 
                   class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                    <i class="fas fa-plus mr-2"></i>Ajouter
                </a>
            </div>

            @if($department->sousPrefectures->count() > 0)
            <div class="space-y-4">
                @foreach($department->sousPrefectures as $sousPrefecture)
                <div class="metro-card rounded-2xl p-6 card-hover" x-data="{ showActions: false }">
                    <!-- Sous-Prefecture Header -->
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex-1">
                            <h3 class="text-lg font-bold text-gray-900 mb-1">{{ $sousPrefecture->name }}</h3>
                            <p class="text-sm text-gray-600">Code: {{ $sousPrefecture->code }}</p>
                        </div>
                        <div class="relative">
                            <button @click="showActions = !showActions" 
                                    class="p-2 text-gray-400 hover:text-gray-600 rounded-lg hover:bg-gray-100 transition-colors duration-200">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                            
                            <!-- Actions Dropdown -->
                            <div x-show="showActions" 
                                 @click.away="showActions = false"
                                 x-transition:enter="transition ease-out duration-100"
                                 x-transition:enter-start="transform opacity-0 scale-95"
                                 x-transition:enter-end="transform opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-75"
                                 x-transition:leave-start="transform opacity-100 scale-100"
                                 x-transition:leave-end="transform opacity-0 scale-95"
                                 class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg ring-1 ring-black ring-opacity-5 z-10">
                                <div class="py-1">
                                    <a href="{{ route('hierarchy.sous-prefectures.details', $sousPrefecture) }}" 
                                       class="flex items-center w-full px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        <i class="fas fa-eye mr-3 text-blue-500"></i>Voir détails
                                    </a>
                                    <a href="{{ route('hierarchy.sous-prefectures.voting-places.create', $sousPrefecture) }}" 
                                       class="flex items-center w-full px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        <i class="fas fa-plus mr-3 text-green-500"></i>Ajouter lieu
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sous-Prefecture Info -->
                    <div class="space-y-3 mb-4">
                        @if($sousPrefecture->description)
                        <p class="text-sm text-gray-600 line-clamp-2">{{ $sousPrefecture->description }}</p>
                        @endif
                        
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-map-marker-alt mr-2 text-blue-500"></i>
                            <span>{{ $sousPrefecture->votingPlaces->count() }} lieu(x) de vote</span>
                        </div>
                        
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-vote-yea mr-2 text-green-500"></i>
                            <span>{{ $sousPrefecture->votingPlaces->sum(function($vp) { return $vp->votingOffices->count(); }) }} bureau(x)</span>
                        </div>
                    </div>

                    <!-- Status Badge -->
                    <div class="flex items-center justify-between">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $sousPrefecture->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            <div class="w-2 h-2 rounded-full mr-2 {{ $sousPrefecture->is_active ? 'bg-green-400' : 'bg-red-400' }}"></div>
                            {{ $sousPrefecture->is_active ? 'Active' : 'Inactive' }}
                        </span>
                        
                        <a href="{{ route('hierarchy.sous-prefectures.details', $sousPrefecture) }}" 
                           class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                            Voir détails <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-city text-4xl mb-4"></i>
                <p>Aucune sous-préfecture dans ce département</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection