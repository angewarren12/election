@extends('layouts.dashboard-v2')

@section('title', 'Détails de la Sous-Préfecture - ' . $sousPrefecture->name)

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
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <a href="{{ route('hierarchy.regions.show', $sousPrefecture->department->region) }}" class="text-gray-700 hover:text-blue-600">{{ $sousPrefecture->department->region->name }}</a>
                        </div>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <a href="{{ route('hierarchy.departments.show', $sousPrefecture->department) }}" class="text-gray-700 hover:text-blue-600">{{ $sousPrefecture->department->name }}</a>
                        </div>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <a href="{{ route('hierarchy.sous-prefectures') }}" class="text-gray-700 hover:text-blue-600">Sous-préfectures</a>
                        </div>
                    </li>
                    <li aria-current="page">
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <span class="text-gray-500">{{ $sousPrefecture->name }}</span>
                        </div>
                    </li>
                </ol>
            </nav>
            
            <h1 class="text-3xl font-bold text-gray-900">{{ $sousPrefecture->name }}</h1>
            <p class="mt-2 text-gray-600">Code: {{ $sousPrefecture->code }} - Département: {{ $sousPrefecture->department->name }}</p>
            @if($sousPrefecture->description)
                <p class="mt-2 text-gray-700">{{ $sousPrefecture->description }}</p>
            @endif
        </div>
        
        <div class="mt-4 sm:mt-0 flex space-x-3">
            <a href="{{ route('hierarchy.departments.show', $sousPrefecture->department) }}" 
               class="flex items-center px-4 py-2 text-gray-600 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors duration-200">
                <i class="fas fa-arrow-left mr-2"></i>Retour au département
            </a>
        </div>
    </div>

    <!-- Statistiques de la sous-préfecture -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="metro-card">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center mr-4">
                        <i class="fas fa-city text-purple-600 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Communes</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $totalCommunes }}</p>
                    </div>
                </div>
            </div>
        </div>
        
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
    </div>

    <!-- Liste des communes -->
    <div class="metro-card">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-city text-purple-600 mr-3"></i>
                    Communes de la sous-préfecture {{ $sousPrefecture->name }}
                </h2>
                <a href="{{ route('hierarchy.sous-prefectures.communes.create', $sousPrefecture) }}" 
                   class="inline-flex items-center px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white font-medium rounded-xl transition-colors duration-200">
                    <i class="fas fa-plus mr-2"></i>Créer une commune
                </a>
            </div>
        </div>
        
        <div class="p-6">
            @if($sousPrefecture->communes->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($sousPrefecture->communes as $commune)
                    <div class="metro-card group hover:shadow-lg transition-all duration-300">
                        <div class="p-6">
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex-1">
                                    <h3 class="text-lg font-bold text-gray-900 mb-1">{{ $commune->name }}</h3>
                                    <p class="text-sm text-gray-600">Code: {{ $commune->code }}</p>
                                </div>
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $commune->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $commune->is_active ? 'Actif' : 'Inactif' }}
                                </span>
                            </div>
                            
                            <div class="space-y-2 mb-4">
                                <div class="flex items-center text-sm text-gray-600">
                                    <i class="fas fa-map-marker-alt mr-2 text-red-500"></i>
                                    <span>{{ $commune->votingPlaces->count() }} lieu(x) de vote</span>
                                </div>
                                @if($commune->description)
                                    <p class="text-sm text-gray-600 line-clamp-2">{{ $commune->description }}</p>
                                @endif
                            </div>
                            
                            <div class="flex justify-between items-center">
                                <a href="{{ route('hierarchy.communes.show', $commune) }}" 
                                   class="text-purple-600 hover:text-purple-800 text-sm font-medium">
                                    Voir détails <i class="fas fa-arrow-right ml-1"></i>
                                </a>
                                <button onclick="openCommuneEditModal({{ $commune->id }}, '{{ $commune->name }}', '{{ $commune->code }}', {{ $commune->department_id }}, {{ $commune->sous_prefecture_id }}, '{{ $commune->description }}', {{ $commune->is_active ? 'true' : 'false' }})" 
                                        class="text-gray-600 hover:text-gray-800 text-sm">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12">
                    <div class="mx-auto w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-city text-2xl text-gray-400"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Aucune commune trouvée</h3>
                    <p class="text-gray-600 mb-6">Cette sous-préfecture ne contient pas encore de communes.</p>
                    <a href="{{ route('hierarchy.sous-prefectures.communes.create', $sousPrefecture) }}" 
                       class="inline-flex items-center px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white font-medium rounded-xl transition-colors duration-200">
                        <i class="fas fa-plus mr-2"></i>Créer une commune
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Commune Modal -->
@include('components.modals.commune-modal')

<!-- Confirmation Modal -->
@include('components.modals.confirmation-modal')

@push('scripts')
<script>
    // Test de la fonction globale
    console.log('Fonction openCommuneCreateModal disponible:', typeof window.openCommuneCreateModal);
    
    // La fonction est maintenant définie globalement dans le modal
    // Pas besoin de la redéfinir ici
</script>
@endpush
@endsection
