@extends('layouts.dashboard-v2')

@section('title', 'Détails de la Sous-Préfecture - ' . $sousPrefecture->name)

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="space-y-6">
    <!-- En-tête avec breadcrumb -->
    <div class="space-y-4">
        <nav class="flex overflow-x-auto" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 sm:space-x-2 md:space-x-3 min-w-max">
                <li class="inline-flex items-center flex-shrink-0">
                    <a href="{{ route('hierarchy.index') }}" class="text-gray-700 hover:text-blue-600 text-sm sm:text-base">
                        <i class="fas fa-home mr-1 sm:mr-2"></i>
                        <span class="hidden sm:inline">Hiérarchie</span>
                        <span class="sm:hidden">H</span>
                    </a>
                </li>
                @if($sousPrefecture->department)
                    @if($sousPrefecture->department->region)
                    <li class="flex-shrink-0">
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-1 sm:mx-2"></i>
                            <a href="{{ route('hierarchy.regions.show', $sousPrefecture->department->region) }}" class="text-gray-700 hover:text-blue-600 text-sm sm:text-base truncate max-w-20 sm:max-w-none">{{ $sousPrefecture->department->region->name }}</a>
                        </div>
                    </li>
                    @endif
                    <li class="flex-shrink-0">
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-1 sm:mx-2"></i>
                            <a href="{{ route('hierarchy.departments.show', $sousPrefecture->department) }}" class="text-gray-700 hover:text-blue-600 text-sm sm:text-base truncate max-w-20 sm:max-w-none">{{ $sousPrefecture->department->name }}</a>
                        </div>
                    </li>
                @endif
                <li class="flex-shrink-0">
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400 mx-1 sm:mx-2"></i>
                        <a href="{{ route('hierarchy.sous-prefectures') }}" class="text-gray-700 hover:text-blue-600 text-sm sm:text-base">
                            <span class="hidden sm:inline">Sous-Préfectures</span>
                            <span class="sm:hidden">Sous-Préf.</span>
                        </a>
                    </div>
                </li>
                <li aria-current="page" class="flex-shrink-0">
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400 mx-1 sm:mx-2"></i>
                        <span class="text-gray-500 text-sm sm:text-base truncate max-w-20 sm:max-w-none">{{ $sousPrefecture->name }}</span>
                    </div>
                </li>
            </ol>
        </nav>
        
        <!-- Titre et boutons alignés -->
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 sm:gap-4">
            <div class="flex-1">
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">SOUS-PRÉFECTURE DE {{ $sousPrefecture->name }}</h1>
                <p class="mt-2 text-sm sm:text-base text-gray-600">Code: {{ $sousPrefecture->code }}</p>
                @if($sousPrefecture->department)
                    <p class="mt-1 text-sm sm:text-base text-gray-600">
                        Département: {{ $sousPrefecture->department->name }}
                    </p>
                @endif
                @if($sousPrefecture->description)
                    <p class="mt-2 text-sm sm:text-base text-gray-700">{{ $sousPrefecture->description }}</p>
                @endif
            </div>
            
            <div class="flex flex-col sm:flex-row gap-2 sm:gap-3">
                <a href="{{ route('hierarchy.sous-prefectures.voting-places.create', $sousPrefecture) }}" 
                   class="flex items-center justify-center px-3 sm:px-4 py-2 sm:py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-xl transition-colors duration-200 text-sm sm:text-base">
                    <i class="fas fa-plus mr-1 sm:mr-2"></i>
                    <span class="hidden sm:inline">Créer un lieu de vote</span>
                    <span class="sm:hidden">Nouveau lieu</span>
                </a>
                @if($sousPrefecture->department)
                    <a href="{{ route('hierarchy.departments.show', $sousPrefecture->department) }}" 
                       class="flex items-center justify-center px-3 sm:px-4 py-2 sm:py-2 text-gray-600 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors duration-200 text-sm sm:text-base">
                        <i class="fas fa-arrow-left mr-1 sm:mr-2"></i>
                        <span class="hidden sm:inline">Retour au département</span>
                        <span class="sm:hidden">Retour</span>
                    </a>
                @else
                    <a href="{{ route('hierarchy.sous-prefectures') }}" 
                       class="flex items-center justify-center px-3 sm:px-4 py-2 sm:py-2 text-gray-600 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors duration-200 text-sm sm:text-base">
                        <i class="fas fa-arrow-left mr-1 sm:mr-2"></i>
                        <span class="hidden sm:inline">Retour aux sous-préfectures</span>
                        <span class="sm:hidden">Retour</span>
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Statistiques de la sous-préfecture -->
    <div class="grid grid-cols-2 sm:grid-cols-2 gap-4 sm:gap-6">
        <div class="metro-card">
            <div class="p-4 sm:p-6">
                <div class="flex items-center">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-red-100 rounded-xl flex items-center justify-center mr-3 sm:mr-4">
                        <i class="fas fa-map-marker-alt text-red-600 text-sm sm:text-xl"></i>
                    </div>
                    <div>
                        <p class="text-xs sm:text-sm font-medium text-gray-500">Lieux de vote</p>
                        <p class="text-lg sm:text-2xl font-bold text-gray-900">{{ $totalVotingPlaces }}</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="metro-card">
            <div class="p-4 sm:p-6">
                <div class="flex items-center">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-indigo-100 rounded-xl flex items-center justify-center mr-3 sm:mr-4">
                        <i class="fas fa-vote-yea text-indigo-600 text-sm sm:text-xl"></i>
                    </div>
                    <div>
                        <p class="text-xs sm:text-sm font-medium text-gray-500">Bureaux de vote</p>
                        <p class="text-lg sm:text-2xl font-bold text-gray-900">{{ $totalVotingOffices }}</p>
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
                Lieux de vote de la sous-préfecture {{ $sousPrefecture->name }}
            </h2>
        </div>
        
        <div class="p-6">
            @if($sousPrefecture->votingPlaces->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($sousPrefecture->votingPlaces as $votingPlace)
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
                                <div class="flex space-x-2">
                                    <a href="{{ route('hierarchy.sous-prefectures.voting-places.edit', [$sousPrefecture, $votingPlace]) }}?redirect_to_sous_prefecture={{ $sousPrefecture->id }}" 
                                       class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center">
                                        <i class="fas fa-edit mr-1"></i>Modifier
                                    </a>
                                    <form action="{{ route('hierarchy.sous-prefectures.voting-places.destroy', [$sousPrefecture, $votingPlace]) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce lieu de vote ? Cette action supprimera tous les bureaux de vote et résultats associés et est irréversible.')">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="redirect_to_sous_prefecture" value="{{ $sousPrefecture->id }}">
                                        <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium flex items-center">
                                            <i class="fas fa-trash mr-1"></i>Supprimer
                                        </button>
                                    </form>
                                </div>
                                @if($votingPlace->election)
                                    <a href="{{ route('elections.voting-places', ['election' => $votingPlace->election, 'voting_place_id' => $votingPlace->id, 'from' => 'sous-prefecture', 'sous_prefecture_id' => $sousPrefecture->id]) }}" 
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
                    <p class="text-gray-600 mb-6">Cette sous-préfecture ne contient pas encore de lieux de vote.</p>
                    <a href="{{ route('hierarchy.sous-prefectures.voting-places.create', $sousPrefecture) }}" 
                       class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-xl transition-colors duration-200">
                        <i class="fas fa-plus mr-2"></i>Créer un lieu de vote
                    </a>
                </div>
            @endif
        </div>
    </div>
    </div>

    <!-- Lieux de vote directs de la sous-prefecture -->
    @if($sousPrefecture->votingPlaces->count() > 0)
    <div class="bg-white rounded-lg shadow-md p-4 sm:p-6 mb-6">
        <h2 class="text-lg sm:text-xl font-bold text-gray-900 mb-4">
            <i class="fas fa-map-marker-alt text-blue-600 mr-1 sm:mr-2 text-sm sm:text-base"></i>
            Lieux de Vote ({{ $sousPrefecture->votingPlaces->count() }})
        </h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4">
            @foreach($sousPrefecture->votingPlaces as $votingPlace)
            <div class="border rounded-lg p-3 sm:p-4 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="font-semibold text-gray-900 text-sm sm:text-base">{{ $votingPlace->name }}</h3>
                    <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full flex-shrink-0">
                        Direct
                    </span>
                </div>
                <p class="text-xs sm:text-sm text-gray-600 mb-2">{{ $votingPlace->address }}</p>
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1 sm:gap-0 text-xs sm:text-sm">
                    <span class="text-gray-500">
                        <i class="fas fa-building mr-1"></i>
                        {{ $votingPlace->votingOffices->count() }} bureau(s)
                    </span>
                    <span class="text-gray-500">
                        <i class="fas fa-vote-yea mr-1"></i>
                        {{ $votingPlace->votingOffices->sum('voters_count') }} inscrits
                    </span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

</div>
@endsection