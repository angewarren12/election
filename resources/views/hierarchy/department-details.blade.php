@extends('layouts.dashboard-v2')

@section('title', 'Détails du Département - ' . $department->name)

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
                            <a href="{{ route('hierarchy.regions.show', $department->region) }}" class="text-gray-700 hover:text-blue-600">{{ $department->region->name }}</a>
                        </div>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <a href="{{ route('hierarchy.departments') }}" class="text-gray-700 hover:text-blue-600">Départements</a>
                        </div>
                    </li>
                    <li aria-current="page">
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <span class="text-gray-500">{{ $department->name }}</span>
                        </div>
                    </li>
                </ol>
            </nav>
            
            <h1 class="text-3xl font-bold text-gray-900">{{ $department->name }}</h1>
            <p class="mt-2 text-gray-600">Code: {{ $department->code }} - Région: {{ $department->region->name }}</p>
            @if($department->description)
                <p class="mt-2 text-gray-700">{{ $department->description }}</p>
            @endif
        </div>
        
        <div class="mt-4 sm:mt-0 flex space-x-3">
            <a href="{{ route('hierarchy.regions.show', $department->region) }}" 
               class="flex items-center px-4 py-2 text-gray-600 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors duration-200">
                <i class="fas fa-arrow-left mr-2"></i>Retour à la région
            </a>
        </div>
    </div>

    <!-- Statistiques du département -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="metro-card">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center mr-4">
                        <i class="fas fa-landmark text-orange-600 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Sous-préfectures</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $totalSousPrefectures }}</p>
                    </div>
                </div>
            </div>
        </div>
        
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

    <!-- Sous-préfectures -->
    <div class="metro-card">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-landmark text-orange-600 mr-3"></i>
                    Sous-préfectures du département {{ $department->name }}
                </h2>
                <a href="{{ route('hierarchy.departments.sous-prefectures.create', $department) }}" 
                   class="inline-flex items-center px-4 py-2 bg-orange-600 hover:bg-orange-700 text-white font-medium rounded-xl transition-colors duration-200">
                    <i class="fas fa-plus mr-2"></i>Créer une sous-préfecture
                </a>
            </div>
        </div>
        
        <div class="p-6">
            @if($department->sousPrefectures->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($department->sousPrefectures as $sousPrefecture)
                    <div class="metro-card group hover:shadow-lg transition-all duration-300">
                        <div class="p-6">
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex-1">
                                    <h3 class="text-lg font-bold text-gray-900 mb-1">{{ $sousPrefecture->name }}</h3>
                                    <p class="text-sm text-gray-600">Code: {{ $sousPrefecture->code }}</p>
                                </div>
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $sousPrefecture->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $sousPrefecture->is_active ? 'Actif' : 'Inactif' }}
                                </span>
                            </div>
                            
                            <div class="space-y-2 mb-4">
                                <div class="flex items-center text-sm text-gray-600">
                                    <i class="fas fa-city mr-2 text-purple-500"></i>
                                    <span>{{ $sousPrefecture->communes->count() }} commune(s)</span>
                                </div>
                                @if($sousPrefecture->description)
                                    <p class="text-sm text-gray-600 line-clamp-2">{{ $sousPrefecture->description }}</p>
                                @endif
                            </div>
                            
                            <div class="flex justify-between items-center">
                                <a href="{{ route('hierarchy.sous-prefectures.show', $sousPrefecture) }}" 
                                   class="text-orange-600 hover:text-orange-800 text-sm font-medium">
                                    Voir détails <i class="fas fa-arrow-right ml-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12">
                    <div class="mx-auto w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-landmark text-2xl text-gray-400"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Aucune sous-préfecture trouvée</h3>
                    <p class="text-gray-600 mb-6">Ce département ne contient pas encore de sous-préfectures.</p>
                    <a href="{{ route('hierarchy.sous-prefectures') }}" 
                       class="inline-flex items-center px-4 py-2 bg-orange-600 hover:bg-orange-700 text-white font-medium rounded-xl transition-colors duration-200">
                        <i class="fas fa-plus mr-2"></i>Créer une sous-préfecture
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
