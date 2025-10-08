@extends('layouts.dashboard-v2')

@section('title', 'Lieux de vote - ' . $election->name)

@section('content')
<!-- En-tête -->
<div class="mb-8">
    <div class="metro-card">
        <div class="bg-gradient-to-r from-red-600 to-orange-600 px-6 py-6 rounded-t-xl">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                <div class="flex items-center mb-4 lg:mb-0">
                    <div class="w-16 h-16 bg-white bg-opacity-20 rounded-2xl flex items-center justify-center mr-4">
                        <i class="fas fa-map-marker-alt text-white text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-white mb-2">Lieux de vote</h1>
                        <p class="text-red-100">{{ $election->name }}</p>
                    </div>
                </div>
                <div class="flex flex-wrap gap-3">
                    @if(request('from') === 'commune' && request('commune_id'))
                        {{-- Retour à la commune si on vient de là --}}
                        <a href="{{ route('hierarchy.communes.show', request('commune_id')) }}" 
                           class="px-4 py-2 bg-white bg-opacity-20 hover:bg-opacity-30 text-white rounded-xl font-medium transition-all duration-200 flex items-center">
                            <i class="fas fa-arrow-left mr-2"></i>Retour à la commune
                        </a>
                    @elseif(auth()->user()->isAdmin())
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
                    
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('elections.voting-places.create', $election) }}" 
                           class="px-4 py-2 bg-white text-red-600 hover:bg-red-50 rounded-xl font-medium transition-all duration-200 flex items-center">
                            <i class="fas fa-plus mr-2"></i>Nouveau lieu
                        </a>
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

<!-- Statistiques -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="metro-card">
        <div class="p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center mr-4">
                    <i class="fas fa-map-marker-alt text-red-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Total lieux</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $votingPlaces->total() }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="metro-card">
        <div class="p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center mr-4">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Lieux actifs</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $votingPlaces->where('is_active', true)->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="metro-card">
        <div class="p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mr-4">
                    <i class="fas fa-vote-yea text-blue-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Bureaux créés</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $votingPlaces->sum(function($place) { return $place->votingOffices->count(); }) }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistiques supplémentaires -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    <div class="metro-card">
        <div class="p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center mr-4">
                    <i class="fas fa-city text-purple-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Communes avec lieux</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $communes->count() }}</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="metro-card">
        <div class="p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center mr-4">
                    <i class="fas fa-landmark text-indigo-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Sous-préfectures avec lieux</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $sousPrefectures->count() }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Barre de recherche rapide (pour tous les utilisateurs) -->
<div class="metro-card mb-6">
    <div class="p-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="flex flex-col sm:flex-row gap-4">
                <div class="flex-1">
                    <input type="text" 
                           placeholder="Rechercher un lieu de vote..." 
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all duration-200">
                </div>
                <div class="flex gap-2">
                    <select class="px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all duration-200">
                        <option value="">Tous les statuts</option>
                        <option value="active">Actif</option>
                        <option value="inactive">Inactif</option>
                    </select>
                    @if(auth()->user()->isAdmin())
                    <select class="px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all duration-200">
                        <option value="">Toutes les régions</option>
                        <!-- Options des régions -->
                    </select>
                    @endif
                </div>
            </div>
            <div class="flex gap-2">
                @if(auth()->user()->isAdmin())
                <button class="px-4 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl font-medium transition-all duration-200">
                    <i class="fas fa-filter mr-2"></i>Filtrer
                </button>
                <button class="px-4 py-3 bg-red-600 hover:bg-red-700 text-white rounded-xl font-medium transition-all duration-200">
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

<!-- Filtres détaillés (pour les admins uniquement) -->
@if(auth()->user()->isAdmin())
<div class="metro-card mb-8">
    <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-xl font-semibold text-gray-900 flex items-center">
            <i class="fas fa-filter text-red-600 mr-3"></i>
            Filtres avancés
        </h2>
        <p class="text-sm text-gray-600 mt-2">
            <i class="fas fa-info-circle mr-2"></i>
            Seules les communes et sous-préfectures ayant des lieux de vote pour cette élection sont affichées.
        </p>
    </div>
@else
<!-- Filtres géographiques (pour les superviseurs) -->
<div class="metro-card mb-8">
    <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-xl font-semibold text-gray-900 flex items-center">
            <i class="fas fa-map-marker-alt text-red-600 mr-3"></i>
            Filtres géographiques
        </h2>
        <p class="text-sm text-gray-600 mt-2">
            <i class="fas fa-info-circle mr-2"></i>
            Filtrez les lieux de vote selon votre zone d'affectation.
        </p>
        
        <!-- Information sur la zone d'affectation -->
        <div class="mt-4 p-4 bg-blue-50 border border-blue-200 rounded-xl">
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
    </div>
@endif
    
    <div class="p-6">
        <form method="GET" action="{{ route('elections.voting-places', $election) }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <!-- Champs cachés pour préserver les paramètres -->
            @if(request('voting_place_id'))
                <input type="hidden" name="voting_place_id" value="{{ request('voting_place_id') }}">
            @endif
            @if(request('from'))
                <input type="hidden" name="from" value="{{ request('from') }}">
            @endif
            @if(request('commune_id') && request('from') === 'commune')
                <input type="hidden" name="commune_id" value="{{ request('commune_id') }}">
            @endif
            
            <!-- Filtre par commune -->
            <div>
                <label for="commune_id" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-city text-red-600 mr-2"></i>Commune
                </label>
                <select id="commune_id" 
                        name="commune_id"
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors duration-200">
                    <option value="">Toutes les communes</option>
                    @forelse($communes as $commune)
                        @php
                            $isAssigned = auth()->user()->isAdmin() || 
                                         auth()->user()->getAssignedCommunes($election->id)->pluck('id')->contains($commune->id);
                        @endphp
                        @if($isAssigned)
                            <option value="{{ $commune->id }}" {{ request('commune_id') == $commune->id ? 'selected' : '' }}>
                                {{ $commune->name }}
                                @if($commune->sousPrefecture && $commune->sousPrefecture->department)
                                    - {{ $commune->sousPrefecture->department->name }}
                                @endif
                                ({{ $commune->votingPlaces->where('election_id', $election->id)->count() }} lieu{{ $commune->votingPlaces->where('election_id', $election->id)->count() > 1 ? 'x' : '' }})
                            </option>
                        @endif
                    @empty
                        <option value="" disabled>Aucune commune avec des lieux de vote</option>
                    @endforelse
                </select>
            </div>
            
            <!-- Filtre par sous-préfecture -->
            <div>
                <label for="sous_prefecture_id" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-landmark text-red-600 mr-2"></i>Sous-préfecture
                </label>
                <select id="sous_prefecture_id" 
                        name="sous_prefecture_id"
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors duration-200">
                    <option value="">Toutes les sous-préfectures</option>
                    @forelse($sousPrefectures as $sousPrefecture)
                        @php
                            $isAssigned = auth()->user()->isAdmin() || 
                                         auth()->user()->getAssignedSousPrefectures($election->id)->pluck('id')->contains($sousPrefecture->id);
                        @endphp
                        @if($isAssigned)
                            <option value="{{ $sousPrefecture->id }}" {{ request('sous_prefecture_id') == $sousPrefecture->id ? 'selected' : '' }}>
                                {{ $sousPrefecture->name }} - {{ $sousPrefecture->department->name }} ({{ $sousPrefecture->votingPlaces->where('election_id', $election->id)->count() }} lieu{{ $sousPrefecture->votingPlaces->where('election_id', $election->id)->count() > 1 ? 'x' : '' }})
                            </option>
                        @endif
                    @empty
                        <option value="" disabled>Aucune sous-préfecture avec des lieux de vote</option>
                    @endforelse
                </select>
            </div>
            
            <!-- Boutons d'action -->
            <div class="flex items-end space-x-2">
                <button type="submit" 
                        class="px-4 py-3 bg-red-600 hover:bg-red-700 text-white font-medium rounded-xl transition-colors duration-200 flex items-center">
                    <i class="fas fa-search mr-2"></i>
                    @if(auth()->user()->isAdmin())
                        Filtrer
                    @else
                        Rechercher
                    @endif
                </button>
                <a href="{{ route('elections.voting-places', $election) }}" 
                   class="px-4 py-3 text-gray-600 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors duration-200 flex items-center">
                    <i class="fas fa-times mr-2"></i>Effacer
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Liste des lieux de vote -->
<div class="metro-card">
    <div class="px-6 py-5 border-b border-gray-200">
        <h3 class="text-xl font-semibold text-gray-900">Lieux de vote ({{ $votingPlaces->total() }})</h3>
    </div>
    
    @if($votingPlaces->count() > 0)
    <div class="divide-y divide-gray-200">
        @foreach($votingPlaces as $place)
        <div class="p-6 hover:bg-gray-50 transition-colors duration-200">
            <div class="flex items-start justify-between">
                <div class="flex items-start">
                    <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center mr-4">
                        <i class="fas fa-map-marker-alt text-red-600"></i>
                    </div>
                    <div class="flex-1">
                        <h4 class="text-lg font-semibold text-gray-900 mb-2">{{ $place->name }}</h4>
                        <div class="flex flex-wrap items-center gap-4 text-sm text-gray-600 mb-3">
                            <span class="flex items-center">
                                <i class="fas fa-map-marker-alt mr-2"></i>
                                {{ $place->address }}
                            </span>
                            @if($place->commune)
                            <span class="flex items-center">
                                <i class="fas fa-city mr-2"></i>
                                {{ $place->commune->name }}
                            </span>
                            @endif
                            @if($place->commune && $place->commune->sousPrefecture)
                            <span class="flex items-center">
                                <i class="fas fa-landmark mr-2"></i>
                                {{ $place->commune->sousPrefecture->name }}
                            </span>
                            @endif
                            @if($place->commune && $place->commune->sousPrefecture && $place->commune->sousPrefecture->department)
                            <span class="flex items-center">
                                <i class="fas fa-building mr-2"></i>
                                {{ $place->commune->sousPrefecture->department->name }}
                            </span>
                            @endif
                        </div>
                        @if($place->description)
                        <p class="text-gray-600 text-sm">{{ $place->description }}</p>
                        @endif
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $place->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        <i class="fas fa-circle mr-2 text-xs"></i>
                        {{ $place->is_active ? 'Actif' : 'Inactif' }}
                    </span>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                        <i class="fas fa-vote-yea mr-2 text-xs"></i>
                        {{ $place->votingOffices->where('is_active', true)->count() }} bureau{{ $place->votingOffices->where('is_active', true)->count() > 1 ? 'x' : '' }}
                    </span>
                    <div class="flex gap-2">
                        @php
                            $hasResults = $place->votingOffices->flatMap->votingResults->count() > 0;
                        @endphp
                        @if($hasResults)
                        <a href="{{ route('elections.voting-place-results', [$election, $place]) }}" 
                           class="p-2 text-purple-600 hover:bg-purple-100 rounded-lg transition-colors duration-200"
                           title="Voir les résultats du lieu">
                            <i class="fas fa-chart-bar"></i>
                        </a>
                        @endif
                        <a href="{{ route('elections.voting-offices', ['election' => $election->id, 'voting_place_id' => $place->id]) }}" 
                           class="p-2 text-green-600 hover:bg-green-100 rounded-lg transition-colors duration-200"
                           title="Voir les bureaux de vote">
                            <i class="fas fa-vote-yea"></i>
                        </a>
                        @if(auth()->user()->isAdmin())
                            <button onclick="editVotingPlace({{ $place->id }})" 
                                    class="p-2 text-blue-600 hover:bg-blue-100 rounded-lg transition-colors duration-200"
                                    title="Modifier le lieu">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button onclick="deleteVotingPlace({{ $place->id }})" 
                                    class="p-2 text-red-600 hover:bg-red-100 rounded-lg transition-colors duration-200"
                                    title="Supprimer le lieu">
                                <i class="fas fa-trash"></i>
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    
    <!-- Pagination -->
    <div class="px-6 py-4 border-t border-gray-200">
        {{ $votingPlaces->links() }}
    </div>
    @else
    <div class="p-12 text-center">
        <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-map-marker-alt text-gray-400 text-3xl"></i>
        </div>
        <h3 class="text-lg font-medium text-gray-900 mb-2">Aucun lieu de vote</h3>
        <p class="text-gray-500 mb-6">Commencez par créer votre premier lieu de vote pour cette élection.</p>
        <a href="{{ route('elections.voting-places.create', $election) }}" 
           class="inline-flex items-center px-6 py-3 bg-red-600 hover:bg-red-700 text-white rounded-xl font-medium transition-all duration-200">
            <i class="fas fa-plus mr-2"></i>Créer le premier lieu
        </a>
    </div>
    @endif
</div>

<!-- Modal de création/édition de lieu de vote -->
<div x-data="votingPlaceModal()" 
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
                <div class="bg-gradient-to-r from-red-600 to-orange-600 px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-white bg-opacity-20 rounded-xl flex items-center justify-center mr-3">
                                <i class="fas fa-map-marker-alt text-white text-lg"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-white" x-text="isEdit ? 'Modifier le lieu' : 'Nouveau lieu de vote'"></h3>
                                <p class="text-red-100 text-sm" x-text="isEdit ? 'Modifier les informations du lieu' : 'Créer un nouveau lieu de vote'"></p>
                            </div>
                        </div>
                        <button @click="show = false" 
                                class="text-white hover:text-red-200 transition-colors duration-200">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>
                </div>

                <!-- Form -->
                <form @submit.prevent="submitForm()" class="p-6">
                    <div class="space-y-6">
                        <!-- Nom du lieu -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-map-marker-alt text-red-600 mr-2"></i>Nom du lieu *
                            </label>
                            <input type="text" 
                                   x-model="form.name"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all duration-200"
                                   placeholder="Ex: École Primaire de Cocody"
                                   required>
                            <div x-show="errors.name" class="mt-1 text-sm text-red-600" x-text="errors.name"></div>
                        </div>

                        <!-- Adresse -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-map-marker-alt text-orange-600 mr-2"></i>Adresse *
                            </label>
                            <input type="text" 
                                   x-model="form.address"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all duration-200"
                                   placeholder="Ex: Rue des Jardins, Cocody"
                                   required>
                            <div x-show="errors.address" class="mt-1 text-sm text-red-600" x-text="errors.address"></div>
                        </div>

                        <!-- Localisation -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-building text-blue-600 mr-2"></i>Commune
                                </label>
                                <select x-model="form.commune_id"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all duration-200">
                                    <option value="">Sélectionner une commune</option>
                                    @foreach($communes as $commune)
                                        <option value="{{ $commune->id }}">
                                            {{ $commune->name }}
                                            @if($commune->sousPrefecture && $commune->sousPrefecture->department)
                                                - {{ $commune->sousPrefecture->department->name }}
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-landmark text-green-600 mr-2"></i>Sous-préfecture
                                </label>
                                <select x-model="form.sous_prefecture_id"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all duration-200">
                                    <option value="">Sélectionner une sous-préfecture</option>
                                    @foreach($sousPrefectures as $sousPrefecture)
                                        <option value="{{ $sousPrefecture->id }}">{{ $sousPrefecture->name }} - {{ $sousPrefecture->department->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>


                        <!-- Description -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-align-left text-gray-600 mr-2"></i>Description
                            </label>
                            <textarea x-model="form.description"
                                      rows="3"
                                      class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all duration-200"
                                      placeholder="Description du lieu de vote..."></textarea>
                        </div>

                        <!-- Statut -->
                        <div class="flex items-center">
                            <input type="checkbox" 
                                   x-model="form.is_active"
                                   class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300 rounded">
                            <label class="ml-2 block text-sm text-gray-700">
                                Lieu de vote actif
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
                                class="px-6 py-3 bg-gradient-to-r from-red-600 to-orange-600 text-white rounded-xl font-medium hover:from-red-700 hover:to-orange-700 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-200">
                            <i class="fas fa-save mr-2" x-show="!loading"></i>
                            <i class="fas fa-spinner fa-spin mr-2" x-show="loading"></i>
                            <span x-text="loading ? 'Enregistrement...' : (isEdit ? 'Modifier' : 'Créer le lieu')"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Fonction Alpine.js pour le modal
function votingPlaceModal() {
    return {
        show: false,
        loading: false,
        isEdit: false,
        form: {
            name: '',
            address: '',
            commune_id: '',
            description: '',
            latitude: '',
            longitude: '',
            is_active: true
        },
        errors: {},
        
        open() {
            this.show = true;
            this.resetForm();
        },
        
        openEdit(votingPlace) {
            this.isEdit = true;
            this.show = true;
            this.form = {
                id: votingPlace.id,
                name: votingPlace.name,
                address: votingPlace.address,
                commune_id: votingPlace.commune_id || '',
                description: votingPlace.description || '',
                latitude: votingPlace.latitude || '',
                longitude: votingPlace.longitude || '',
                is_active: votingPlace.is_active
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
                address: '',
                commune_id: '',
                description: '',
                latitude: '',
                longitude: '',
                is_active: true
            };
            this.errors = {};
            this.loading = false;
        },
        
        async submitForm() {
            console.log('=== DÉBUT SUBMIT FORM LIEU DE VOTE ===');
            console.log('Form data:', this.form);
            console.log('Is edit:', this.isEdit);
            
            this.loading = true;
            this.errors = {};
            
            // Validation côté client
            if (!this.form.name) {
                this.errors.name = 'Le nom est requis';
                this.loading = false;
                return;
            }
            
            if (!this.form.address) {
                this.errors.address = 'L\'adresse est requise';
                this.loading = false;
                return;
            }
            
            if (!this.form.commune_id) {
                this.errors.commune_id = 'La commune est requise';
                this.loading = false;
                return;
            }
            
            try {
                const url = this.isEdit
                    ? `/api/voting-places/${this.form.id}`
                    : '/api/voting-places';
                
                const method = this.isEdit ? 'PUT' : 'POST';
                
                const formData = {
                    ...this.form,
                    election_id: {{ $election->id }},
                    is_active: Boolean(this.form.is_active)
                };
                
                console.log('Sending data:', formData);
                console.log('URL:', url);
                console.log('Method:', method);
                
                const response = await fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify(formData)
                });
                
                console.log('Response status:', response.status);
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const data = await response.json();
                console.log('Response data:', data);
                
                if (data.success) {
                    this.close();
                    window.location.reload();
                } else {
                    this.errors = data.errors || {};
                }
            } catch (error) {
                console.error('Erreur:', error);
                alert('Une erreur est survenue lors de l\'enregistrement du lieu de vote');
            } finally {
                this.loading = false;
                console.log('=== FIN SUBMIT FORM LIEU DE VOTE ===');
            }
        }
    };
}

// Fonctions globales
function openVotingPlaceModal() {
    const modal = document.querySelector('[x-data*="votingPlaceModal"]');
    if (modal) {
        modal._x_dataStack[0].open();
    }
}

async function editVotingPlace(id) {
    try {
        const response = await fetch(`/api/voting-places/${id}`, {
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
            const modal = document.querySelector('[x-data*="votingPlaceModal"]');
            if (modal) {
                modal._x_dataStack[0].openEdit(data.votingPlace);
            }
        } else {
            alert('Erreur lors du chargement des données du lieu de vote');
        }
    } catch (error) {
        console.error('Erreur:', error);
        alert('Une erreur est survenue lors du chargement des données');
    }
}

async function deleteVotingPlace(id) {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce lieu de vote ? Cette action supprimera également tous les bureaux de vote associés.')) {
        try {
            const response = await fetch(`/api/voting-places/${id}`, {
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
                alert('Erreur lors de la suppression du lieu de vote: ' + data.message);
            }
        } catch (error) {
            console.error('Erreur:', error);
            alert('Une erreur est survenue lors de la suppression');
        }
    }
}
</script>
@endsection
