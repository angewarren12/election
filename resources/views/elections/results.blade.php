@extends('layouts.dashboard-v2')

@section('title', 'Résultats - ' . $election->name)

@section('content')
<!-- En-tête avec informations de l'élection -->
<div class="mb-8">
    <div class="metro-card">
        <div class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 px-6 py-8 rounded-t-xl">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                <div class="flex items-center mb-4 sm:mb-6 lg:mb-0">
                    <div class="w-20 h-20 bg-white bg-opacity-20 rounded-3xl flex items-center justify-center mr-6 shadow-lg">
                        <i class="fas fa-trophy text-white text-3xl"></i>
                    </div>
                    <div>
                        <h1 class="text-4xl font-bold text-white mb-3">Résultats de l'élection</h1>
                        <div class="flex flex-wrap items-center gap-2 sm:gap-3 sm:gap-2 sm:gap-3 sm:gap-2 sm:gap-3 sm:p-4 sm:p-3 sm:p-4 sm:p-6 text-indigo-100">
                            <div class="flex items-center">
                                <i class="fas fa-vote-yea mr-3 text-lg"></i>
                                <span class="text-lg font-medium">{{ $election->name }}</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-tag mr-3"></i>
                                <span>{{ $election->electionType->name ?? 'Type d\'élection' }}</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-calendar mr-3"></i>
                                <span>{{ $election->start_date->format('d/m/Y') }} - {{ $election->end_date->format('d/m/Y') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex flex-wrap gap-2 sm:gap-3">
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('elections.show', $election) }}" 
                           class="px-3 sm:px-6 py-3 bg-white bg-opacity-20 hover:bg-opacity-30 text-white rounded-xl font-medium transition-all duration-200 flex items-center shadow-lg hover:shadow-xl">
                            <i class="fas fa-arrow-left mr-1 sm:mr-2"></i>Retour à l'élection
                        </a>
                    @else
                        <a href="{{ route('dashboard.v2') }}" 
                           class="px-3 sm:px-6 py-3 bg-white bg-opacity-20 hover:bg-opacity-30 text-white rounded-xl font-medium transition-all duration-200 flex items-center shadow-lg hover:shadow-xl">
                            <i class="fas fa-arrow-left mr-1 sm:mr-2"></i>Retour au dashboard
                        </a>
                    @endif
                    <button onclick="exportResults('pdf')" 
                            class="px-3 sm:px-6 py-3 bg-white text-red-600 hover:bg-red-50 rounded-xl font-medium transition-all duration-200 flex items-center shadow-lg hover:shadow-xl">
                        <i class="fas fa-file-pdf mr-1 sm:mr-2"></i>Export PDF
                    </button>
                    <button onclick="exportResults('excel')" 
                            class="px-3 sm:px-6 py-3 bg-white text-green-600 hover:bg-green-50 rounded-xl font-medium transition-all duration-200 flex items-center shadow-lg hover:shadow-xl">
                        <i class="fas fa-file-excel mr-1 sm:mr-2"></i>Export Excel
                    </button>
                </div>
            </div>
        </div>
        
        @if($election->description)
        <div class="px-3 sm:px-6 py-4 bg-gradient-to-r from-gray-50 to-indigo-50 rounded-b-xl border-t border-gray-200">
            <p class="text-gray-700 text-lg leading-relaxed">{{ $election->description }}</p>
        </div>
        @endif
    </div>
</div>

@if(count($resultsByOffice) > 0)
<!-- Statistiques globales compactes -->
<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-2 lg:grid-cols-4 gap-2 sm:gap-3 sm:gap-2 sm:gap-3 sm:gap-2 sm:gap-3 sm:p-4 mb-4 sm:mb-6">
    <!-- Total électeurs inscrits -->
    <div class="metro-card group hover:shadow-lg transition-all duration-200">
        <div class="p-3 sm:p-4">
            <div class="flex items-center justify-between mb-2">
                <div class="w-8 h-8 sm:w-10 sm:h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-md">
                    <i class="fas fa-users text-white text-sm"></i>
                </div>
                <div class="text-right">
                    <p class="text-lg sm:text-lg sm:text-2xl font-bold text-gray-900">{{ number_format($globalTotals['total_registered_voters'] ?? 0) }}</p>
                    <p class="text-xs text-gray-500">inscrits</p>
                </div>
            </div>
            <div class="bg-blue-50 rounded-lg p-2">
                <p class="text-xs font-medium text-blue-800">Électeurs inscrits</p>
                <p class="text-xs text-blue-600">Total habilités à voter</p>
            </div>
        </div>
    </div>
    
    <!-- Total votants -->
    <div class="metro-card group hover:shadow-lg transition-all duration-200">
        <div class="p-3 sm:p-4">
            <div class="flex items-center justify-between mb-2">
                <div class="w-8 h-8 sm:w-10 sm:h-10 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center shadow-md">
                    <i class="fas fa-vote-yea text-white text-sm"></i>
                </div>
                <div class="text-right">
                    <p class="text-lg sm:text-lg sm:text-2xl font-bold text-gray-900">{{ number_format(($globalTotals['valid_votes'] ?? 0) + ($globalTotals['invalid_votes'] ?? 0)) }}</p>
                    <p class="text-xs text-gray-500">votants</p>
                </div>
            </div>
            <div class="bg-green-50 rounded-lg p-2">
                <p class="text-xs font-medium text-green-800">Participation</p>
                <p class="text-xs text-green-600">Personnes ayant voté</p>
            </div>
        </div>
    </div>
    
    <!-- Suffrages exprimés -->
    <div class="metro-card group hover:shadow-lg transition-all duration-200">
        <div class="p-3 sm:p-4">
            <div class="flex items-center justify-between mb-2">
                <div class="w-8 h-8 sm:w-10 sm:h-10 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center shadow-md">
                    <i class="fas fa-check-circle text-white text-sm"></i>
                </div>
                <div class="text-right">
                    <p class="text-lg sm:text-lg sm:text-2xl font-bold text-gray-900">{{ number_format($globalTotals['valid_votes'] ?? 0) }}</p>
                    <p class="text-xs text-gray-500">valides</p>
                </div>
            </div>
            <div class="bg-purple-50 rounded-lg p-2">
                <p class="text-xs font-medium text-purple-800">Suffrages exprimés</p>
                <p class="text-xs text-purple-600">Bulletins valides</p>
            </div>
        </div>
    </div>
    
    <!-- Bulletins blancs -->
    <div class="metro-card group hover:shadow-lg transition-all duration-200">
        <div class="p-3 sm:p-4">
            <div class="flex items-center justify-between mb-2">
                <div class="w-8 h-8 sm:w-10 sm:h-10 bg-gradient-to-br from-gray-300 to-gray-400 rounded-xl flex items-center justify-center shadow-md">
                    <i class="fas fa-file text-white text-sm"></i>
                </div>
                <div class="text-right">
                    <p class="text-lg sm:text-lg sm:text-2xl font-bold text-gray-900">{{ number_format($globalTotals['blank_votes'] ?? 0) }}</p>
                    <p class="text-xs text-gray-500">blancs</p>
                </div>
            </div>
            <div class="bg-gray-50 rounded-lg p-2">
                <p class="text-xs font-medium text-gray-800">Bulletins blancs</p>
                <p class="text-xs text-gray-600">Sans choix exprimé</p>
            </div>
        </div>
    </div>

    <!-- Bulletins nuls -->
    <div class="metro-card group hover:shadow-lg transition-all duration-200">
        <div class="p-3 sm:p-4">
            <div class="flex items-center justify-between mb-2">
                <div class="w-8 h-8 sm:w-10 sm:h-10 bg-gradient-to-br from-red-500 to-red-600 rounded-xl flex items-center justify-center shadow-md">
                    <i class="fas fa-times-circle text-white text-sm"></i>
                </div>
                <div class="text-right">
                    <p class="text-lg sm:text-lg sm:text-2xl font-bold text-gray-900">{{ number_format($globalTotals['invalid_votes'] ?? 0) }}</p>
                    <p class="text-xs text-gray-500">nuls</p>
                </div>
            </div>
            <div class="bg-red-50 rounded-lg p-2">
                <p class="text-xs font-medium text-red-800">Bulletins nuls</p>
                <p class="text-xs text-red-600">Bulletins non valides</p>
            </div>
        </div>
    </div>
</div>

<!-- Taux globaux avec progressions circulaires compactes -->
<div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-2 gap-2 sm:gap-3 sm:gap-2 sm:gap-3 sm:gap-2 sm:gap-3 sm:p-4 sm:p-3 sm:p-4 sm:p-6 mb-4 sm:mb-6">
    <!-- Taux de participation -->
    <div class="metro-card">
        <div class="p-3 sm:p-4 sm:p-3 sm:p-4 sm:p-6">
            <div class="flex items-center justify-center mb-3 sm:mb-4">
                <div class="w-8 h-8 sm:w-10 sm:h-10 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl flex items-center justify-center mr-3">
                    <i class="fas fa-chart-pie text-white text-sm"></i>
                </div>
                <h3 class="text-sm sm:text-xl font-bold text-gray-900">Taux de participation</h3>
            </div>
            
            <div class="relative w-32 h-32 mx-auto mb-3 sm:mb-4">
                <svg class="w-32 h-32 transform -rotate-90" viewBox="0 0 100 100">
                    <!-- Cercle de fond -->
                    <circle cx="50" cy="50" r="35" stroke="#e5e7eb" stroke-width="6" fill="none"/>
                    <!-- Cercle de progression -->
                    <circle cx="50" cy="50" r="35" 
                            stroke="url(#participationGradient)" 
                            stroke-width="6" 
                            fill="none"
                            stroke-dasharray="{{ 2 * 3.14159 * 35 }}"
                            stroke-dashoffset="{{ 2 * 3.14159 * 35 * (1 - $globalTotals['participation_rate'] / 100) }}"
                            class="transition-all duration-2000 ease-out"/>
                    <!-- Texte au centre -->
                    <text x="50" y="50" text-anchor="middle" dy="0.3em" class="text-lg sm:text-lg sm:text-2xl font-bold fill-blue-600">
                        {{ $globalTotals['participation_rate'] }}%
                    </text>
                </svg>
                <defs>
                    <linearGradient id="participationGradient" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" style="stop-color:#3b82f6;stop-opacity:1" />
                        <stop offset="100%" style="stop-color:#1d4ed8;stop-opacity:1" />
                    </linearGradient>
                </defs>
            </div>
            
            <div class="text-center">
                <p class="text-sm text-gray-700 mb-2">
                    {{ number_format(($globalTotals['valid_votes'] ?? 0) + ($globalTotals['invalid_votes'] ?? 0)) }} votants sur {{ number_format($globalTotals['total_registered_voters'] ?? 0) }} inscrits
                </p>
                <div class="bg-blue-50 rounded-lg p-3">
                    <p class="text-xs font-medium text-blue-800">
                        @if($globalTotals['participation_rate'] >= 80)
                            <i class="fas fa-star mr-1"></i>Participation excellente
                        @elseif($globalTotals['participation_rate'] >= 60)
                            <i class="fas fa-thumbs-up mr-1"></i>Participation satisfaisante
                        @else
                            <i class="fas fa-exclamation-triangle mr-1"></i>Participation faible
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Taux de validité -->
    <div class="metro-card">
        <div class="p-3 sm:p-4 sm:p-3 sm:p-4 sm:p-6">
            <div class="flex items-center justify-center mb-3 sm:mb-4">
                <div class="w-8 h-8 sm:w-10 sm:h-10 bg-gradient-to-r from-green-500 to-green-600 rounded-xl flex items-center justify-center mr-3">
                    <i class="fas fa-shield-alt text-white text-sm"></i>
                </div>
                <h3 class="text-sm sm:text-xl font-bold text-gray-900">Taux de validité</h3>
            </div>
            
            <div class="relative w-32 h-32 mx-auto mb-3 sm:mb-4">
                <svg class="w-32 h-32 transform -rotate-90" viewBox="0 0 100 100">
                    <!-- Cercle de fond -->
                    <circle cx="50" cy="50" r="35" stroke="#e5e7eb" stroke-width="6" fill="none"/>
                    <!-- Cercle de progression -->
                    <circle cx="50" cy="50" r="35" 
                            stroke="url(#validityGradient)" 
                            stroke-width="6" 
                            fill="none"
                            stroke-dasharray="{{ 2 * 3.14159 * 35 }}"
                            stroke-dashoffset="{{ 2 * 3.14159 * 35 * (1 - $globalTotals['validity_rate'] / 100) }}"
                            class="transition-all duration-2000 ease-out"/>
                    <!-- Texte au centre -->
                    <text x="50" y="50" text-anchor="middle" dy="0.3em" class="text-lg sm:text-lg sm:text-2xl font-bold fill-green-600">
                        {{ $globalTotals['validity_rate'] }}%
                    </text>
                </svg>
                <defs>
                    <linearGradient id="validityGradient" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" style="stop-color:#10b981;stop-opacity:1" />
                        <stop offset="100%" style="stop-color:#047857;stop-opacity:1" />
                    </linearGradient>
                </defs>
            </div>
            
            <div class="text-center">
                <p class="text-sm text-gray-700 mb-2">
                    {{ number_format($globalTotals['valid_votes'] ?? 0) }} valides sur {{ number_format(($globalTotals['valid_votes'] ?? 0) + ($globalTotals['invalid_votes'] ?? 0)) }} votants
                </p>
                <div class="bg-green-50 rounded-lg p-3">
                    <p class="text-xs font-medium text-green-800">
                        @if($globalTotals['validity_rate'] >= 95)
                            <i class="fas fa-star mr-1"></i>Qualité excellente
                        @elseif($globalTotals['validity_rate'] >= 90)
                            <i class="fas fa-thumbs-up mr-1"></i>Qualité satisfaisante
                        @else
                            <i class="fas fa-exclamation-triangle mr-1"></i>Qualité à améliorer
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Classement général des candidats -->
<div class="metro-card mb-8">
    <div class="px-8 py-6 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-indigo-50">
        <div class="flex items-center justify-between">
            <h2 class="text-lg sm:text-lg sm:text-2xl font-bold text-gray-900 flex items-center">
                <i class="fas fa-trophy text-yellow-600 mr-3 sm:mr-4"></i>
                Classement général des candidats
            </h2>
            <div class="flex items-center text-xs sm:text-sm text-gray-600">
                <i class="fas fa-info-circle mr-1 sm:mr-2"></i>
                Classement par nombre de voix obtenues
            </div>
        </div>
    </div>
    
    <div class="overflow-x-auto -mx-4 sm:mx-0">
        <table class="w-full">
            <thead class="bg-gradient-to-r from-gray-50 to-indigo-50">
                <tr>
                    <th class="px-8 py-6 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">
                        <i class="fas fa-medal mr-1 sm:mr-2"></i>Rang
                    </th>
                    <th class="px-8 py-6 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">
                        <i class="fas fa-user mr-1 sm:mr-2"></i>Candidat
                    </th>
                    <th class="px-8 py-6 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">
                        <i class="fas fa-vote-yea mr-1 sm:mr-2"></i>Voix obtenues
                    </th>
                    <th class="px-8 py-6 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">
                        <i class="fas fa-percentage mr-1 sm:mr-2"></i>Pourcentage
                    </th>
                    <th class="px-8 py-6 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">
                        <i class="fas fa-chart-bar mr-1 sm:mr-2"></i>Progression
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @foreach($globalTotals['candidate_totals'] as $index => $candidateTotal)
                <tr class="hover:bg-gradient-to-r hover:from-gray-50 hover:to-indigo-50 transition-all duration-200">
                    <td class="px-8 py-6 whitespace-nowrap">
                        <div class="flex items-center">
                            @if($index == 0)
                                <div class="w-8 h-8 sm:w-10 sm:h-10 sm:w-12 sm:h-12 bg-gradient-to-r from-yellow-400 to-yellow-500 rounded-full flex items-center justify-center mr-3 sm:mr-4 shadow-lg">
                                    <i class="fas fa-crown text-white text-lg"></i>
                                </div>
                            @elseif($index == 1)
                                <div class="w-8 h-8 sm:w-10 sm:h-10 sm:w-12 sm:h-12 bg-gradient-to-r from-gray-300 to-gray-400 rounded-full flex items-center justify-center mr-3 sm:mr-4 shadow-lg">
                                    <i class="fas fa-medal text-white text-lg"></i>
                                </div>
                            @elseif($index == 2)
                                <div class="w-8 h-8 sm:w-10 sm:h-10 sm:w-12 sm:h-12 bg-gradient-to-r from-orange-400 to-orange-500 rounded-full flex items-center justify-center mr-3 sm:mr-4 shadow-lg">
                                    <i class="fas fa-award text-white text-lg"></i>
                                </div>
                            @else
                                <div class="w-8 h-8 sm:w-10 sm:h-10 sm:w-12 sm:h-12 bg-gradient-to-r from-gray-200 to-gray-300 rounded-full flex items-center justify-center mr-3 sm:mr-4 shadow-lg">
                                    <span class="text-gray-600 font-bold text-lg">{{ $index + 1 }}</span>
                                </div>
                            @endif
                            <div>
                                <span class="text-lg sm:text-lg sm:text-2xl font-bold text-gray-900">{{ $index + 1 }}</span>
                                @if($index == 0)
                                    <p class="text-xs text-yellow-600 font-medium">Vainqueur</p>
                                @elseif($index == 1)
                                    <p class="text-xs text-gray-600 font-medium">2ème</p>
                                @elseif($index == 2)
                                    <p class="text-xs text-orange-600 font-medium">3ème</p>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-6 whitespace-nowrap">
                        <div class="flex items-center">
                            @if($candidateTotal['candidate']->photo)
                                <img src="{{ asset('storage/candidates/' . $candidateTotal['candidate']->photo) }}" 
                                     alt="{{ $candidateTotal['candidate']->first_name }} {{ $candidateTotal['candidate']->last_name }}"
                                     class="w-16 h-16 rounded-full object-cover mr-6 border-4 border-white shadow-lg">
                            @else
                                <div class="w-16 h-16 bg-gradient-to-br from-blue-500 via-purple-500 to-indigo-600 rounded-full flex items-center justify-center mr-6 border-4 border-white shadow-lg">
                                    <span class="text-white font-bold text-lg">
                                        {{ strtoupper(substr($candidateTotal['candidate']->first_name, 0, 1) . substr($candidateTotal['candidate']->last_name, 0, 1)) }}
                                    </span>
                                </div>
                            @endif
                            <div>
                                <div class="text-sm sm:text-base sm:text-lg font-bold text-gray-900">
                                    {{ $candidateTotal['candidate']->first_name }} {{ $candidateTotal['candidate']->last_name }}
                                    @if($candidateTotal['candidate']->nickname)
                                        <span class="text-gray-500 font-normal">({{ $candidateTotal['candidate']->nickname }})</span>
                                    @endif
                                </div>
                                <div class="text-sm text-gray-500">
                                    {{ $candidateTotal['candidate']->political_party ?? 'Indépendant' }}
                                </div>
                                @if($candidateTotal['candidate']->bio)
                                <div class="text-xs text-gray-400 mt-1 max-w-xs truncate">
                                    {{ $candidateTotal['candidate']->bio }}
                                </div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-6 whitespace-nowrap">
                        <div class="text-2xl sm:text-3xl font-bold text-gray-900">
                            {{ number_format($candidateTotal['total_votes']) }}
                        </div>
                        <div class="text-sm text-gray-500">voix</div>
                    </td>
                    <td class="px-8 py-6 whitespace-nowrap">
                        <div class="text-2xl sm:text-3xl font-bold text-indigo-600">
                            {{ $candidateTotal['percentage'] }}%
                        </div>
                        <div class="text-sm text-gray-500">des suffrages</div>
                    </td>
                    <td class="px-8 py-6 whitespace-nowrap">
                        <div class="w-full bg-gray-200 rounded-full h-8 shadow-inner">
                            <div class="bg-gradient-to-r from-indigo-500 to-purple-600 h-8 rounded-full transition-all duration-2000 flex items-center justify-end pr-3 shadow-lg" 
                                 style="width: {{ $candidateTotal['percentage'] }}%">
                                <span class="text-white text-sm font-bold">{{ $candidateTotal['percentage'] }}%</span>
                            </div>
                        </div>
                        <div class="text-xs text-gray-500 mt-1">
                            {{ number_format($candidateTotal['total_votes']) }} voix sur {{ number_format($globalTotals['valid_votes'] ?? 0) }} suffrages exprimés
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Résultats par bureau de vote -->
<div class="metro-card">
    <div class="px-8 py-6 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-blue-50">
        <div class="flex items-center justify-between">
            <h2 class="text-lg sm:text-lg sm:text-2xl font-bold text-gray-900 flex items-center">
                <i class="fas fa-building text-blue-600 mr-3 sm:mr-4"></i>
                Résultats par bureau de vote
            </h2>
            <div class="flex items-center text-xs sm:text-sm text-gray-600">
                <i class="fas fa-info-circle mr-1 sm:mr-2"></i>
                {{ $votingOffices->total() }} bureaux au total • Page {{ $votingOffices->currentPage() }} / {{ $votingOffices->lastPage() }}
            </div>
        </div>
    </div>
    
    <div class="overflow-x-auto -mx-4 sm:mx-0">
        <table class="w-full">
            <thead class="bg-gradient-to-r from-gray-50 to-blue-50">
                <tr>
                    <th class="px-8 py-6 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">
                        <i class="fas fa-building mr-1 sm:mr-2"></i>Bureau de vote
                    </th>
                    <th class="px-8 py-6 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">
                        <i class="fas fa-map-marker-alt mr-1 sm:mr-2"></i>Lieu
                    </th>
                    <th class="px-8 py-6 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">
                        <i class="fas fa-users mr-1 sm:mr-2"></i>Inscrits
                    </th>
                    <th class="px-8 py-6 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">
                        <i class="fas fa-vote-yea mr-1 sm:mr-2"></i>Votants
                    </th>
                    <th class="px-8 py-6 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">
                        <i class="fas fa-check-circle mr-1 sm:mr-2"></i>Valides
                    </th>
                    <th class="px-8 py-6 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">
                        <i class="fas fa-chart-pie mr-1 sm:mr-2"></i>Participation
                    </th>
                    <th class="px-8 py-6 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">
                        <i class="fas fa-cog mr-1 sm:mr-2"></i>Actions
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @foreach($resultsByOffice as $officeId => $officeData)
                <tr class="hover:bg-gradient-to-r hover:from-gray-50 hover:to-blue-50 transition-all duration-200">
                    <td class="px-8 py-6 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="w-8 h-8 sm:w-10 sm:h-10 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl flex items-center justify-center mr-3 sm:mr-4">
                                <i class="fas fa-vote-yea text-white"></i>
                            </div>
                            <div>
                                <div class="text-sm sm:text-base sm:text-lg font-bold text-gray-900">
                                    {{ $officeData['office']->name }}
                                </div>
                                <div class="text-sm text-gray-500">
                                    Bureau {{ $officeData['office']->code ?? 'N/A' }}
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-6 whitespace-nowrap">
                        <div class="text-lg font-medium text-gray-900">
                            {{ $officeData['office']->votingPlace->name }}
                        </div>
                        @if($officeData['office']->votingPlace->commune)
                        <div class="text-sm text-gray-500">
                            {{ $officeData['office']->votingPlace->commune->name }}
                        </div>
                        @endif
                        @if($officeData['office']->votingPlace->address)
                        <div class="text-xs text-gray-400">
                            {{ $officeData['office']->votingPlace->address }}
                        </div>
                        @endif
                    </td>
                    <td class="px-8 py-6 whitespace-nowrap">
                        <div class="text-lg sm:text-lg sm:text-2xl font-bold text-gray-900">
                            {{ number_format($officeData['totals']['total_registered_voters'] ?? 0) }}
                        </div>
                        <div class="text-sm text-gray-500">inscrits</div>
                    </td>
                    <td class="px-8 py-6 whitespace-nowrap">
                        <div class="text-lg sm:text-lg sm:text-2xl font-bold text-green-600">
                            {{ number_format($officeData['totals']['total_voters'] ?? 0) }}
                        </div>
                        <div class="text-sm text-gray-500">votants</div>
                    </td>
                    <td class="px-8 py-6 whitespace-nowrap">
                        <div class="text-lg sm:text-lg sm:text-2xl font-bold text-purple-600">
                            {{ number_format($officeData['totals']['total_valid_votes'] ?? 0) }}
                        </div>
                        <div class="text-sm text-gray-500">valides</div>
                    </td>
                    <td class="px-8 py-6 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="w-24 bg-gray-200 rounded-full h-3 mr-3 shadow-inner">
                                <div class="bg-gradient-to-r from-blue-500 to-blue-600 h-3 rounded-full shadow-lg" 
                                     style="width: {{ $officeData['totals']['participation_rate'] ?? 0 }}%"></div>
                            </div>
                            <div class="text-right">
                                <div class="text-sm sm:text-base sm:text-lg font-bold text-gray-900">{{ $officeData['totals']['participation_rate'] ?? 0 }}%</div>
                                <div class="text-xs text-gray-500">participation</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-6 whitespace-nowrap text-xs sm:text-sm font-medium">
                        <div class="flex gap-2">
                            <a href="{{ route('elections.office-results', [$election, $officeData['office']]) }}" 
                               class="inline-flex items-center px-4 py-2 text-xs sm:text-sm font-medium text-blue-600 bg-blue-50 rounded-xl hover:bg-blue-100 hover:text-blue-700 transition-all duration-200 shadow-sm hover:shadow-md">
                                <i class="fas fa-eye mr-1 sm:mr-2"></i>
                                Détails
                            </a>
                            <a href="{{ route('elections.voting-place-results', [$election, $officeData['office']->votingPlace]) }}" 
                               class="inline-flex items-center px-4 py-2 text-xs sm:text-sm font-medium text-purple-600 bg-purple-50 rounded-xl hover:bg-purple-100 hover:text-purple-700 transition-all duration-200 shadow-sm hover:shadow-md">
                                <i class="fas fa-chart-bar mr-1 sm:mr-2"></i>
                                Lieu
                            </a>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination footer -->
<div class="mt-6">
    <div class="px-4">
        <div class="text-center text-sm text-gray-600 mb-3">
            Affichage de {{ $votingOffices->firstItem() }} à {{ $votingOffices->lastItem() }} sur {{ $votingOffices->total() }} bureaux
        </div>

        <!-- Contrôles de pagination centrés et stylés -->
        <div class="flex items-center justify-center">
            <nav class="inline-flex shadow-sm -space-x-px rounded-lg overflow-hidden" aria-label="Pagination">
                @if($votingOffices->onFirstPage())
                    <span class="px-4 py-2 bg-gray-100 text-gray-400 cursor-not-allowed select-none">Précédent</span>
                @else
                    <a href="{{ $votingOffices->appends(request()->query())->previousPageUrl() }}" 
                       class="px-4 py-2 bg-white text-gray-700 hover:bg-gray-50 border border-gray-200">Précédent</a>
                @endif

                <!-- Pages -->
                @foreach ($votingOffices->getUrlRange(max(1, $votingOffices->currentPage()-2), min($votingOffices->lastPage(), $votingOffices->currentPage()+2)) as $page => $url)
                    @if ($page == $votingOffices->currentPage())
                        <span class="px-4 py-2 bg-blue-600 text-white border border-blue-600">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="px-4 py-2 bg-white text-gray-700 hover:bg-gray-50 border border-gray-200">{{ $page }}</a>
                    @endif
                @endforeach

                @if($votingOffices->hasMorePages())
                    <a href="{{ $votingOffices->appends(request()->query())->nextPageUrl() }}" 
                       class="px-4 py-2 bg-white text-gray-700 hover:bg-gray-50 border border-gray-200">Suivant</a>
                @else
                    <span class="px-4 py-2 bg-gray-100 text-gray-400 cursor-not-allowed select-none">Suivant</span>
                @endif
            </nav>
        </div>
    </div>
</div>

@else
<!-- Aucun résultat avec design amélioré -->
<div class="metro-card">
    <div class="px-8 py-20 text-center bg-gradient-to-br from-gray-50 via-indigo-50 to-purple-50">
        <div class="w-32 h-32 bg-gradient-to-br from-indigo-100 to-purple-100 rounded-full flex items-center justify-center mx-auto mb-8 shadow-xl">
            <i class="fas fa-chart-bar text-indigo-500 text-5xl"></i>
        </div>
        <h3 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-3 sm:mb-4">Aucun résultat disponible</h3>
        <p class="text-sm sm:text-xl text-gray-600 mb-8 max-w-2xl mx-auto leading-relaxed">
            Les résultats pour cette élection n'ont pas encore été saisis. 
            Commencez par configurer les bureaux de vote et saisir les résultats.
        </p>
        <div class="flex flex-wrap justify-center gap-2 sm:gap-3 sm:gap-2 sm:gap-3 sm:gap-2 sm:gap-3 sm:p-4">
            <a href="{{ route('elections.voting-offices', $election) }}" 
               class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold rounded-xl hover:from-indigo-700 hover:to-purple-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                <i class="fas fa-building mr-3"></i>Gérer les bureaux de vote
            </a>
            <a href="{{ route('elections.voting-places', $election) }}" 
               class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-red-600 to-orange-600 text-white font-bold rounded-xl hover:from-red-700 hover:to-orange-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                <i class="fas fa-map-marker-alt mr-3"></i>Gérer les lieux de vote
            </a>
        </div>
    </div>
</div>
@endif

@endsection

@push('scripts')
<script>
// Fonction d'export des résultats
function exportResults(format) {
    const url = format === 'pdf' 
        ? '{{ route("elections.results.export-pdf", $election) }}'
        : '{{ route("elections.results.export-excel", $election) }}';
    
    // Créer un lien temporaire pour télécharger le fichier
    const link = document.createElement('a');
    link.href = url;
    link.download = `resultats-{{ \Illuminate\Support\Str::slug($election->name) }}-${new Date().toISOString().split('T')[0]}.${format}`;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

// Animation des progressions au chargement
document.addEventListener('DOMContentLoaded', function() {
    // Animation des barres de progression des candidats
    setTimeout(() => {
        const progressBars = document.querySelectorAll('[style*="width:"]');
        progressBars.forEach((bar, index) => {
            const width = bar.style.width;
            bar.style.width = '0%';
            setTimeout(() => {
                bar.style.width = width;
            }, index * 100);
        });
    }, 500);
    
    // Animation des progressions circulaires
    setTimeout(() => {
        const circles = document.querySelectorAll('circle[stroke-dasharray]');
        circles.forEach((circle, index) => {
            const circumference = circle.getAttribute('stroke-dasharray');
            const finalOffset = parseFloat(circle.getAttribute('stroke-dashoffset'));
            
            circle.style.strokeDashoffset = circumference;
            setTimeout(() => {
                circle.style.transition = 'stroke-dashoffset 2s ease-out';
                circle.style.strokeDashoffset = finalOffset;
            }, index * 300);
        });
    }, 800);
});
</script>
@endpush