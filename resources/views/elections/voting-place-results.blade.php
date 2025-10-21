@extends('layouts.dashboard-v2')

@section('title', 'Résultats - ' . $votingPlace->name)

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- En-tête principal -->
        <div class="bg-white rounded-2xl shadow-xl p-3 sm:p-4 sm:p-6 mb-8">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                <div class="flex items-center mb-4 sm:mb-6 lg:mb-0">
                    <div class="bg-gradient-to-r from-green-600 to-blue-600 rounded-2xl p-3 sm:p-4 mr-6">
                        <i class="fas fa-building text-white text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-2">Résultats du lieu de vote</h1>
                        <p class="text-lg text-gray-600">{{ $election->name }}</p>
                        <p class="text-sm text-gray-500">{{ $votingPlace->name }}</p>
                        @if($votingPlace->commune)
                            <p class="text-sm text-gray-500">{{ $votingPlace->commune->name }}</p>
                        @endif
                    </div>
                </div>
                <div class="flex flex-wrap gap-2 sm:gap-3 sm:gap-2 sm:gap-3 sm:p-4">
                    <a href="{{ route('elections.voting-offices', $election) }}" 
                       class="px-3 sm:px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white rounded-xl font-medium transition-all duration-200 flex items-center">
                        <i class="fas fa-arrow-left mr-1 sm:mr-2"></i>Retour aux bureaux
                    </a>
                    <a href="{{ route('elections.results', $election) }}" 
                       class="px-3 sm:px-6 py-3 bg-purple-600 hover:bg-purple-700 text-white rounded-xl font-medium transition-all duration-200 flex items-center">
                        <i class="fas fa-chart-bar mr-1 sm:mr-2"></i>Résultats globaux
                    </a>
                    <button onclick="window.print()" 
                            class="px-3 sm:px-6 py-3 bg-green-600 hover:bg-green-700 text-white rounded-xl font-medium transition-all duration-200 flex items-center">
                        <i class="fas fa-print mr-1 sm:mr-2"></i>Imprimer
                    </button>
                </div>
            </div>
        </div>

        @if(count($resultsByOffice) > 0)
            <!-- Informations du lieu de vote -->
            <div class="bg-white rounded-2xl shadow-xl p-3 sm:p-4 sm:p-6 mb-8">
                <h2 class="text-sm sm:text-xl font-bold text-gray-900 mb-4 sm:mb-6 flex items-center">
                    <i class="fas fa-info-circle text-blue-600 mr-3"></i>
                    Informations du lieu de vote
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2 sm:gap-3 sm:gap-2 sm:gap-3 sm:p-4 sm:gap-2 sm:gap-3 sm:p-4 sm:p-6">
                    <div class="bg-blue-50 rounded-xl p-3 sm:p-4 sm:p-6 border border-blue-200">
                        <div class="flex items-center">
                            <div class="bg-blue-500 rounded-lg p-3 mr-4">
                                <i class="fas fa-building text-white"></i>
                            </div>
                            <div>
                                <p class="text-xs sm:text-sm text-gray-600 font-medium">Lieu de vote</p>
                                <p class="text-base sm:text-lg font-bold text-gray-900">{{ $votingPlace->name }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-green-50 rounded-xl p-3 sm:p-4 sm:p-6 border border-green-200">
                        <div class="flex items-center">
                            <div class="bg-green-500 rounded-lg p-3 mr-4">
                                <i class="fas fa-map-marker-alt text-white"></i>
                            </div>
                            <div>
                                <p class="text-xs sm:text-sm text-gray-600 font-medium">Adresse</p>
                                <p class="text-base sm:text-lg font-bold text-gray-900">{{ $votingPlace->address ?? 'Non définie' }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-purple-50 rounded-xl p-3 sm:p-4 sm:p-6 border border-purple-200">
                        <div class="flex items-center">
                            <div class="bg-purple-500 rounded-lg p-3 mr-4">
                                <i class="fas fa-vote-yea text-white"></i>
                            </div>
                            <div>
                                <p class="text-xs sm:text-sm text-gray-600 font-medium">Bureaux de vote</p>
                                <p class="text-base sm:text-lg font-bold text-gray-900">{{ count($resultsByOffice) }} bureau(s)</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistiques globales du lieu -->
            <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2 sm:gap-3 sm:gap-2 sm:gap-3 sm:p-4 sm:gap-2 sm:gap-3 sm:p-4 sm:p-6 mb-8">
                <!-- Électeurs inscrits -->
                <div class="bg-white rounded-2xl shadow-xl p-3 sm:p-4 sm:p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 mb-1">Électeurs inscrits</p>
                            <p class="text-2xl sm:text-3xl font-bold text-blue-600">{{ number_format($totalStats['total_registered_voters']) }}</p>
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
                            <p class="text-2xl sm:text-3xl font-bold text-purple-600">{{ number_format($totalStats['total_voters']) }}</p>
                            <p class="text-sm font-semibold text-purple-600">{{ $globalParticipationRate }}%</p>
                        </div>
                        <div class="bg-purple-100 rounded-xl p-3">
                            <i class="fas fa-vote-yea text-purple-600 text-sm sm:text-xl"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-gradient-to-r from-purple-500 to-purple-600 h-2 rounded-full transition-all duration-1000" 
                                 style="width: {{ $globalParticipationRate }}%"></div>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Taux de participation global</p>
                    </div>
                </div>

                <!-- Suffrages exprimés -->
                <div class="bg-white rounded-2xl shadow-xl p-3 sm:p-4 sm:p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 mb-1">Suffrages exprimés</p>
                            <p class="text-2xl sm:text-3xl font-bold text-green-600">{{ number_format($totalStats['total_valid_votes']) }}</p>
                            <p class="text-sm font-semibold text-green-600">{{ $globalValidityRate }}%</p>
                        </div>
                        <div class="bg-green-100 rounded-xl p-3">
                            <i class="fas fa-check-circle text-green-600 text-sm sm:text-xl"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-gradient-to-r from-green-500 to-green-600 h-2 rounded-full transition-all duration-1000" 
                                 style="width: {{ $globalValidityRate }}%"></div>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Taux de validité global</p>
                    </div>
                </div>

                <!-- Bulletins nuls -->
                <div class="bg-white rounded-2xl shadow-xl p-3 sm:p-4 sm:p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 mb-1">Bulletins nuls</p>
                            <p class="text-2xl sm:text-3xl font-bold text-red-600">{{ number_format($totalStats['total_invalid_votes']) }}</p>
                            <p class="text-sm font-semibold text-red-600">
                                {{ $totalStats['total_voters'] > 0 ? round(($totalStats['total_invalid_votes'] / $totalStats['total_voters']) * 100, 2) : 0 }}%
                            </p>
                        </div>
                        <div class="bg-red-100 rounded-xl p-3">
                            <i class="fas fa-times-circle text-red-600 text-sm sm:text-xl"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-gradient-to-r from-red-500 to-red-600 h-2 rounded-full transition-all duration-1000" 
                                 style="width: {{ $totalStats['total_voters'] > 0 ? ($totalStats['total_invalid_votes'] / $totalStats['total_voters']) * 100 : 0 }}%"></div>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Taux d'invalidité global</p>
                    </div>
                </div>
            </div>

            <!-- Résultats globaux par candidat -->
            <div class="bg-white rounded-2xl shadow-xl p-3 sm:p-4 sm:p-6 mb-8">
                <h2 class="text-sm sm:text-xl font-bold text-gray-900 mb-4 sm:mb-6 flex items-center">
                    <i class="fas fa-trophy text-yellow-600 mr-3"></i>
                    Résultats globaux par candidat
                </h2>
                <div class="space-y-4 sm:space-y-6">
                    @php $rank = 1; @endphp
                    @foreach($totalStats['candidate_totals'] as $candidateId => $candidateData)
                        @php
                            $candidate = $candidateData['candidate'];
                            $totalVotes = $candidateData['total_votes'];
                            $percentage = $candidateData['percentage'];
                        @endphp
                        
                        <div class="bg-gradient-to-r from-gray-50 to-gray-100 rounded-2xl p-3 sm:p-4 sm:p-6 hover:shadow-lg transition-all duration-300 border border-gray-200">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <!-- Rang -->
                                    <div class="w-16 h-16 bg-gradient-to-r from-yellow-500 to-orange-600 rounded-2xl flex items-center justify-center mr-6 shadow-lg">
                                        <span class="text-white font-bold text-sm sm:text-xl">#{{ $rank }}</span>
                                    </div>
                                    
                                    <!-- Photo du candidat -->
                                    <div class="w-20 h-20 rounded-2xl overflow-hidden mr-6 border-4 border-white shadow-lg">
                                        @if($candidate->photo)
                                            <img src="{{ asset('storage/candidates/' . $candidate->photo) }}" 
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
                                        <h3 class="text-lg sm:text-2xl font-bold text-gray-900 mb-2">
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
                                    <div class="text-4xl font-bold text-yellow-600 mb-2">
                                        {{ number_format($totalVotes) }}
                                    </div>
                                    <div class="text-sm sm:text-xl font-semibold text-gray-600 mb-1">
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
                                    <span class="text-sm font-medium text-gray-700">Progression globale</span>
                                    <span class="text-sm font-bold text-yellow-600">{{ $percentage }}%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-3">
                                    <div class="bg-gradient-to-r from-yellow-500 to-orange-600 h-3 rounded-full transition-all duration-1000 shadow-sm" 
                                         style="width: {{ $percentage }}%"></div>
                                </div>
                            </div>
                        </div>
                        
                        @php $rank++; @endphp
                    @endforeach
                </div>
            </div>

            <!-- Résultats par bureau de vote -->
            <div class="bg-white rounded-2xl shadow-xl p-3 sm:p-4 sm:p-6 mb-8">
                <h2 class="text-sm sm:text-xl font-bold text-gray-900 mb-4 sm:mb-6 flex items-center">
                    <i class="fas fa-building text-indigo-600 mr-3"></i>
                    Résultats par bureau de vote
                </h2>
                <div class="space-y-8">
                    @foreach($resultsByOffice as $officeId => $officeData)
                        @php
                            $office = $officeData['office'];
                            $officeResults = $officeData['results'];
                            $officeTotals = $officeData['totals'];
                        @endphp
                        
                        <div class="bg-gray-50 rounded-2xl p-3 sm:p-4 sm:p-6 border border-gray-200">
                            <!-- En-tête du bureau -->
                            <div class="flex items-center justify-between mb-4 sm:mb-6">
                                <div class="flex items-center">
                                    <div class="bg-indigo-500 rounded-lg p-3 mr-4">
                                        <i class="fas fa-vote-yea text-white"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-sm sm:text-xl font-bold text-gray-900">{{ $office->name }}</h3>
                                        <p class="text-xs sm:text-sm text-gray-600">Code: {{ $office->code ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="text-xs sm:text-sm text-gray-600">Participation</div>
                                    <div class="text-base sm:text-lg font-bold text-indigo-600">
                                        {{ $officeTotals['total_registered_voters'] > 0 ? round(($officeTotals['total_voters'] / $officeTotals['total_registered_voters']) * 100, 2) : 0 }}%
                                    </div>
                                </div>
                            </div>

                            <!-- Statistiques du bureau -->
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-2 sm:gap-3 sm:gap-2 sm:gap-3 sm:p-4 mb-4 sm:mb-6">
                                <div class="bg-white rounded-xl p-3 sm:p-4 text-center">
                                    <div class="text-xs sm:text-sm text-gray-600">Inscrits</div>
                                    <div class="text-base sm:text-lg font-bold text-blue-600">{{ number_format($officeTotals['total_registered_voters']) }}</div>
                                </div>
                                <div class="bg-white rounded-xl p-3 sm:p-4 text-center">
                                    <div class="text-xs sm:text-sm text-gray-600">Votants</div>
                                    <div class="text-base sm:text-lg font-bold text-purple-600">{{ number_format($officeTotals['total_voters']) }}</div>
                                </div>
                                <div class="bg-white rounded-xl p-3 sm:p-4 text-center">
                                    <div class="text-xs sm:text-sm text-gray-600">Valides</div>
                                    <div class="text-base sm:text-lg font-bold text-green-600">{{ number_format($officeTotals['total_valid_votes']) }}</div>
                                </div>
                                <div class="bg-white rounded-xl p-3 sm:p-4 text-center">
                                    <div class="text-xs sm:text-sm text-gray-600">Nuls</div>
                                    <div class="text-base sm:text-lg font-bold text-red-600">{{ number_format($officeTotals['total_invalid_votes']) }}</div>
                                </div>
                            </div>

                            <!-- Résultats des candidats pour ce bureau -->
                            <div class="space-y-3 sm:space-y-4">
                                @php
                                    $sortedOfficeResults = $officeResults->sortByDesc('votes_received');
                                    $officeRank = 1;
                                @endphp
                                
                                @foreach($sortedOfficeResults as $result)
                                    @php
                                        $percentage = $officeTotals['total_valid_votes'] > 0 ? round(($result->votes_received / $officeTotals['total_valid_votes']) * 100, 2) : 0;
                                        $candidate = $result->candidate;
                                    @endphp
                                    
                                    <div class="bg-white rounded-xl p-3 sm:p-4 flex items-center justify-between">
                                        <div class="flex items-center">
                                            <div class="w-8 h-8 bg-indigo-500 rounded-full flex items-center justify-center mr-3">
                                                <span class="text-white font-bold text-sm">#{{ $officeRank }}</span>
                                            </div>
                                            <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full overflow-hidden mr-4 border-2 border-white shadow-sm">
                                                @if($candidate->photo)
                                                    <img src="{{ asset('storage/candidates/' . $candidate->photo) }}" 
                                                         alt="{{ $candidate->first_name }} {{ $candidate->last_name }}"
                                                         class="w-full h-full object-cover">
                                                @else
                                                    <div class="w-full h-full bg-gradient-to-br from-gray-400 to-gray-600 flex items-center justify-center">
                                                        <i class="fas fa-user text-white text-sm"></i>
                                                    </div>
                                                @endif
                                            </div>
                                            <div>
                                                <h4 class="font-semibold text-gray-900">
                                                    {{ $candidate->first_name }} {{ $candidate->last_name }}
                                                </h4>
                                                @if($candidate->political_party)
                                                    <p class="text-xs sm:text-sm text-gray-600">{{ $candidate->political_party }}</p>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <div class="text-base sm:text-lg font-bold text-indigo-600">{{ number_format($result->votes_received) }}</div>
                                            <div class="text-xs sm:text-sm text-gray-600">{{ $percentage }}%</div>
                                        </div>
                                    </div>
                                    
                                    @php $officeRank++; @endphp
                                @endforeach
                            </div>

                            <!-- Bouton pour voir les détails -->
                            <div class="mt-6 text-center">
                                <a href="{{ route('elections.office-results', [$election, $office]) }}" 
                                   class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-medium transition-colors">
                                    <i class="fas fa-eye mr-1 sm:mr-2"></i>
                                    Voir les détails
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        @else
            <!-- État vide -->
            <div class="bg-white rounded-2xl shadow-xl p-12 text-center">
                <div class="w-32 h-32 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-8">
                    <i class="fas fa-chart-bar text-gray-400 text-4xl"></i>
                </div>
                <h3 class="text-lg sm:text-2xl font-bold text-gray-900 mb-3 sm:mb-4">Aucun résultat enregistré</h3>
                <p class="text-gray-600 mb-8 text-lg">Les résultats pour ce lieu de vote n'ont pas encore été saisis.</p>
                <a href="{{ route('elections.voting-offices', $election) }}" 
                   class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-green-600 to-blue-600 text-white rounded-2xl font-medium hover:from-green-700 hover:to-blue-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                    <i class="fas fa-plus mr-3"></i>
                    Gérer les bureaux de vote
                </a>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
// Animation des barres de progression au chargement
document.addEventListener('DOMContentLoaded', function() {
    const progressBars = document.querySelectorAll('[style*="width:"]');
    progressBars.forEach(bar => {
        const width = bar.style.width;
        bar.style.width = '0%';
        setTimeout(() => {
            bar.style.width = width;
        }, 500);
    });
});
</script>
@endpush
