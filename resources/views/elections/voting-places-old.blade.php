@extends('layouts.dashboard-v2')

@section('title', 'Lieux de vote - ' . $election->name)

@section('content')
<!-- Page Header -->
<div class="page-header">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
        <div class="flex items-center mb-4 lg:mb-0">
            <div class="w-16 h-16 bg-gradient-to-r from-success-500 to-success-600 rounded-2xl flex items-center justify-center mr-4">
                <i class="fas fa-map-marker-alt text-white text-2xl"></i>
            </div>
            <div>
                <h1 class="page-title">Lieux de vote</h1>
                <p class="page-subtitle">{{ $election->name }}</p>
            </div>
        </div>
        <div class="page-actions">
            <a href="{{ route('elections.show', $election) }}" 
               class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Retour à l'élection
            </a>
            <button onclick="openVotingPlaceModal()" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Nouveau lieu
            </button>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-card-icon success">
            <i class="fas fa-map-marker-alt"></i>
        </div>
        <div class="stat-card-value">{{ $votingPlaces->count() }}</div>
        <div class="stat-card-label">Lieux de Vote</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-icon warning">
            <i class="fas fa-building"></i>
        </div>
        <div class="stat-card-value">{{ $totalVotingOffices }}</div>
        <div class="stat-card-label">Bureaux de Vote</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-icon primary">
            <i class="fas fa-users"></i>
        </div>
        <div class="stat-card-value">{{ $totalRegisteredVoters }}</div>
        <div class="stat-card-label">Électeurs Inscrits</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-icon danger">
            <i class="fas fa-chart-line"></i>
        </div>
        <div class="stat-card-value">{{ $totalCandidates }}</div>
        <div class="stat-card-label">Candidats</div>
    </div>
</div>

<!-- Filters and Search -->
<div class="card mb-6">
    <div class="card-body">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="flex flex-col sm:flex-row gap-4">
                <div class="form-group">
                    <input type="text" id="searchInput" placeholder="Rechercher un lieu..." class="form-input">
                </div>
                <div class="form-group">
                    <select id="regionFilter" class="form-select">
                        <option value="">Toutes les régions</option>
                        @foreach($regions as $region)
                        <option value="{{ $region->id }}">{{ $region->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <button onclick="resetFilters()" class="btn btn-secondary btn-sm">
                    <i class="fas fa-refresh mr-1"></i>Réinitialiser
                </button>
                <button onclick="exportVotingPlaces()" class="btn btn-success btn-sm">
                    <i class="fas fa-download mr-1"></i>Exporter
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Voting Places List -->
@if($votingPlaces->count() > 0)
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($votingPlaces as $votingPlace)
    <div class="card" data-voting-place="{{ $votingPlace->id }}">
        <div class="card-header">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <h3 class="text-lg font-bold text-gray-900 mb-1">{{ $votingPlace->name }}</h3>
                    <p class="text-sm text-gray-600">{{ $votingPlace->commune->name }}, {{ $votingPlace->commune->department->name }}</p>
                </div>
                <div class="relative">
                    <button onclick="toggleVotingPlaceActions({{ $votingPlace->id }})" 
                            class="p-2 text-gray-400 hover:text-gray-600 rounded-lg hover:bg-gray-100 transition-colors duration-200">
                        <i class="fas fa-ellipsis-v"></i>
                    </button>
                    
                    <!-- Actions Dropdown -->
                    <div id="actions-{{ $votingPlace->id }}" class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg ring-1 ring-black ring-opacity-5 z-10 hidden">
                        <div class="py-1">
                            <button onclick="editVotingPlace({{ $votingPlace->id }})" 
                                    class="flex items-center w-full px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-edit mr-3 text-blue-500"></i>Modifier
                            </button>
                            <button onclick="viewVotingOffices({{ $votingPlace->id }})" 
                                    class="flex items-center w-full px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-building mr-3 text-green-500"></i>Bureaux de vote
                            </button>
                            <button onclick="deleteVotingPlace({{ $votingPlace->id }})" 
                                    class="flex items-center w-full px-4 py-2 text-sm text-red-700 hover:bg-red-50">
                                <i class="fas fa-trash mr-3 text-red-500"></i>Supprimer
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="space-y-3 mb-4">
                <div class="flex items-center text-sm text-gray-600">
                    <i class="fas fa-map-marker-alt mr-2 text-blue-500"></i>
                    <span>{{ $votingPlace->address ?? 'Adresse non définie' }}</span>
                </div>
                
                <div class="flex items-center text-sm text-gray-600">
                    <i class="fas fa-building mr-2 text-green-500"></i>
                    <span>{{ $votingPlace->votingOffices->count() }} bureau(x) de vote</span>
                </div>
                
                <div class="flex items-center text-sm text-gray-600">
                    <i class="fas fa-users mr-2 text-purple-500"></i>
                    <span>{{ $votingPlace->votingOffices->sum('registered_voters') ?? 0 }} électeurs inscrits</span>
                </div>
            </div>

            <!-- Progress Bar -->
            <div class="mb-4">
                <div class="flex justify-between text-sm text-gray-600 mb-1">
                    <span>Capacité</span>
                    <span>{{ $votingPlace->votingOffices->sum('max_voters') ?? 0 }} / {{ $votingPlace->votingOffices->sum('max_voters') ?? 0 }}</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="bg-success-500 h-2 rounded-full" style="width: 100%"></div>
                </div>
            </div>

            <!-- Status Badge -->
            <div class="flex items-center justify-between">
                <span class="badge badge-success">
                    <i class="fas fa-check-circle mr-1"></i>
                    Actif
                </span>
                <button onclick="viewVotingOffices({{ $votingPlace->id }})" 
                        class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                    Gérer <i class="fas fa-arrow-right ml-1"></i>
                </button>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Pagination -->
<div class="mt-8">
    {{ $votingPlaces->links() }}
</div>
@else
<!-- Empty State -->
<div class="empty-state">
    <div class="empty-state-icon">
        <i class="fas fa-map-marker-alt"></i>
    </div>
    <h3 class="empty-state-title">Aucun lieu de vote trouvé</h3>
    <p class="empty-state-subtitle">Commencez par créer votre premier lieu de vote pour cette élection</p>
    <button onclick="openVotingPlaceModal()" class="btn btn-primary">
        <i class="fas fa-plus mr-2"></i>Créer un lieu de vote
    </button>
</div>
@endif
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

<!-- Filtres et recherche -->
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
                    <select class="px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all duration-200">
                        <option value="">Toutes les régions</option>
                        <!-- Options des régions -->
                    </select>
                </div>
            </div>
            <div class="flex gap-2">
                <button class="px-4 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl font-medium transition-all duration-200">
                    <i class="fas fa-filter mr-2"></i>Filtrer
                </button>
                <button class="px-4 py-3 bg-red-600 hover:bg-red-700 text-white rounded-xl font-medium transition-all duration-200">
                    <i class="fas fa-download mr-2"></i>Exporter
                </button>
            </div>
        </div>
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
                                <i class="fas fa-building mr-2"></i>
                                {{ $place->commune->name }}, {{ $place->commune->department->name }}
                            </span>
                            @endif
                            @if($place->sousPrefecture)
                            <span class="flex items-center">
                                <i class="fas fa-landmark mr-2"></i>
                                {{ $place->sousPrefecture->name }}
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
                    <div class="flex gap-2">
                        <button onclick="editVotingPlace({{ $place->id }})" 
                                class="p-2 text-blue-600 hover:bg-blue-100 rounded-lg transition-colors duration-200">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button onclick="deleteVotingPlace({{ $place->id }})" 
                                class="p-2 text-red-600 hover:bg-red-100 rounded-lg transition-colors duration-200">
                            <i class="fas fa-trash"></i>
                        </button>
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
        <button onclick="openVotingPlaceModal()" 
                class="px-6 py-3 bg-red-600 hover:bg-red-700 text-white rounded-xl font-medium transition-all duration-200">
            <i class="fas fa-plus mr-2"></i>Créer le premier lieu
        </button>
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
            sous_prefecture_id: '',
            description: '',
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
                sous_prefecture_id: votingPlace.sous_prefecture_id || '',
                description: votingPlace.description || '',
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
                sous_prefecture_id: '',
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
                this.errors.name = 'Le nom est requis';
                this.loading = false;
                return;
            }
            
            if (!this.form.address) {
                this.errors.address = 'L\'adresse est requise';
                this.loading = false;
                return;
            }
            
            try {
                const url = this.isEdit
                    ? `/api/voting-places/${this.form.id}`
                    : '/api/voting-places';
                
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
                alert('Une erreur est survenue lors de l\'enregistrement du lieu de vote');
            } finally {
                this.loading = false;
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
