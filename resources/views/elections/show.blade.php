@extends('layouts.dashboard-v2')

@section('title', $election->name . ' - Election CI')

@section('content')

<!-- En-tête de l'élection -->
<div class="mb-8">
    <div class="metro-card">
        <div class="bg-gradient-to-r from-blue-600 to-purple-600 px-4 sm:px-6 py-6 rounded-t-xl">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                <div class="flex items-center mb-4 lg:mb-0">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 sm:w-16 sm:h-16 bg-white bg-opacity-20 rounded-2xl flex items-center justify-center mr-3 sm:mr-3 sm:mr-4">
                        <i class="fas fa-vote-yea text-white text-lg sm:text-lg sm:text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-xl sm:text-xl sm:text-3xl font-bold text-white mb-2">{{ $election->name }}</h1>
                        <div class="flex flex-wrap items-center gap-2 sm:gap-4 text-blue-100">
                            <span class="flex items-center">
                                <i class="fas fa-tag mr-2"></i>
                                {{ $election->electionType->name }}
                            </span>
                            <span class="flex items-center">
                                <i class="fas fa-calendar mr-2"></i>
                                Du {{ $election->start_date->format('d/m/Y') }} au {{ $election->end_date->format('d/m/Y') }}
                            </span>
                            @php
                                $statusColors = [
                                    'draft' => 'bg-gray-500',
                                    'active' => 'bg-green-500',
                                    'completed' => 'bg-blue-500',
                                    'archived' => 'bg-red-500'
                                ];
                            @endphp
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs sm:text-sm font-medium {{ $statusColors[$election->status] }} text-white">
                                <i class="fas fa-circle mr-2 text-xs"></i>
                                {{ ucfirst($election->status) }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="flex flex-wrap gap-2 sm:gap-2 sm:gap-3">
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('elections.index') }}" 
                           class="px-4 py-2 bg-white bg-opacity-20 hover:bg-opacity-30 text-white rounded-xl font-medium transition-all duration-200 flex items-center">
                            <i class="fas fa-arrow-left mr-2"></i>Retour aux élections
                        </a>
                    @else
                        <a href="{{ route('dashboard.v2') }}" 
                           class="px-4 py-2 bg-white bg-opacity-20 hover:bg-opacity-30 text-white rounded-xl font-medium transition-all duration-200 flex items-center">
                            <i class="fas fa-arrow-left mr-2"></i>Retour au dashboard
                        </a>
                    @endif
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('elections.edit', $election) }}" 
                           class="px-4 py-2 bg-white text-blue-600 hover:bg-blue-50 rounded-xl font-medium transition-all duration-200 flex items-center">
                            <i class="fas fa-edit mr-2"></i>Modifier
                        </a>
                    @endif
                </div>
            </div>
        </div>
        
        @if($election->description)
        <div class="px-6 py-4 bg-gray-50 rounded-b-xl">
            <p class="text-gray-700">{{ $election->description }}</p>
        </div>
        @endif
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

<!-- Statistiques principales -->
<div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6 mb-8">
    <!-- Candidats -->
    <div class="metro-card">
        <div class="p-4 sm:p-6">
            <div class="flex items-center">
                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-blue-100 rounded-xl flex items-center justify-center mr-3 sm:mr-4">
                    <i class="fas fa-users text-blue-600 text-sm sm:text-xl"></i>
                </div>
                <div>
                    <p class="text-xs sm:text-sm font-medium text-gray-500">Candidats</p>
                    <p class="text-lg sm:text-2xl font-bold text-gray-900">{{ $totalCandidates }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Lieux de vote -->
    <div class="metro-card">
        <div class="p-4 sm:p-6">
            <div class="flex items-center">
                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-red-100 rounded-xl flex items-center justify-center mr-3 sm:mr-4">
                    <i class="fas fa-map-marker-alt text-red-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-xs sm:text-sm font-medium text-gray-500">Lieux de vote</p>
                    <p class="text-lg sm:text-lg sm:text-2xl font-bold text-gray-900">{{ $totalVotingPlaces }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bureaux de vote -->
    <div class="metro-card">
        <div class="p-4 sm:p-6">
            <div class="flex items-center">
                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-green-100 rounded-xl flex items-center justify-center mr-3 sm:mr-4">
                    <i class="fas fa-vote-yea text-green-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-xs sm:text-sm font-medium text-gray-500">Bureaux de vote</p>
                    <p class="text-lg sm:text-lg sm:text-2xl font-bold text-gray-900">{{ $totalVotingOffices }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Électeurs inscrits -->
    <div class="metro-card">
        <div class="p-4 sm:p-6">
            <div class="flex items-center">
                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-purple-100 rounded-xl flex items-center justify-center mr-3 sm:mr-4">
                    <i class="fas fa-user-check text-purple-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-xs sm:text-sm font-medium text-gray-500">Électeurs inscrits</p>
                    <p class="text-lg sm:text-lg sm:text-2xl font-bold text-gray-900">{{ $totalRegisteredVoters }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Actions de gestion -->
<div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 gap-4 sm:p-6 mb-8">
    <!-- Candidats -->
    <div class="metro-card group hover:shadow-xl transition-all duration-300">
        <div class="p-4 sm:p-6">
            <div class="flex items-center mb-4">
                <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mr-3 sm:mr-4">
                    <i class="fas fa-users text-white text-xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Candidats</h3>
                    <p class="text-sm text-gray-500">Gérer les candidats</p>
                </div>
            </div>
            <div class="mb-4">
                <p class="text-xl sm:text-3xl font-bold text-gray-900">{{ $totalCandidates }}</p>
                <p class="text-sm text-gray-500">candidats enregistrés</p>
            </div>
            <a href="{{ route('elections.candidates', $election) }}" 
               class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-medium py-3 px-4 rounded-xl text-center block transition-all duration-200 group-hover:shadow-lg">
                <i class="fas fa-users mr-2"></i>Gérer les candidats
            </a>
        </div>
    </div>

    <!-- Lieux de vote -->
    <div class="metro-card group hover:shadow-xl transition-all duration-300">
        <div class="p-4 sm:p-6">
            <div class="flex items-center mb-4">
                <div class="w-14 h-14 bg-gradient-to-br from-red-500 to-red-600 rounded-2xl flex items-center justify-center mr-3 sm:mr-4">
                    <i class="fas fa-map-marker-alt text-white text-xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Lieux de vote</h3>
                    <p class="text-sm text-gray-500">Configurer les lieux</p>
                </div>
            </div>
            <div class="mb-4">
                <p class="text-xl sm:text-3xl font-bold text-gray-900">{{ $totalVotingPlaces }}</p>
                <p class="text-sm text-gray-500">lieux configurés</p>
            </div>
            <a href="{{ route('elections.voting-places', $election) }}" 
               class="w-full bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white font-medium py-3 px-4 rounded-xl text-center block transition-all duration-200 group-hover:shadow-lg">
                <i class="fas fa-map-marker-alt mr-2"></i>Gérer les lieux
            </a>
        </div>
    </div>

    <!-- Bureaux de vote -->
    <div class="metro-card group hover:shadow-xl transition-all duration-300">
        <div class="p-4 sm:p-6">
            <div class="flex items-center mb-4">
                <div class="w-14 h-14 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center mr-3 sm:mr-4">
                    <i class="fas fa-vote-yea text-white text-xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Bureaux de vote</h3>
                    <p class="text-sm text-gray-500">Organiser les bureaux</p>
                </div>
            </div>
            <div class="mb-4">
                <p class="text-xl sm:text-3xl font-bold text-gray-900">{{ $totalVotingOffices }}</p>
                <p class="text-sm text-gray-500">bureaux créés</p>
            </div>
            <a href="{{ route('elections.voting-offices', $election) }}" 
               class="w-full bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-medium py-3 px-4 rounded-xl text-center block transition-all duration-200 group-hover:shadow-lg">
                <i class="fas fa-vote-yea mr-2"></i>Gérer les bureaux
            </a>
        </div>
    </div>
</div>

<!-- Actions rapides -->
<div class="grid grid-cols-2 sm:grid-cols-2 gap-4 sm:p-6 mb-8">
    <!-- Résultats de vote -->
    <div class="metro-card group hover:shadow-xl transition-all duration-300">
        <div class="p-4 sm:p-6">
            <div class="flex items-center mb-4">
                <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center mr-3 sm:mr-4">
                    <i class="fas fa-chart-bar text-white text-xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Résultats</h3>
                    <p class="text-sm text-gray-500">Consulter les résultats</p>
                </div>
            </div>
            <p class="text-gray-600 mb-4">Visualisez et analysez les résultats de l'élection en temps réel.</p>
            <a href="{{ route('elections.results', $election) }}" 
               class="w-full bg-gradient-to-r from-purple-600 to-purple-700 hover:from-purple-700 hover:to-purple-800 text-white font-medium py-3 px-4 rounded-xl text-center block transition-all duration-200 group-hover:shadow-lg">
                <i class="fas fa-chart-bar mr-2"></i>Voir les résultats
            </a>
        </div>
    </div>

    <!-- Rapports -->
    <div class="metro-card group hover:shadow-xl transition-all duration-300">
        <div class="p-4 sm:p-6">
            <div class="flex items-center mb-4">
                <div class="w-14 h-14 bg-gradient-to-br from-orange-500 to-orange-600 rounded-2xl flex items-center justify-center mr-3 sm:mr-4">
                    <i class="fas fa-file-alt text-white text-xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Rapports</h3>
                    <p class="text-sm text-gray-500">Générer des rapports</p>
                </div>
            </div>
            <p class="text-gray-600 mb-4">Créez et téléchargez des rapports détaillés de l'élection.</p>
            <a href="{{ route('reports.index', $election) }}" 
               class="w-full bg-gradient-to-r from-orange-600 to-orange-700 hover:from-orange-700 hover:to-orange-800 text-white font-medium py-3 px-4 rounded-xl text-center block transition-all duration-200 group-hover:shadow-lg">
                <i class="fas fa-file-alt mr-2"></i>Générer rapport
            </a>
        </div>
    </div>
</div>

@endsection

