@extends('layouts.dashboard-v2')

@section('title', 'Gestion des Communes - Election CI')
@section('page-title', 'Gestion des Communes')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Gestion des Communes</h1>
            <p class="mt-2 text-gray-600">
                Administration des communes de Côte d'Ivoire
                @if(request('department'))
                    - Département: {{ \App\Models\Department::find(request('department'))->name ?? 'Inconnu' }}
                @elseif(request('region'))
                    - Région: {{ \App\Models\Region::find(request('region'))->name ?? 'Inconnue' }}
                @endif
            </p>
        </div>
        <div class="mt-4 sm:mt-0 flex space-x-3">
            <button onclick="openCommuneCreateModal()" 
                    class="btn-primary text-white font-bold py-3 px-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300">
                <i class="fas fa-plus mr-2"></i>Nouvelle Commune
            </button>
            <a href="{{ route('hierarchy.index') }}" 
               class="flex items-center px-4 py-2 text-gray-600 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors duration-200">
                <i class="fas fa-arrow-left mr-2"></i>Retour
            </a>
        </div>
    </div>

        <!-- Messages de succès/erreur -->
        @if(session('success'))
        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
            {{ session('success') }}
        </div>
        @endif

        @if($errors->any())
        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

    <!-- Communes Grid -->
    @if($communes->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($communes as $commune)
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
                            <button onclick="openCommuneEditModal({{ $commune->id }}, '{{ $commune->name }}', '{{ $commune->code }}', {{ $commune->department_id }}, '{{ $commune->description }}', {{ $commune->is_active ? 'true' : 'false' }})" 
                                    class="flex items-center w-full px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-edit mr-3 text-indigo-500"></i>Modifier
                            </button>
                            <button onclick="deleteCommune({{ $commune->id }})" 
                                    class="flex items-center w-full px-4 py-2 text-sm text-red-700 hover:bg-red-50">
                                <i class="fas fa-trash mr-3 text-red-500"></i>Supprimer
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Commune Info -->
            <div class="space-y-3 mb-4">
                @if($commune->department)
                <div class="flex items-center text-sm text-gray-600">
                    <i class="fas fa-building mr-2 text-blue-500"></i>
                    <span>{{ $commune->department->name }}</span>
                </div>
                @endif
                
                @if($commune->department && $commune->department->region)
                <div class="flex items-center text-sm text-gray-600">
                    <i class="fas fa-map-marked-alt mr-2 text-green-500"></i>
                    <span>{{ $commune->department->region->name }}</span>
                </div>
                @endif
                
                <div class="flex items-center text-sm text-gray-600">
                    <i class="fas fa-map-marker-alt mr-2 text-green-500"></i>
                    <span>{{ $commune->votingPlaces->count() }} lieu(x) de vote</span>
                </div>
                
                @if($commune->description)
                <p class="text-sm text-gray-600 line-clamp-2">{{ $commune->description }}</p>
                @endif
            </div>

            <!-- Status Badge -->
            <div class="flex items-center justify-between">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $commune->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                    <i class="fas fa-circle mr-1 text-xs"></i>
                    {{ $commune->is_active ? 'Active' : 'Inactive' }}
                </span>
                
                <a href="{{ route('hierarchy.communes.show', $commune) }}" 
                   class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                    Voir détails <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $communes->links() }}
    </div>
    @else
    <!-- Empty State -->
    <div class="text-center py-12">
        <div class="mx-auto w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-6">
            <i class="fas fa-city text-4xl text-gray-400"></i>
        </div>
        <h3 class="text-xl font-semibold text-gray-900 mb-2">Aucune commune trouvée</h3>
        <p class="text-gray-600 mb-6">Commencez par créer votre première commune pour organiser la hiérarchie géographique</p>
        <button onclick="openCommuneCreateModal()" 
                class="btn-primary text-white font-bold py-3 px-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300">
            <i class="fas fa-plus mr-2"></i>Créer une commune
        </button>
    </div>
    @endif
    </div>

<!-- Commune Modal -->
@include('components.modals.commune-modal')

<!-- Confirmation Modal -->
@include('components.modals.confirmation-modal')

@push('scripts')
<script>
    function deleteCommune(id) {
        showConfirmation({
            title: 'Supprimer la commune',
            message: 'Êtes-vous sûr de vouloir supprimer cette commune ? Cette action supprimera également tous les lieux de vote associés.',
            confirmText: 'Supprimer',
            cancelText: 'Annuler',
            confirmClass: 'bg-red-600 hover:bg-red-700',
            onConfirm: function() {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route("hierarchy.communes.destroy", ":id") }}'.replace(':id', id);
                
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
