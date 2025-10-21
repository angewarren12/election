@extends('layouts.dashboard-v2')

@section('title', 'Détails de la Commune - ' . $commune->name)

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
                @if($commune->department)
                    @if($commune->department->region)
                    <li class="flex-shrink-0">
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-1 sm:mx-2"></i>
                            <a href="{{ route('hierarchy.regions.show', $commune->department->region) }}" class="text-gray-700 hover:text-blue-600 text-sm sm:text-base truncate max-w-20 sm:max-w-none">{{ $commune->department->region->name }}</a>
                        </div>
                    </li>
                    @endif
                    <li class="flex-shrink-0">
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-1 sm:mx-2"></i>
                            <a href="{{ route('hierarchy.departments.show', $commune->department) }}" class="text-gray-700 hover:text-blue-600 text-sm sm:text-base truncate max-w-20 sm:max-w-none">{{ $commune->department->name }}</a>
                        </div>
                    </li>
                @endif
                <li class="flex-shrink-0">
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400 mx-1 sm:mx-2"></i>
                        <a href="{{ route('hierarchy.communes') }}" class="text-gray-700 hover:text-blue-600 text-sm sm:text-base">
                            <span class="hidden sm:inline">Communes</span>
                            <span class="sm:hidden">Com.</span>
                        </a>
                    </div>
                </li>
                <li aria-current="page" class="flex-shrink-0">
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400 mx-1 sm:mx-2"></i>
                        <span class="text-gray-500 text-sm sm:text-base truncate max-w-20 sm:max-w-none">{{ $commune->name }}</span>
                    </div>
                </li>
            </ol>
        </nav>
        
        <!-- Titre et boutons alignés -->
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 sm:gap-4">
            <div class="flex-1">
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">COMMUNE DE {{ $commune->name }}</h1>
                <p class="mt-2 text-sm sm:text-base text-gray-600">Code: {{ $commune->code }}</p>
                @if($commune->department)
                    <p class="mt-1 text-sm sm:text-base text-gray-600">
                        Département: {{ $commune->department->name }}
                    </p>
                @endif
                @if($commune->description)
                    <p class="mt-2 text-sm sm:text-base text-gray-700">{{ $commune->description }}</p>
                @endif
            </div>
            
            <div class="flex flex-col sm:flex-row gap-2 sm:gap-3">
                <a href="{{ route('hierarchy.communes.voting-places.create', $commune) }}" 
                   class="flex items-center justify-center px-3 sm:px-4 py-2 sm:py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-xl transition-colors duration-200 text-sm sm:text-base">
                    <i class="fas fa-plus mr-1 sm:mr-2"></i>
                    <span class="hidden sm:inline">Créer un lieu de vote</span>
                    <span class="sm:hidden">Nouveau lieu</span>
                </a>
                @if($commune->department)
                    <a href="{{ route('hierarchy.departments.show', $commune->department) }}" 
                       class="flex items-center justify-center px-3 sm:px-4 py-2 sm:py-2 text-gray-600 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors duration-200 text-sm sm:text-base">
                        <i class="fas fa-arrow-left mr-1 sm:mr-2"></i>
                        <span class="hidden sm:inline">Retour au département</span>
                        <span class="sm:hidden">Retour</span>
                    </a>
                @else
                    <a href="{{ route('hierarchy.communes') }}" 
                       class="flex items-center justify-center px-3 sm:px-4 py-2 sm:py-2 text-gray-600 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors duration-200 text-sm sm:text-base">
                        <i class="fas fa-arrow-left mr-1 sm:mr-2"></i>
                        <span class="hidden sm:inline">Retour aux communes</span>
                        <span class="sm:hidden">Retour</span>
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Statistiques de la commune -->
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

    <!-- Filtre de recherche par département -->
    <div class="metro-card mb-6">
        <div class="p-4 sm:p-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3 sm:gap-4">
                <div class="flex flex-col sm:flex-row gap-3 sm:gap-4">
                    <div class="flex-1">
                        <input type="text" 
                               id="searchInput"
                               placeholder="Rechercher un lieu de vote..." 
                               class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 text-sm sm:text-base">
                    </div>
                    <div class="flex gap-2">
                        <select id="statusFilter" class="px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 text-sm sm:text-base">
                            <option value="">Tous les statuts</option>
                            <option value="active">Actif</option>
                            <option value="inactive">Inactif</option>
                        </select>
                        <select id="electionFilter" class="px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 text-sm sm:text-base">
                            <option value="">Toutes les élections</option>
                            @foreach(\App\Models\Election::where('is_active', true)->get() as $election)
                                <option value="{{ $election->id }}">{{ $election->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="flex gap-2">
                    <button onclick="applyFilters()" class="px-3 sm:px-4 py-2 sm:py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-medium transition-all duration-200 text-sm sm:text-base">
                        <i class="fas fa-search mr-1 sm:mr-2"></i>
                        <span class="hidden sm:inline">Filtrer</span>
                        <span class="sm:hidden">Filtrer</span>
                    </button>
                    <button onclick="clearFilters()" class="px-3 sm:px-4 py-2 sm:py-3 text-gray-600 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors duration-200 text-sm sm:text-base">
                        <i class="fas fa-times mr-1 sm:mr-2"></i>
                        <span class="hidden sm:inline">Effacer</span>
                        <span class="sm:hidden">Effacer</span>
                    </button>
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
                    <div class="metro-card group hover:shadow-lg transition-all duration-300 filter-item" 
                         data-name="{{ strtolower($votingPlace->name) }}"
                         data-status="{{ $votingPlace->is_active ? 'active' : 'inactive' }}"
                         data-election="{{ $votingPlace->election_id ?? '' }}">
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
                                    <a href="{{ route('hierarchy.communes.voting-places.edit', [$commune, $votingPlace]) }}?redirect_to_commune={{ $commune->id }}" 
                                       class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center">
                                        <i class="fas fa-edit mr-1"></i>Modifier
                                    </a>
                                    <form action="{{ route('hierarchy.communes.voting-places.destroy', [$commune, $votingPlace]) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce lieu de vote ? Cette action supprimera tous les bureaux de vote et résultats associés et est irréversible.')">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="redirect_to_commune" value="{{ $commune->id }}">
                                        <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium flex items-center">
                                            <i class="fas fa-trash mr-1"></i>Supprimer
                                        </button>
                                    </form>
                                </div>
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
</div>

<script>
// Fonctions de filtrage dynamique
function applyFilters() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const statusFilter = document.getElementById('statusFilter').value;
    const electionFilter = document.getElementById('electionFilter').value;
    
    const items = document.querySelectorAll('.filter-item');
    let visibleCount = 0;
    
    items.forEach(item => {
        const name = item.getAttribute('data-name');
        const status = item.getAttribute('data-status');
        const election = item.getAttribute('data-election');
        
        let show = true;
        
        // Filtre par nom
        if (searchTerm && !name.includes(searchTerm)) {
            show = false;
        }
        
        // Filtre par statut
        if (statusFilter && status !== statusFilter) {
            show = false;
        }
        
        // Filtre par élection
        if (electionFilter && election !== electionFilter) {
            show = false;
        }
        
        if (show) {
            item.style.display = 'block';
            item.classList.remove('hidden');
            visibleCount++;
        } else {
            item.style.display = 'none';
            item.classList.add('hidden');
        }
    });
    
    // Afficher un message si aucun résultat
    const gridContainer = document.querySelector('.grid');
    let noResultsMsg = document.getElementById('noResultsMessage');
    
    if (visibleCount === 0) {
        if (!noResultsMsg) {
            noResultsMsg = document.createElement('div');
            noResultsMsg.id = 'noResultsMessage';
            noResultsMsg.className = 'col-span-full text-center py-12';
            noResultsMsg.innerHTML = `
                <div class="mx-auto h-24 w-24 text-gray-400">
                    <i class="fas fa-search text-6xl"></i>
                </div>
                <h3 class="mt-4 text-lg font-medium text-gray-900">Aucun résultat</h3>
                <p class="mt-2 text-gray-500">Aucun lieu de vote ne correspond à vos critères de recherche.</p>
            `;
            gridContainer.appendChild(noResultsMsg);
        }
    } else if (noResultsMsg) {
        noResultsMsg.remove();
    }
}

function clearFilters() {
    document.getElementById('searchInput').value = '';
    document.getElementById('statusFilter').value = '';
    document.getElementById('electionFilter').value = '';
    
    const items = document.querySelectorAll('.filter-item');
    items.forEach(item => {
        item.style.display = 'block';
        item.classList.remove('hidden');
    });
    
    const noResultsMsg = document.getElementById('noResultsMessage');
    if (noResultsMsg) {
        noResultsMsg.remove();
    }
}

// Filtrage en temps réel lors de la saisie
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');
    const electionFilter = document.getElementById('electionFilter');
    
    if (searchInput) {
        searchInput.addEventListener('input', applyFilters);
    }
    if (statusFilter) {
        statusFilter.addEventListener('change', applyFilters);
    }
    if (electionFilter) {
        electionFilter.addEventListener('change', applyFilters);
    }
});
</script>
@endsection
