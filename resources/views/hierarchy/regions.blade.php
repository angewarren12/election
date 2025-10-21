@extends('layouts.dashboard-v2')

@section('title', 'Gestion des Régions - Election CI')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-4 sm:py-6">
    <div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Gestion des Régions</h1>
            <p class="mt-2 text-gray-600">Administration des régions de Côte d'Ivoire</p>
        </div>
        <div class="mt-4 sm:mt-0 flex space-x-3">
            <button onclick="openRegionCreateModal()" 
                    class="btn-primary text-white font-bold py-2 sm:py-3 px-4 sm:px-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300">
                <i class="fas fa-plus mr-1 sm:mr-2"></i>Nouvelle Région
            </button>
            <a href="{{ route('hierarchy.index') }}" 
               class="flex items-center px-4 py-2 text-gray-600 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors duration-200">
                <i class="fas fa-arrow-left mr-1 sm:mr-2"></i>Retour
            </a>
        </div>
    </div>

    <!-- Zone de recherche -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 sm:p-6">
        <div class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1">
                <form method="GET" action="{{ route('hierarchy.regions') }}" class="flex gap-2">
                    <div class="flex-1 relative">
                        <input type="text" 
                               name="search" 
                               value="{{ request('search') }}"
                               placeholder="Rechercher une région par nom, code ou description..."
                               class="w-full pl-10 pr-4 py-2 sm:py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm sm:text-base">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                    </div>
                    <button type="submit" 
                            class="px-4 py-2 sm:py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors duration-200 flex items-center">
                        <i class="fas fa-search mr-2"></i>
                        <span class="hidden sm:inline">Rechercher</span>
                    </button>
                </form>
            </div>
            @if(request('search'))
            <a href="{{ route('hierarchy.regions') }}" 
               class="px-4 py-2 sm:py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg font-medium transition-colors duration-200 flex items-center">
                <i class="fas fa-times mr-2"></i>
                <span class="hidden sm:inline">Effacer</span>
            </a>
            @endif
        </div>
    </div>

    <!-- Regions Grid -->
    @if($regions->count() > 0)
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-4 sm:p-6">
        @foreach($regions as $region)
        <div class="metro-card rounded-2xl p-4 sm:p-6 card-hover" x-data="{ showActions: false }">
            <!-- Region Header -->
            <div class="flex items-start justify-between mb-4">
                <div class="flex-1">
                    <h3 class="text-base sm:text-lg font-bold text-gray-900 mb-1">{{ $region->name }}</h3>
                    <p class="text-xs sm:text-sm text-gray-600">Code: {{ $region->code }}</p>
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
                            <a href="{{ route('hierarchy.regions.edit', $region) }}" 
                               class="flex items-center w-full px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-edit mr-3 text-indigo-500"></i>Modifier
                            </a>
                            <form action="{{ route('hierarchy.regions.destroy', $region) }}" method="POST" class="w-full" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette région ? Cette action supprimera tous les éléments associés et est irréversible.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="flex items-center w-full px-4 py-2 text-sm text-red-700 hover:bg-red-50">
                                    <i class="fas fa-trash mr-3 text-red-500"></i>Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Region Info -->
            <div class="space-y-3 mb-4">
                @if($region->description)
                <p class="text-xs sm:text-sm text-gray-600 line-clamp-2">{{ $region->description }}</p>
                @endif
                
                <div class="flex items-center text-xs sm:text-sm text-gray-600">
                    <i class="fas fa-building mr-1 sm:mr-2 text-blue-500"></i>
                    <span>{{ $region->departments->count() }} département(s)</span>
                </div>
            </div>

            <!-- Status Badge -->
            <div class="flex items-center justify-between">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $region->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                    <i class="fas fa-circle mr-1 text-xs"></i>
                    {{ $region->is_active ? 'Active' : 'Inactive' }}
                </span>
                
                <div class="flex space-x-2">
                    <a href="{{ route('hierarchy.regions.show', $region) }}" 
                       class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                        <i class="fas fa-eye mr-1"></i>Voir détails
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $regions->links() }}
    </div>
    @else
    <!-- Empty State -->
    <div class="text-center py-12">
        <div class="mx-auto w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-6">
            <i class="fas fa-map text-4xl text-gray-400"></i>
        </div>
        <h3 class="text-sm sm:text-xl font-semibold text-gray-900 mb-2">Aucune région trouvée</h3>
        <p class="text-gray-600 mb-6">Commencez par créer votre première région pour organiser la hiérarchie géographique</p>
        <button onclick="openRegionCreateModal()" 
                class="btn-primary text-white font-bold py-2 sm:py-3 px-4 sm:px-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300">
            <i class="fas fa-plus mr-1 sm:mr-2"></i>Créer une région
        </button>
    </div>
    @endif
</div>

<!-- Region Modal -->
@include('components.modals.region-modal')

<!-- Confirmation Modal -->
@include('components.modals.confirmation-modal')

@push('scripts')
<script>
    function deleteRegion(id) {
        showConfirmation({
            title: 'Supprimer la région',
            message: 'Êtes-vous sûr de vouloir supprimer cette région ? Cette action supprimera également tous les départements associés.',
            confirmText: 'Supprimer',
            cancelText: 'Annuler',
            confirmClass: 'bg-red-600 hover:bg-red-700',
            onConfirm: function() {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route("hierarchy.regions.destroy", ":id") }}'.replace(':id', id);
                
                const methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.value = 'DELETE';
                
                const tokenInput = document.createElement('input');
                tokenInput.type = 'hidden';
                tokenInput.name = '_token';
                tokenInput.value = '{{ csrf_token() }}';
                
                form.appendChild(methodInput);
                form.appendChild(tokenInput);
                document.body.appendChild(form);
                form.submit();
            }
        });
    }
</script>
@endpush
    </div>
</div>
@endsection