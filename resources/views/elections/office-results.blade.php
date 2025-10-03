@extends('layouts.app')

@section('title', 'Résultats - ' . $votingOffice->name)

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- En-tête principal -->
        <div class="bg-white rounded-2xl shadow-xl p-6 mb-8">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                <div class="flex items-center mb-6 lg:mb-0">
                    <div class="bg-gradient-to-r from-purple-600 to-indigo-600 rounded-2xl p-4 mr-6">
                        <i class="fas fa-chart-bar text-white text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">Résultats du bureau de vote</h1>
                        <p class="text-lg text-gray-600">{{ $election->name }}</p>
                        <p class="text-sm text-gray-500">{{ $votingOffice->name ?? 'Bureau de vote' }}</p>
                    </div>
                </div>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('elections.voting-offices', $election) }}" 
                       class="px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white rounded-xl font-medium transition-all duration-200 flex items-center">
                        <i class="fas fa-arrow-left mr-2"></i>Retour aux bureaux
                    </a>
                    <a href="{{ route('elections.create-office-results', [$election, $votingOffice]) }}" 
                       class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-medium transition-all duration-200 flex items-center">
                        <i class="fas fa-edit mr-2"></i>Modifier les résultats
                    </a>
                    <button onclick="window.print()" 
                            class="px-6 py-3 bg-green-600 hover:bg-green-700 text-white rounded-xl font-medium transition-all duration-200 flex items-center">
                        <i class="fas fa-print mr-2"></i>Imprimer
                    </button>
                </div>
            </div>
        </div>

        @if($results->count() > 0)
            @php
                $firstResult = $results->first();
                $totalRegisteredVoters = $firstResult->total_registered_voters ?? 0;
                $totalVoters = $firstResult->total_voters ?? 0;
                $totalValidVotes = $firstResult->total_valid_votes ?? 0;
                $totalInvalidVotes = $firstResult->total_invalid_votes ?? 0;
                $participationRate = $totalRegisteredVoters > 0 ? round(($totalVoters / $totalRegisteredVoters) * 100, 2) : 0;
                $validityRate = $totalVoters > 0 ? round(($totalValidVotes / $totalVoters) * 100, 2) : 0;
                $invalidRate = $totalVoters > 0 ? round(($totalInvalidVotes / $totalVoters) * 100, 2) : 0;
            @endphp

            <!-- Informations du bureau -->
            <div class="bg-white rounded-2xl shadow-xl p-6 mb-8">
                <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                    <i class="fas fa-building text-blue-600 mr-3"></i>
                    Informations du bureau de vote
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-blue-50 rounded-xl p-6 border border-blue-200">
                        <div class="flex items-center">
                            <div class="bg-blue-500 rounded-lg p-3 mr-4">
                                <i class="fas fa-building text-white"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 font-medium">Bureau de vote</p>
                                <p class="text-lg font-bold text-gray-900">{{ $votingOffice->name ?? 'Non défini' }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-green-50 rounded-xl p-6 border border-green-200">
                        <div class="flex items-center">
                            <div class="bg-green-500 rounded-lg p-3 mr-4">
                                <i class="fas fa-map-marker-alt text-white"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 font-medium">Lieu de vote</p>
                                <p class="text-lg font-bold text-gray-900">{{ $votingOffice->votingPlace->name ?? 'Non défini' }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-purple-50 rounded-xl p-6 border border-purple-200">
                        <div class="flex items-center">
                            <div class="bg-purple-500 rounded-lg p-3 mr-4">
                                <i class="fas fa-calendar text-white"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 font-medium">Date de saisie</p>
                                <p class="text-lg font-bold text-gray-900">{{ $results->count() > 0 ? $results->first()->created_at->format('d/m/Y H:i') : 'Non défini' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistiques générales -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Électeurs inscrits -->
                <div class="bg-white rounded-2xl shadow-xl p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 mb-1">Électeurs inscrits</p>
                            <p class="text-3xl font-bold text-blue-600">{{ number_format($totalRegisteredVoters) }}</p>
                        </div>
                        <div class="bg-blue-100 rounded-xl p-3">
                            <i class="fas fa-users text-blue-600 text-xl"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-blue-500 h-2 rounded-full" style="width: 100%"></div>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Base de référence</p>
                    </div>
                </div>

                <!-- Votants -->
                <div class="bg-white rounded-2xl shadow-xl p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 mb-1">Votants</p>
                            <p class="text-3xl font-bold text-purple-600">{{ number_format($totalVoters) }}</p>
                            <p class="text-sm font-semibold text-purple-600">{{ $participationRate }}%</p>
                        </div>
                        <div class="bg-purple-100 rounded-xl p-3">
                            <i class="fas fa-vote-yea text-purple-600 text-xl"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-gradient-to-r from-purple-500 to-purple-600 h-2 rounded-full transition-all duration-1000" 
                                 style="width: {{ $participationRate }}%"></div>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Taux de participation</p>
                    </div>
                </div>

                <!-- Suffrages exprimés -->
                <div class="bg-white rounded-2xl shadow-xl p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 mb-1">Suffrages exprimés</p>
                            <p class="text-3xl font-bold text-green-600">{{ number_format($totalValidVotes) }}</p>
                            <p class="text-sm font-semibold text-green-600">{{ $validityRate }}%</p>
                        </div>
                        <div class="bg-green-100 rounded-xl p-3">
                            <i class="fas fa-check-circle text-green-600 text-xl"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-gradient-to-r from-green-500 to-green-600 h-2 rounded-full transition-all duration-1000" 
                                 style="width: {{ $validityRate }}%"></div>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Taux de validité</p>
                    </div>
                </div>

                <!-- Bulletins nuls -->
                <div class="bg-white rounded-2xl shadow-xl p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 mb-1">Bulletins nuls</p>
                            <p class="text-3xl font-bold text-red-600">{{ number_format($totalInvalidVotes) }}</p>
                            <p class="text-sm font-semibold text-red-600">{{ $invalidRate }}%</p>
                        </div>
                        <div class="bg-red-100 rounded-xl p-3">
                            <i class="fas fa-times-circle text-red-600 text-xl"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-gradient-to-r from-red-500 to-red-600 h-2 rounded-full transition-all duration-1000" 
                                 style="width: {{ $invalidRate }}%"></div>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Taux d'invalidité</p>
                    </div>
                </div>
            </div>

            <!-- Graphiques de synthèse -->
            <div class="bg-white rounded-2xl shadow-xl p-6 mb-8">
                <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                    <i class="fas fa-chart-pie text-purple-600 mr-3"></i>
                    Synthèse des résultats
                </h2>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Graphique circulaire de participation amélioré -->
                    <div class="text-center">
                        <div class="bg-gradient-to-br from-purple-50 to-indigo-50 rounded-3xl p-6 border border-purple-100">
                            <div class="flex items-center justify-center mb-4">
                                <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-indigo-600 rounded-2xl flex items-center justify-center mr-3">
                                    <i class="fas fa-vote-yea text-white text-lg"></i>
                                </div>
                                <h3 class="text-xl font-bold text-gray-900">Participation électorale</h3>
                            </div>
                            
                            <div class="relative w-56 h-56 mx-auto mb-6">
                                <!-- Cercle de fond avec ombre -->
                                <circle cx="50" cy="50" r="45" stroke="#f3f4f6" stroke-width="12" fill="none" class="drop-shadow-sm"/>
                                
                                <!-- Cercle de progression avec animation -->
                                <circle cx="50" cy="50" r="45" 
                                        stroke="url(#participationGradient)" 
                                        stroke-width="12" 
                                        fill="none"
                                        stroke-dasharray="{{ 2 * 3.14159 * 45 }}"
                                        stroke-dashoffset="{{ 2 * 3.14159 * 45 * (1 - $participationRate / 100) }}"
                                        class="transition-all duration-2000 ease-out drop-shadow-lg"
                                        style="filter: drop-shadow(0 4px 8px rgba(139, 92, 246, 0.3));"/>
                                
                                <!-- Texte au centre avec style amélioré -->
                                <text x="50" y="45" text-anchor="middle" class="text-3xl font-bold fill-purple-600">
                                    {{ $participationRate }}%
                                </text>
                                <text x="50" y="60" text-anchor="middle" class="text-sm font-medium fill-gray-500">
                                    Participation
                                </text>
                                
                                <!-- Indicateur de performance -->
                                @if($participationRate >= 80)
                                    <text x="50" y="75" text-anchor="middle" class="text-xs font-semibold fill-green-600">
                                        Excellent
                                    </text>
                                @elseif($participationRate >= 60)
                                    <text x="50" y="75" text-anchor="middle" class="text-xs font-semibold fill-yellow-600">
                                        Bon
                                    </text>
                                @else
                                    <text x="50" y="75" text-anchor="middle" class="text-xs font-semibold fill-red-600">
                                        Faible
                                    </text>
                                @endif
                            </div>
                            
                            <!-- Statistiques détaillées -->
                            <div class="bg-white rounded-2xl p-4 border border-purple-100">
                                <div class="grid grid-cols-2 gap-4 text-sm">
                                    <div class="text-center">
                                        <div class="text-2xl font-bold text-purple-600">{{ number_format($totalVoters) }}</div>
                                        <div class="text-gray-500">Votants</div>
                                    </div>
                                    <div class="text-center">
                                        <div class="text-2xl font-bold text-gray-600">{{ number_format($totalRegisteredVoters) }}</div>
                                        <div class="text-gray-500">Inscrits</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Graphique circulaire de validité amélioré -->
                    <div class="text-center">
                        <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-3xl p-6 border border-green-100">
                            <div class="flex items-center justify-center mb-4">
                                <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-600 rounded-2xl flex items-center justify-center mr-3">
                                    <i class="fas fa-check-circle text-white text-lg"></i>
                                </div>
                                <h3 class="text-xl font-bold text-gray-900">Validité des votes</h3>
                            </div>
                            
                            <div class="relative w-56 h-56 mx-auto mb-6">
                                <!-- Cercle de fond avec ombre -->
                                <circle cx="50" cy="50" r="45" stroke="#f3f4f6" stroke-width="12" fill="none" class="drop-shadow-sm"/>
                                
                                <!-- Cercle de progression avec animation -->
                                <circle cx="50" cy="50" r="45" 
                                        stroke="url(#validityGradient)" 
                                        stroke-width="12" 
                                        fill="none"
                                        stroke-dasharray="{{ 2 * 3.14159 * 45 }}"
                                        stroke-dashoffset="{{ 2 * 3.14159 * 45 * (1 - $validityRate / 100) }}"
                                        class="transition-all duration-2000 ease-out drop-shadow-lg"
                                        style="filter: drop-shadow(0 4px 8px rgba(16, 185, 129, 0.3));"/>
                                
                                <!-- Texte au centre avec style amélioré -->
                                <text x="50" y="45" text-anchor="middle" class="text-3xl font-bold fill-green-600">
                                    {{ $validityRate }}%
                                </text>
                                <text x="50" y="60" text-anchor="middle" class="text-sm font-medium fill-gray-500">
                                    Validité
                                </text>
                                
                                <!-- Indicateur de performance -->
                                @if($validityRate >= 95)
                                    <text x="50" y="75" text-anchor="middle" class="text-xs font-semibold fill-green-600">
                                        Excellent
                                    </text>
                                @elseif($validityRate >= 90)
                                    <text x="50" y="75" text-anchor="middle" class="text-xs font-semibold fill-yellow-600">
                                        Bon
                                    </text>
                                @else
                                    <text x="50" y="75" text-anchor="middle" class="text-xs font-semibold fill-red-600">
                                        À améliorer
                                    </text>
                                @endif
                            </div>
                            
                            <!-- Statistiques détaillées -->
                            <div class="bg-white rounded-2xl p-4 border border-green-100">
                                <div class="grid grid-cols-2 gap-4 text-sm">
                                    <div class="text-center">
                                        <div class="text-2xl font-bold text-green-600">{{ number_format($totalValidVotes) }}</div>
                                        <div class="text-gray-500">Valides</div>
                                    </div>
                                    <div class="text-center">
                                        <div class="text-2xl font-bold text-red-600">{{ number_format($totalVoters - $totalValidVotes) }}</div>
                                        <div class="text-gray-500">Nuls</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Définitions des gradients SVG -->
                <svg class="hidden">
                    <defs>
                        <linearGradient id="participationGradient" x1="0%" y1="0%" x2="100%" y2="0%">
                            <stop offset="0%" style="stop-color:#8b5cf6;stop-opacity:1" />
                            <stop offset="50%" style="stop-color:#7c3aed;stop-opacity:1" />
                            <stop offset="100%" style="stop-color:#6d28d9;stop-opacity:1" />
                        </linearGradient>
                        <linearGradient id="validityGradient" x1="0%" y1="0%" x2="100%" y2="0%">
                            <stop offset="0%" style="stop-color:#10b981;stop-opacity:1" />
                            <stop offset="50%" style="stop-color:#059669;stop-opacity:1" />
                            <stop offset="100%" style="stop-color:#047857;stop-opacity:1" />
                        </linearGradient>
                    </defs>
                </svg>
            </div>

            <!-- Résultats par candidat -->
            <div class="bg-white rounded-2xl shadow-xl p-6 mb-8">
                <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                    <i class="fas fa-user-tie text-indigo-600 mr-3"></i>
                    Résultats par candidat
                </h2>
                <div class="space-y-6">
                    @php
                        $sortedResults = $results->sortByDesc('votes_received');
                        $rank = 1;
                    @endphp
                    
                    @foreach($sortedResults as $result)
                        @php
                            $percentage = $totalValidVotes > 0 ? round(($result->votes_received / $totalValidVotes) * 100, 2) : 0;
                            $candidate = $result->candidate;
                        @endphp
                        
                        <div class="bg-gradient-to-r from-gray-50 to-gray-100 rounded-2xl p-6 hover:shadow-lg transition-all duration-300 border border-gray-200">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <!-- Rang -->
                                    <div class="w-16 h-16 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-2xl flex items-center justify-center mr-6 shadow-lg">
                                        <span class="text-white font-bold text-xl">#{{ $rank }}</span>
                                    </div>
                                    
                                    <!-- Photo du candidat -->
                                    <div class="w-20 h-20 rounded-2xl overflow-hidden mr-6 border-4 border-white shadow-lg">
                                        @if($candidate->photo)
                                            <img src="/storage/candidates/{{ $candidate->photo }}" 
                                                 alt="{{ $candidate->first_name }} {{ $candidate->last_name }}"
                                                 class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full bg-gradient-to-br from-gray-400 to-gray-600 flex items-center justify-center">
                                                <i class="fas fa-user text-white text-2xl"></i>
                                            </div>
                                        @endif
                                    </div>
                                    
                                    <!-- Informations du candidat -->
                                    <div>
                                        <h3 class="text-2xl font-bold text-gray-900 mb-2">
                                            {{ $candidate->first_name }} {{ $candidate->last_name }}
                                            @if($candidate->nickname)
                                                <span class="text-gray-600 font-normal text-lg">({{ $candidate->nickname }})</span>
                                            @endif
                                        </h3>
                                        <div class="flex items-center space-x-4">
                                            @if($candidate->political_party)
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                                    <i class="fas fa-flag mr-1"></i>
                                                    {{ $candidate->political_party }}
                                                </span>
                                            @endif
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800">
                                                <i class="fas fa-{{ $candidate->gender === 'male' ? 'male' : 'female' }} mr-1"></i>
                                                {{ $candidate->gender === 'male' ? 'Homme' : 'Femme' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Résultats -->
                                <div class="text-right">
                                    <div class="text-4xl font-bold text-indigo-600 mb-2">
                                        {{ number_format($result->votes_received) }}
                                    </div>
                                    <div class="text-xl font-semibold text-gray-600 mb-1">
                                        {{ $percentage }}%
                                    </div>
                                    <div class="text-sm text-gray-500 font-medium">
                                        des suffrages exprimés
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Barre de progression -->
                            <div class="mt-6">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-sm font-medium text-gray-700">Progression</span>
                                    <span class="text-sm font-bold text-indigo-600">{{ $percentage }}%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-3">
                                    <div class="bg-gradient-to-r from-indigo-500 to-purple-600 h-3 rounded-full transition-all duration-1000 shadow-sm" 
                                         style="width: {{ $percentage }}%"></div>
                                </div>
                            </div>
                        </div>
                        
                        @php $rank++; @endphp
                    @endforeach
                </div>
            </div>

            <!-- Photo du procès-verbal -->
            @if($firstResult->pv_photo)
            <div class="bg-white rounded-2xl shadow-xl p-6 mb-8">
                <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                    <i class="fas fa-file-image text-green-600 mr-3"></i>
                    Procès-verbal
                </h2>
                <div class="flex justify-center">
                    <div class="relative group cursor-pointer" onclick="openPvModal('{{ $firstResult->pv_photo }}')">
                        <img src="/storage/voting-results/{{ $firstResult->pv_photo }}" 
                             alt="Procès-verbal du bureau {{ $votingOffice->name }}"
                             class="max-w-full h-auto rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300">
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 rounded-2xl transition-all duration-300 flex items-center justify-center">
                            <i class="fas fa-search-plus text-white text-3xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></i>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Notes et observations -->
            @if($firstResult->notes)
            <div class="bg-white rounded-2xl shadow-xl p-6 mb-8">
                <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                    <i class="fas fa-sticky-note text-yellow-600 mr-3"></i>
                    Notes et observations
                </h2>
                <div class="bg-yellow-50 border border-yellow-200 rounded-2xl p-6">
                    <p class="text-gray-800 text-lg leading-relaxed">{{ $firstResult->notes }}</p>
                </div>
            </div>
            @endif

            <!-- Informations de traçabilité -->
            <div class="bg-white rounded-2xl shadow-xl p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                    <i class="fas fa-history text-gray-600 mr-3"></i>
                    Informations de traçabilité
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                        <div class="flex items-center">
                            <div class="bg-gray-500 rounded-lg p-3 mr-4">
                                <i class="fas fa-user text-white"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 font-medium">Saisi par</p>
                                <p class="text-lg font-bold text-gray-900">{{ $firstResult->createdBy->name ?? 'Utilisateur' }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                        <div class="flex items-center">
                            <div class="bg-gray-500 rounded-lg p-3 mr-4">
                                <i class="fas fa-clock text-white"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 font-medium">Date de saisie</p>
                                <p class="text-lg font-bold text-gray-900">{{ $firstResult->created_at->format('d/m/Y à H:i') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        @else
            <!-- État vide -->
            <div class="bg-white rounded-2xl shadow-xl p-12 text-center">
                <div class="w-32 h-32 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-8">
                    <i class="fas fa-chart-bar text-gray-400 text-4xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Aucun résultat enregistré</h3>
                <p class="text-gray-600 mb-8 text-lg">Les résultats pour ce bureau de vote n'ont pas encore été saisis.</p>
                <a href="{{ route('elections.create-office-results', [$election, $votingOffice]) }}" 
                   class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-purple-600 to-indigo-600 text-white rounded-2xl font-medium hover:from-purple-700 hover:to-indigo-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                    <i class="fas fa-plus mr-3"></i>
                    Saisir les résultats
                </a>
            </div>
        @endif
    </div>
</div>

<!-- Modal pour agrandir la photo du PV -->
<div id="pvModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-6xl max-h-full overflow-hidden shadow-2xl">
        <div class="flex items-center justify-between p-6 border-b border-gray-200">
            <h3 class="text-xl font-semibold text-gray-900">Procès-verbal - {{ $votingOffice->name ?? 'Bureau de vote' }}</h3>
            <button onclick="closePvModal()" class="text-gray-400 hover:text-gray-600 transition-colors duration-200 p-2 hover:bg-gray-100 rounded-lg">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <div class="p-6">
            <img id="pvModalImage" src="" alt="Procès-verbal" class="max-w-full h-auto rounded-xl shadow-lg">
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function openPvModal(photoName) {
    document.getElementById('pvModalImage').src = '/storage/voting-results/' + photoName;
    document.getElementById('pvModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closePvModal() {
    document.getElementById('pvModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
}

// Fermer le modal en cliquant sur le fond
document.getElementById('pvModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closePvModal();
    }
});

// Fermer le modal avec la touche Échap
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closePvModal();
    }
});

// Animation des barres de progression au chargement
document.addEventListener('DOMContentLoaded', function() {
    // Animation des barres de progression des candidats
    const progressBars = document.querySelectorAll('[style*="width:"]');
    progressBars.forEach(bar => {
        const width = bar.style.width;
        bar.style.width = '0%';
        setTimeout(() => {
            bar.style.width = width;
        }, 500);
    });
    
    // Animation des progressions circulaires
    setTimeout(() => {
        animateCircularProgress();
    }, 300);
});

// Fonction pour animer les progressions circulaires
function animateCircularProgress() {
    const circles = document.querySelectorAll('circle[stroke-dasharray]');
    
    circles.forEach((circle, index) => {
        const circumference = circle.getAttribute('stroke-dasharray');
        const percentage = parseFloat(circle.getAttribute('stroke-dashoffset')) || 0;
        const finalOffset = parseFloat(circle.getAttribute('stroke-dashoffset'));
        
        // Réinitialiser l'animation
        circle.style.strokeDashoffset = circumference;
        
        // Animer vers la valeur finale
        setTimeout(() => {
            circle.style.transition = 'stroke-dashoffset 2s ease-out';
            circle.style.strokeDashoffset = finalOffset;
        }, index * 200); // Délai échelonné pour chaque cercle
    });
    
    // Animation des indicateurs de performance
    setTimeout(() => {
        const indicators = document.querySelectorAll('text[fill="green-600"], text[fill="yellow-600"], text[fill="red-600"]');
        indicators.forEach((indicator, index) => {
            indicator.style.opacity = '0';
            indicator.style.transform = 'scale(0.8)';
            indicator.style.transition = 'all 0.5s ease-out';
            
            setTimeout(() => {
                indicator.style.opacity = '1';
                indicator.style.transform = 'scale(1)';
            }, 1000 + (index * 100));
        });
    }, 1500);
}
</script>
@endpush