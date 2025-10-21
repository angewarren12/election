@extends('layouts.dashboard-v2')

@section('title', 'Résultats - ' . $votingOffice->name)

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- En-tête principal -->
        <div class="bg-white rounded-2xl shadow-xl p-3 sm:p-4 sm:p-6 mb-8">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                <div class="flex items-center mb-4 sm:mb-6 lg:mb-0">
                    <div class="bg-gradient-to-r from-purple-600 to-indigo-600 rounded-2xl p-3 sm:p-4 mr-6">
                        <i class="fas fa-chart-bar text-white text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-2">Résultats du bureau de vote</h1>
                        <p class="text-lg text-gray-600">{{ $election->name }}</p>
                        <p class="text-sm text-gray-500">{{ $votingOffice->name ?? 'Bureau de vote' }}</p>
                    </div>
                </div>
                <div class="flex flex-wrap gap-2 sm:gap-3 sm:gap-2 sm:gap-3 sm:p-4">
                    <a href="{{ route('elections.voting-offices', $election) }}" 
                       class="px-3 sm:px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white rounded-xl font-medium transition-all duration-200 flex items-center">
                        <i class="fas fa-arrow-left mr-1 sm:mr-2"></i>Retour aux bureaux
                    </a>
                    @if($election->isResultsEntryEnabled())
                    <a href="{{ route('elections.create-office-results', [$election, $votingOffice]) }}" 
                       class="px-3 sm:px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-medium transition-all duration-200 flex items-center">
                        <i class="fas fa-edit mr-1 sm:mr-2"></i>Modifier les résultats
                    </a>
                    @else
                    <div class="px-3 sm:px-6 py-3 bg-gray-400 text-white rounded-xl font-medium flex items-center cursor-not-allowed" title="Saisie des résultats désactivée par l'administrateur">
                        <i class="fas fa-lock mr-1 sm:mr-2"></i>Saisie désactivée
                    </div>
                    @endif
                    <button onclick="window.print()" 
                            class="px-3 sm:px-6 py-3 bg-green-600 hover:bg-green-700 text-white rounded-xl font-medium transition-all duration-200 flex items-center">
                        <i class="fas fa-print mr-1 sm:mr-2"></i>Imprimer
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
            <div class="bg-white rounded-2xl shadow-xl p-3 sm:p-4 sm:p-6 mb-8">
                <h2 class="text-sm sm:text-xl font-bold text-gray-900 mb-4 sm:mb-6 flex items-center">
                    <i class="fas fa-building text-blue-600 mr-3"></i>
                    Informations du bureau de vote
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2 sm:gap-3 sm:gap-2 sm:gap-3 sm:p-4 sm:gap-2 sm:gap-3 sm:p-4 sm:p-6">
                    <div class="bg-blue-50 rounded-xl p-3 sm:p-4 sm:p-6 border border-blue-200">
                        <div class="flex items-center">
                            <div class="bg-blue-500 rounded-lg p-3 mr-4">
                                <i class="fas fa-building text-white"></i>
                            </div>
                            <div>
                                <p class="text-xs sm:text-sm text-gray-600 font-medium">Bureau de vote</p>
                                <p class="text-base sm:text-lg font-bold text-gray-900">{{ $votingOffice->name ?? 'Non défini' }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-green-50 rounded-xl p-3 sm:p-4 sm:p-6 border border-green-200">
                        <div class="flex items-center">
                            <div class="bg-green-500 rounded-lg p-3 mr-4">
                                <i class="fas fa-map-marker-alt text-white"></i>
                            </div>
                            <div>
                                <p class="text-xs sm:text-sm text-gray-600 font-medium">Lieu de vote</p>
                                <p class="text-base sm:text-lg font-bold text-gray-900">{{ $votingOffice->votingPlace->name ?? 'Non défini' }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-purple-50 rounded-xl p-3 sm:p-4 sm:p-6 border border-purple-200">
                        <div class="flex items-center">
                            <div class="bg-purple-500 rounded-lg p-3 mr-4">
                                <i class="fas fa-calendar text-white"></i>
                            </div>
                            <div>
                                <p class="text-xs sm:text-sm text-gray-600 font-medium">Date de saisie</p>
                                <p class="text-base sm:text-lg font-bold text-gray-900">{{ $results->count() > 0 && $results->first()->created_at ? $results->first()->created_at->format('d/m/Y H:i') : 'Non défini' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistiques générales -->
            <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2 sm:gap-3 sm:gap-2 sm:gap-3 sm:p-4 sm:gap-2 sm:gap-3 sm:p-4 sm:p-6 mb-8">
                <!-- Électeurs inscrits -->
                <div class="bg-white rounded-2xl shadow-xl p-3 sm:p-4 sm:p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 mb-1">Électeurs inscrits</p>
                            <p class="text-2xl sm:text-3xl font-bold text-blue-600">{{ number_format($totalRegisteredVoters) }}</p>
                        </div>
                        <div class="bg-blue-100 rounded-xl p-3">
                            <i class="fas fa-users text-blue-600 text-sm sm:text-xl"></i>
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
                <div class="bg-white rounded-2xl shadow-xl p-3 sm:p-4 sm:p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 mb-1">Votants</p>
                            <p class="text-2xl sm:text-3xl font-bold text-purple-600">{{ number_format($totalVoters) }}</p>
                            <p class="text-sm font-semibold text-purple-600">{{ $participationRate }}%</p>
                        </div>
                        <div class="bg-purple-100 rounded-xl p-3">
                            <i class="fas fa-vote-yea text-purple-600 text-sm sm:text-xl"></i>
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
                <div class="bg-white rounded-2xl shadow-xl p-3 sm:p-4 sm:p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 mb-1">Suffrages exprimés</p>
                            <p class="text-2xl sm:text-3xl font-bold text-green-600">{{ number_format($totalValidVotes) }}</p>
                            <p class="text-sm font-semibold text-green-600">{{ $validityRate }}%</p>
                        </div>
                        <div class="bg-green-100 rounded-xl p-3">
                            <i class="fas fa-check-circle text-green-600 text-sm sm:text-xl"></i>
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
                <div class="bg-white rounded-2xl shadow-xl p-3 sm:p-4 sm:p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 mb-1">Bulletins nuls</p>
                            <p class="text-2xl sm:text-3xl font-bold text-red-600">{{ number_format($totalInvalidVotes) }}</p>
                            <p class="text-sm font-semibold text-red-600">{{ $invalidRate }}%</p>
                        </div>
                        <div class="bg-red-100 rounded-xl p-3">
                            <i class="fas fa-times-circle text-red-600 text-sm sm:text-xl"></i>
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
            <div class="bg-white rounded-2xl shadow-xl p-3 sm:p-4 sm:p-6 mb-8">
                <h2 class="text-sm sm:text-xl font-bold text-gray-900 mb-4 sm:mb-6 flex items-center">
                    <i class="fas fa-chart-pie text-purple-600 mr-3"></i>
                    Synthèse des résultats
                </h2>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Graphique de participation -->
                    <div class="text-center">
                        <div class="bg-gradient-to-br from-purple-50 to-indigo-50 rounded-3xl p-3 sm:p-4 sm:p-6 border border-purple-100">
                            <div class="flex items-center justify-center mb-3 sm:mb-4">
                                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-gradient-to-r from-purple-500 to-indigo-600 rounded-2xl flex items-center justify-center mr-3">
                                    <i class="fas fa-vote-yea text-white text-lg"></i>
                                </div>
                                <h3 class="text-sm sm:text-xl font-bold text-gray-900">Participation électorale</h3>
                            </div>
                            
                            <!-- Graphique circulaire avec Chart.js -->
                            <div class="relative w-64 h-64 mx-auto mb-4 sm:mb-6">
                                <canvas id="participationChart" width="256" height="256"></canvas>
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <div class="text-center">
                                        <div class="text-4xl font-bold text-purple-600 mb-1">{{ $participationRate }}%</div>
                                        <div class="text-sm font-medium text-gray-500 mb-2">Participation</div>
                                @if($participationRate >= 80)
                                            <div class="text-xs font-semibold text-green-600 bg-green-100 px-2 py-1 rounded-full">Excellent</div>
                                @elseif($participationRate >= 60)
                                            <div class="text-xs font-semibold text-yellow-600 bg-yellow-100 px-2 py-1 rounded-full">Bon</div>
                                @else
                                            <div class="text-xs font-semibold text-red-600 bg-red-100 px-2 py-1 rounded-full">Faible</div>
                                @endif
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Statistiques détaillées -->
                            <div class="bg-white rounded-2xl p-3 sm:p-4 border border-purple-100">
                                <div class="grid grid-cols-2 gap-2 sm:gap-3 sm:gap-2 sm:gap-3 sm:p-4 text-sm">
                                    <div class="text-center">
                                        <div class="text-lg sm:text-2xl font-bold text-purple-600">{{ number_format($totalVoters) }}</div>
                                        <div class="text-gray-500">Votants</div>
                                    </div>
                                    <div class="text-center">
                                        <div class="text-lg sm:text-2xl font-bold text-gray-600">{{ number_format($totalRegisteredVoters) }}</div>
                                        <div class="text-gray-500">Inscrits</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Graphique de validité -->
                    <div class="text-center">
                        <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-3xl p-3 sm:p-4 sm:p-6 border border-green-100">
                            <div class="flex items-center justify-center mb-3 sm:mb-4">
                                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-gradient-to-r from-green-500 to-emerald-600 rounded-2xl flex items-center justify-center mr-3">
                                    <i class="fas fa-check-circle text-white text-lg"></i>
                                </div>
                                <h3 class="text-sm sm:text-xl font-bold text-gray-900">Validité des votes</h3>
                            </div>
                            
                            <!-- Graphique circulaire avec Chart.js -->
                            <div class="relative w-64 h-64 mx-auto mb-4 sm:mb-6">
                                <canvas id="validityChart" width="256" height="256"></canvas>
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <div class="text-center">
                                        <div class="text-4xl font-bold text-green-600 mb-1">{{ $validityRate }}%</div>
                                        <div class="text-sm font-medium text-gray-500 mb-2">Validité</div>
                                @if($validityRate >= 95)
                                            <div class="text-xs font-semibold text-green-600 bg-green-100 px-2 py-1 rounded-full">Excellent</div>
                                @elseif($validityRate >= 90)
                                            <div class="text-xs font-semibold text-yellow-600 bg-yellow-100 px-2 py-1 rounded-full">Bon</div>
                                @else
                                            <div class="text-xs font-semibold text-red-600 bg-red-100 px-2 py-1 rounded-full">À améliorer</div>
                                @endif
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Statistiques détaillées -->
                            <div class="bg-white rounded-2xl p-3 sm:p-4 border border-green-100">
                                <div class="grid grid-cols-2 gap-2 sm:gap-3 sm:gap-2 sm:gap-3 sm:p-4 text-sm">
                                    <div class="text-center">
                                        <div class="text-lg sm:text-2xl font-bold text-green-600">{{ number_format($totalValidVotes) }}</div>
                                        <div class="text-gray-500">Valides</div>
                                    </div>
                                    <div class="text-center">
                                        <div class="text-lg sm:text-2xl font-bold text-red-600">{{ number_format($totalVoters - $totalValidVotes) }}</div>
                                        <div class="text-gray-500">Nuls</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Résultats par candidat -->
            <div class="bg-white rounded-2xl shadow-xl p-3 sm:p-4 sm:p-6 mb-8">
                <h2 class="text-sm sm:text-xl font-bold text-gray-900 mb-4 sm:mb-6 flex items-center">
                    <i class="fas fa-user-tie text-indigo-600 mr-3"></i>
                    Résultats par candidat
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2 sm:gap-3 sm:gap-2 sm:gap-3 sm:p-4 sm:gap-2 sm:gap-3 sm:p-4 sm:p-6">
                    @php
                        $sortedResults = $results->sortByDesc('votes_received');
                        $rank = 1;
                    @endphp
                    
                    @foreach($sortedResults as $result)
                        @php
                            $percentage = $totalValidVotes > 0 ? round(($result->votes_received / $totalValidVotes) * 100, 2) : 0;
                            $candidate = $result->candidate;
                            $rankColor = $rank === 1 ? 'from-yellow-400 to-yellow-600' : ($rank === 2 ? 'from-gray-300 to-gray-500' : ($rank === 3 ? 'from-orange-400 to-orange-600' : 'from-indigo-500 to-purple-600'));
                            $rankIcon = $rank === 1 ? 'fas fa-crown' : ($rank === 2 ? 'fas fa-medal' : ($rank === 3 ? 'fas fa-award' : 'fas fa-trophy'));
                        @endphp
                        
                        <div class="group bg-gradient-to-br from-white to-gray-50 rounded-2xl p-3 sm:p-4 sm:p-6 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100 relative overflow-hidden">
                            <!-- Badge de rang avec animation -->
                            <div class="absolute top-3 sm:p-4 right-4">
                                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-gradient-to-r {{ $rankColor }} rounded-full flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                                    @if($rank <= 3)
                                        <i class="{{ $rankIcon }} text-white text-lg"></i>
                                    @else
                                        <span class="text-white font-bold text-sm">#{{ $rank }}</span>
                                    @endif
                                </div>
                                    </div>
                                    
                                    <!-- Photo du candidat -->
                            <div class="flex justify-center mb-3 sm:mb-4">
                                <div class="w-24 h-24 rounded-full overflow-hidden border-4 border-white shadow-xl group-hover:scale-105 transition-transform duration-300">
                                        @if($candidate->photo)
                                        <img src="{{ asset('storage/candidates/' . $candidate->photo) }}" 
                                                 alt="{{ $candidate->first_name }} {{ $candidate->last_name }}"
                                                 class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full bg-gradient-to-br from-gray-400 to-gray-600 flex items-center justify-center">
                                            <i class="fas fa-user text-white text-3xl"></i>
                                            </div>
                                        @endif
                                </div>
                                    </div>
                                    
                                    <!-- Informations du candidat -->
                            <div class="text-center mb-3 sm:mb-4">
                                <h3 class="text-base sm:text-lg font-bold text-gray-900 mb-1">
                                            {{ $candidate->first_name }} {{ $candidate->last_name }}
                                </h3>
                                            @if($candidate->nickname)
                                    <p class="text-xs sm:text-sm text-gray-600 mb-2">"{{ $candidate->nickname }}"</p>
                                            @endif
                                
                                <div class="flex flex-wrap justify-center gap-2 mb-3">
                                            @if($candidate->political_party)
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                    <i class="fas fa-flag mr-1"></i>
                                                    {{ $candidate->political_party }}
                                                </span>
                                            @endif
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                <i class="fas fa-{{ $candidate->gender === 'male' ? 'male' : 'female' }} mr-1"></i>
                                                {{ $candidate->gender === 'male' ? 'Homme' : 'Femme' }}
                                            </span>
                                    </div>
                                </div>
                                
                                <!-- Résultats -->
                            <div class="text-center mb-3 sm:mb-4">
                                <div class="text-2xl sm:text-3xl font-bold text-indigo-600 mb-1">
                                        {{ number_format($result->votes_received) }}
                                    </div>
                                <div class="text-lg font-semibold text-gray-600 mb-1">
                                        {{ $percentage }}%
                                    </div>
                                <div class="text-xs text-gray-500 font-medium">
                                        des suffrages exprimés
                                </div>
                            </div>
                            
                            <!-- Barre de progression -->
                            <div class="mb-3 sm:mb-4">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-xs font-medium text-gray-700">Progression</span>
                                    <span class="text-xs font-bold text-indigo-600">{{ $percentage }}%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-gradient-to-r from-indigo-500 to-purple-600 h-2 rounded-full transition-all duration-1000 shadow-sm" 
                                         style="width: {{ $percentage }}%"></div>
                                </div>
                            </div>
                            
                            <!-- Indicateur de performance -->
                            <div class="text-center">
                                @if($percentage >= 50)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <i class="fas fa-check-circle mr-1"></i>
                                        Excellent
                                    </span>
                                @elseif($percentage >= 25)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                        <i class="fas fa-exclamation-triangle mr-1"></i>
                                        Moyen
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        <i class="fas fa-times-circle mr-1"></i>
                                        Faible
                                    </span>
                                @endif
                            </div>
                        </div>
                        
                        @php $rank++; @endphp
                    @endforeach
                </div>
            </div>

            <!-- Photo du procès-verbal -->
            @if($firstResult->pv_photo)
            <div class="bg-white rounded-2xl shadow-xl p-3 sm:p-4 sm:p-6 mb-8">
                <h2 class="text-sm sm:text-xl font-bold text-gray-900 mb-4 sm:mb-6 flex items-center">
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
            <div class="bg-white rounded-2xl shadow-xl p-3 sm:p-4 sm:p-6 mb-8">
                <h2 class="text-sm sm:text-xl font-bold text-gray-900 mb-4 sm:mb-6 flex items-center">
                    <i class="fas fa-sticky-note text-yellow-600 mr-3"></i>
                    Notes et observations
                </h2>
                <div class="bg-yellow-50 border border-yellow-200 rounded-2xl p-3 sm:p-4 sm:p-6">
                    <p class="text-gray-800 text-lg leading-relaxed">{{ $firstResult->notes }}</p>
                </div>
            </div>
            @endif

            <!-- Informations de traçabilité -->
            <div class="bg-white rounded-2xl shadow-xl p-3 sm:p-4 sm:p-6">
                <h2 class="text-sm sm:text-xl font-bold text-gray-900 mb-4 sm:mb-6 flex items-center">
                    <i class="fas fa-history text-gray-600 mr-3"></i>
                    Informations de traçabilité
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-2 sm:gap-3 sm:gap-2 sm:gap-3 sm:p-4 sm:gap-2 sm:gap-3 sm:p-4 sm:p-6">
                    <div class="bg-gray-50 rounded-xl p-3 sm:p-4 sm:p-6 border border-gray-200">
                        <div class="flex items-center">
                            <div class="bg-gray-500 rounded-lg p-3 mr-4">
                                <i class="fas fa-user text-white"></i>
                            </div>
                            <div>
                                <p class="text-xs sm:text-sm text-gray-600 font-medium">Saisi par</p>
                                <p class="text-base sm:text-lg font-bold text-gray-900">{{ $firstResult->createdBy->name ?? 'Utilisateur' }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 rounded-xl p-3 sm:p-4 sm:p-6 border border-gray-200">
                        <div class="flex items-center">
                            <div class="bg-gray-500 rounded-lg p-3 mr-4">
                                <i class="fas fa-clock text-white"></i>
                            </div>
                            <div>
                                <p class="text-xs sm:text-sm text-gray-600 font-medium">Date de saisie</p>
                                <p class="text-base sm:text-lg font-bold text-gray-900">{{ $firstResult && $firstResult->created_at ? $firstResult->created_at->format('d/m/Y à H:i') : 'Non défini' }}</p>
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
                <h3 class="text-lg sm:text-2xl font-bold text-gray-900 mb-3 sm:mb-4">Aucun résultat enregistré</h3>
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
<div id="pvModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-3 sm:p-4">
    <div class="bg-white rounded-2xl max-w-6xl max-h-full overflow-hidden shadow-2xl">
        <div class="flex items-center justify-between p-3 sm:p-4 sm:p-6 border-b border-gray-200">
            <h3 class="text-sm sm:text-xl font-semibold text-gray-900">Procès-verbal - {{ $votingOffice->name ?? 'Bureau de vote' }}</h3>
            <button onclick="closePvModal()" class="text-gray-400 hover:text-gray-600 transition-colors duration-200 p-2 hover:bg-gray-100 rounded-lg">
                <i class="fas fa-times text-sm sm:text-xl"></i>
            </button>
        </div>
        <div class="p-3 sm:p-4 sm:p-6">
            <img id="pvModalImage" src="" alt="Procès-verbal" class="max-w-full h-auto rounded-xl shadow-lg">
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
    // Créer les graphiques Chart.js
    createCharts();
    
    // Animation des barres de progression des candidats
    const progressBars = document.querySelectorAll('[style*="width:"]');
    if (progressBars.length > 0) {
        progressBars.forEach(bar => {
            const width = bar.style.width;
            bar.style.width = '0%';
            setTimeout(() => {
                bar.style.width = width;
            }, 500);
        });
    }
});

// Fonction pour créer les graphiques Chart.js
function createCharts() {
    // Données pour les graphiques
    const participationRate = {{ $participationRate }};
    const validityRate = {{ $validityRate }};
    
    // Configuration commune pour les graphiques
    const chartOptions = {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '70%',
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                enabled: false
            }
        },
        animation: {
            animateRotate: true,
            duration: 2000,
            easing: 'easeOutQuart'
        }
    };
    
    // Graphique de participation
    const participationCtx = document.getElementById('participationChart');
    if (participationCtx) {
        new Chart(participationCtx, {
            type: 'doughnut',
            data: {
                datasets: [{
                    data: [participationRate, 100 - participationRate],
                    backgroundColor: [
                        'rgba(139, 92, 246, 0.8)',
                        'rgba(243, 244, 246, 0.3)'
                    ],
                    borderColor: [
                        'rgba(139, 92, 246, 1)',
                        'rgba(243, 244, 246, 1)'
                    ],
                    borderWidth: 2,
                    hoverOffset: 4
                }]
            },
            options: chartOptions
        });
    }
    
    // Graphique de validité
    const validityCtx = document.getElementById('validityChart');
    if (validityCtx) {
        new Chart(validityCtx, {
            type: 'doughnut',
            data: {
                datasets: [{
                    data: [validityRate, 100 - validityRate],
                    backgroundColor: [
                        'rgba(16, 185, 129, 0.8)',
                        'rgba(243, 244, 246, 0.3)'
                    ],
                    borderColor: [
                        'rgba(16, 185, 129, 1)',
                        'rgba(243, 244, 246, 1)'
                    ],
                    borderWidth: 2,
                    hoverOffset: 4
                }]
            },
            options: chartOptions
        });
    }
}

    // Animation des barres de progression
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