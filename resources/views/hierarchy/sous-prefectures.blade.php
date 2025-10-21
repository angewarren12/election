@extends('layouts.dashboard-v2')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-4 sm:py-6">
    <div class="space-y-6">
    <!-- En-tête de la page -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Gestion des Sous-Préfectures</h1>
            <p class="mt-2 text-gray-600">
                Administration des sous-préfectures de Côte d'Ivoire
                @if(request('department'))
                    - Département: {{ \App\Models\Department::find(request('department'))->name ?? 'Inconnu' }}
                @elseif(request('region'))
                    - Région: {{ \App\Models\Region::find(request('region'))->name ?? 'Inconnue' }}
                @endif
            </p>
        </div>
        <div class="mt-4 sm:mt-0 flex space-x-3">
            <a href="{{ route('hierarchy.index') }}" 
               class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-xl shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500">
                <i class="fas fa-arrow-left mr-1 sm:mr-2"></i>Retour
            </a>
            <button onclick="openSousPrefectureCreateModal()" 
                    class="inline-flex items-center px-3 sm:px-6 py-3 border border-transparent rounded-xl shadow-sm text-sm font-medium text-white bg-gradient-to-r from-orange-600 to-red-600 hover:from-orange-700 hover:to-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500">
                <i class="fas fa-plus mr-1 sm:mr-2"></i>Nouvelle Sous-Préfecture
            </button>
        </div>
    </div>

    <!-- Messages de succès/erreur -->
    @if(session('success'))
    <div class="rounded-xl bg-green-50 border border-green-200 p-4">
        <div class="flex">
            <div class="flex-shrink-0">
                <i class="fas fa-check-circle text-green-400"></i>
            </div>
            <div class="ml-3">
                <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
            </div>
        </div>
    </div>
    @endif

    @if($errors->any())
    <div class="rounded-xl bg-red-50 border border-red-200 p-4">
        <div class="flex">
            <div class="flex-shrink-0">
                <i class="fas fa-exclamation-circle text-red-400"></i>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-medium text-red-800">Erreurs de validation</h3>
                <div class="mt-2 text-sm text-red-700">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Filtre de recherche par département -->
    <div class="metro-card">
        <div class="p-4 sm:p-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div class="flex flex-col sm:flex-row gap-4">
                    <div class="flex-1">
                        <input type="text" 
                               id="searchInput"
                               placeholder="Rechercher une sous-préfecture..." 
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200">
                    </div>
                    <div class="flex gap-2">
                        <select id="departmentFilter" class="px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200">
                            <option value="">Tous les départements</option>
                            @foreach(\App\Models\Department::with('region')->orderBy('name')->get() as $department)
                                <option value="{{ $department->id }}" {{ request('department') == $department->id ? 'selected' : '' }}>
                                    {{ $department->name }} - {{ $department->region->name }}
                                </option>
                            @endforeach
                        </select>
                        <select id="statusFilter" class="px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200">
                            <option value="">Tous les statuts</option>
                            <option value="active">Actif</option>
                            <option value="inactive">Inactif</option>
                        </select>
                    </div>
                </div>
                <div class="flex gap-2">
                    <button onclick="applyFilters()" class="px-4 py-3 bg-orange-600 hover:bg-orange-700 text-white rounded-xl font-medium transition-all duration-200">
                        <i class="fas fa-search mr-1 sm:mr-2"></i>Filtrer
                    </button>
                    <button onclick="clearFilters()" class="px-4 py-3 text-gray-600 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors duration-200">
                        <i class="fas fa-times mr-1 sm:mr-2"></i>Effacer
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des sous-préfectures -->
    @if($sousPrefectures->count() > 0)
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-4 sm:p-6">
        @foreach($sousPrefectures as $sousPrefecture)
        <div class="metro-card bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-200 filter-item" 
             data-name="{{ strtolower($sousPrefecture->name) }}"
             data-department="{{ $sousPrefecture->department->id ?? '' }}"
             data-status="{{ $sousPrefecture->is_active ? 'active' : 'inactive' }}">
            <div class="p-4 sm:p-6">
                <!-- En-tête de la carte -->
                <div class="flex items-start justify-between mb-4">
                    <div class="flex-1">
                        <h3 class="text-base sm:text-lg font-bold text-gray-900 mb-1">{{ $sousPrefecture->name }}</h3>
                        <div class="flex items-center space-x-2">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                                {{ $sousPrefecture->code }}
                            </span>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $sousPrefecture->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $sousPrefecture->is_active ? 'Actif' : 'Inactif' }}
                            </span>
                        </div>
                    </div>
                    <div class="flex items-center space-x-1">
                        <a href="{{ route('hierarchy.sous-prefectures.details', $sousPrefecture) }}" 
                           class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                           title="Voir détails">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('hierarchy.sous-prefectures.edit', $sousPrefecture) }}" 
                           class="p-2 text-gray-400 hover:text-orange-600 hover:bg-orange-50 rounded-lg transition-colors"
                           title="Modifier">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('hierarchy.sous-prefectures.destroy', $sousPrefecture) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette sous-préfecture ? Cette action supprimera tous les lieux de vote associés et est irréversible.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                                    title="Supprimer">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Informations de la sous-préfecture -->
                <div class="space-y-3">
                    <div class="flex items-center text-xs sm:text-sm text-gray-600">
                        <i class="fas fa-building w-4 h-4 mr-1 sm:mr-2 text-orange-500"></i>
                        <span class="font-medium">Département:</span>
                        <span class="ml-2">{{ $sousPrefecture->department->name }}</span>
                    </div>
                    
                    <div class="flex items-center text-xs sm:text-sm text-gray-600">
                        <i class="fas fa-map-marker-alt w-4 h-4 mr-1 sm:mr-2 text-orange-500"></i>
                        <span class="font-medium">Région:</span>
                        <span class="ml-2">{{ $sousPrefecture->department->region->name }}</span>
                    </div>
                    
                    <div class="flex items-center text-xs sm:text-sm text-gray-600">
                        <i class="fas fa-vote-yea w-4 h-4 mr-1 sm:mr-2 text-orange-500"></i>
                        <span class="font-medium">Lieux de vote:</span>
                        <span class="ml-2">{{ $sousPrefecture->votingPlaces->count() }}</span>
                    </div>

                    @if($sousPrefecture->description)
                    <div class="pt-2 border-t border-gray-100">
                        <p class="text-xs sm:text-sm text-gray-600">{{ Str::limit($sousPrefecture->description, 100) }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $sousPrefectures->links() }}
    </div>
    @else
    <!-- État vide -->
    <div class="text-center py-12">
        <div class="mx-auto h-24 w-24 text-gray-400">
            <i class="fas fa-map-marked-alt text-6xl"></i>
        </div>
        <h3 class="mt-4 text-lg font-medium text-gray-900">Aucune sous-préfecture</h3>
        <p class="mt-2 text-gray-500">Commencez par créer votre première sous-préfecture.</p>
        <div class="mt-6">
            <button onclick="openSousPrefectureCreateModal()" 
                    class="inline-flex items-center px-3 sm:px-6 py-3 border border-transparent rounded-xl shadow-sm text-sm font-medium text-white bg-gradient-to-r from-orange-600 to-red-600 hover:from-orange-700 hover:to-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500">
                <i class="fas fa-plus mr-1 sm:mr-2"></i>Créer une Sous-Préfecture
            </button>
        </div>
    </div>
    @endif
</div>

<!-- Modals -->
@include('components.modals.sous-prefecture-modal')
@include('components.modals.confirmation-modal')

<script>
function deleteSousPrefecture(id) {
    if (confirm('Êtes-vous sûr de vouloir supprimer cette sous-préfecture ?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/api/sous-prefectures/${id}`;
        
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';
        
        const tokenInput = document.createElement('input');
        tokenInput.type = 'hidden';
        tokenInput.name = '_token';
        tokenInput.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        form.appendChild(methodInput);
        form.appendChild(tokenInput);
        document.body.appendChild(form);
        form.submit();
    }
}

// Fonctions de filtrage dynamique
function applyFilters() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const departmentFilter = document.getElementById('departmentFilter').value;
    const statusFilter = document.getElementById('statusFilter').value;
    
    const items = document.querySelectorAll('.filter-item');
    let visibleCount = 0;
    
    items.forEach(item => {
        const name = item.getAttribute('data-name');
        const department = item.getAttribute('data-department');
        const status = item.getAttribute('data-status');
        
        let show = true;
        
        // Filtre par nom
        if (searchTerm && !name.includes(searchTerm)) {
            show = false;
        }
        
        // Filtre par département
        if (departmentFilter && department !== departmentFilter) {
            show = false;
        }
        
        // Filtre par statut
        if (statusFilter && status !== statusFilter) {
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
                <p class="mt-2 text-gray-500">Aucune sous-préfecture ne correspond à vos critères de recherche.</p>
            `;
            gridContainer.appendChild(noResultsMsg);
        }
    } else if (noResultsMsg) {
        noResultsMsg.remove();
    }
}

function clearFilters() {
    document.getElementById('searchInput').value = '';
    document.getElementById('departmentFilter').value = '';
    document.getElementById('statusFilter').value = '';
    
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
    const departmentFilter = document.getElementById('departmentFilter');
    const statusFilter = document.getElementById('statusFilter');
    
    if (searchInput) {
        searchInput.addEventListener('input', applyFilters);
    }
    if (departmentFilter) {
        departmentFilter.addEventListener('change', applyFilters);
    }
    if (statusFilter) {
        statusFilter.addEventListener('change', applyFilters);
    }
});
</script>
    </div>
</div>
@endsection