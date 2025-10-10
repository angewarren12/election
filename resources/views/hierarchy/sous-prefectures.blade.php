@extends('layouts.dashboard-v2')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="space-y-6">
    <!-- En-tête de la page -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Gestion des Sous-Préfectures</h1>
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
                <i class="fas fa-arrow-left mr-2"></i>Retour
            </a>
            <button onclick="openSousPrefectureCreateModal()" 
                    class="inline-flex items-center px-6 py-3 border border-transparent rounded-xl shadow-sm text-sm font-medium text-white bg-gradient-to-r from-orange-600 to-red-600 hover:from-orange-700 hover:to-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500">
                <i class="fas fa-plus mr-2"></i>Nouvelle Sous-Préfecture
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

    <!-- Liste des sous-préfectures -->
    @if($sousPrefectures->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($sousPrefectures as $sousPrefecture)
        <div class="metro-card bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-200">
            <div class="p-6">
                <!-- En-tête de la carte -->
                <div class="flex items-start justify-between mb-4">
                    <div class="flex-1">
                        <h3 class="text-lg font-bold text-gray-900 mb-1">{{ $sousPrefecture->name }}</h3>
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
                        <button onclick="openSousPrefectureEditModal({{ $sousPrefecture->id }}, '{{ $sousPrefecture->name }}', '{{ $sousPrefecture->code }}', {{ $sousPrefecture->department_id }}, '{{ $sousPrefecture->description }}', {{ $sousPrefecture->is_active ? 'true' : 'false' }})" 
                                class="p-2 text-gray-400 hover:text-orange-600 hover:bg-orange-50 rounded-lg transition-colors"
                                title="Modifier">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button onclick="deleteSousPrefecture({{ $sousPrefecture->id }})" 
                                class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                                title="Supprimer">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>

                <!-- Informations de la sous-préfecture -->
                <div class="space-y-3">
                    <div class="flex items-center text-sm text-gray-600">
                        <i class="fas fa-building w-4 h-4 mr-2 text-orange-500"></i>
                        <span class="font-medium">Département:</span>
                        <span class="ml-2">{{ $sousPrefecture->department->name }}</span>
                    </div>
                    
                    <div class="flex items-center text-sm text-gray-600">
                        <i class="fas fa-map-marker-alt w-4 h-4 mr-2 text-orange-500"></i>
                        <span class="font-medium">Région:</span>
                        <span class="ml-2">{{ $sousPrefecture->department->region->name }}</span>
                    </div>
                    
                    <div class="flex items-center text-sm text-gray-600">
                        <i class="fas fa-vote-yea w-4 h-4 mr-2 text-orange-500"></i>
                        <span class="font-medium">Lieux de vote:</span>
                        <span class="ml-2">{{ $sousPrefecture->votingPlaces->count() }}</span>
                    </div>

                    @if($sousPrefecture->description)
                    <div class="pt-2 border-t border-gray-100">
                        <p class="text-sm text-gray-600">{{ Str::limit($sousPrefecture->description, 100) }}</p>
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
                    class="inline-flex items-center px-6 py-3 border border-transparent rounded-xl shadow-sm text-sm font-medium text-white bg-gradient-to-r from-orange-600 to-red-600 hover:from-orange-700 hover:to-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500">
                <i class="fas fa-plus mr-2"></i>Créer une Sous-Préfecture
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
</script>
    </div>
</div>
@endsection