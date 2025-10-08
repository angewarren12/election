@extends('layouts.app')

@section('title', 'Comparaison d\'Élections')

@section('content')
<!-- En-tête -->
<div class="mb-8">
    <div class="metro-card">
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-6 rounded-t-xl">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                <div class="flex items-center mb-4 lg:mb-0">
                    <div class="w-16 h-16 bg-white bg-opacity-20 rounded-2xl flex items-center justify-center mr-4">
                        <i class="fas fa-balance-scale text-white text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-white mb-2">Comparaison d'Élections</h1>
                        <p class="text-blue-100">Analyse comparative entre différentes élections</p>
                    </div>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('analytics.dashboard') }}" 
                       class="px-4 py-2 bg-white bg-opacity-20 hover:bg-opacity-30 text-white rounded-xl font-medium transition-all duration-200 flex items-center">
                        <i class="fas fa-arrow-left mr-2"></i>Retour au Tableau de Bord
                    </a>
                    @if($selectedElections->count() >= 2)
                    <button onclick="exportComparisonReport()" 
                            class="px-4 py-2 bg-white text-blue-600 hover:bg-blue-50 rounded-xl font-medium transition-all duration-200 flex items-center">
                        <i class="fas fa-download mr-2"></i>Exporter
                    </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Sélecteurs d'élections -->
<div class="metro-card mb-8">
    <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-xl font-semibold text-gray-900 flex items-center">
            <i class="fas fa-filter text-blue-600 mr-3"></i>
            @if(auth()->user()->isAdmin())
                Sélection des Élections à Comparer
            @else
                Comparaison de vos élections assignées
            @endif
        </h2>
        <p class="text-sm text-gray-600 mt-1">
            @if(auth()->user()->isAdmin())
                Sélectionnez au moins 2 élections pour effectuer une comparaison
            @else
                Sélectionnez au moins 2 élections de votre zone d'affectation pour effectuer une comparaison
            @endif
        </p>
    </div>
    
    <div class="p-6">
        @if(auth()->user()->isAdmin())
        <form method="GET" action="{{ route('analytics.comparison') }}" id="comparisonForm">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
                @foreach($elections as $election)
                <div class="flex items-center p-4 border border-gray-200 rounded-xl hover:bg-gray-50 transition-colors">
                    <input type="checkbox" 
                           id="election_{{ $election->id }}" 
                           name="election_ids[]" 
                           value="{{ $election->id }}"
                           {{ in_array($election->id, request('election_ids', [])) ? 'checked' : '' }}
                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                    <label for="election_{{ $election->id }}" class="ml-3 flex-1 cursor-pointer">
                        <div class="text-sm font-medium text-gray-900">{{ $election->name }}</div>
                        <div class="text-xs text-gray-500">
                            {{ $election->electionType->name ?? 'N/A' }} - 
                            {{ $election->start_date ? \Carbon\Carbon::parse($election->start_date)->format('Y') : 'N/A' }}
                        </div>
                    </label>
                </div>
                @endforeach
            </div>
            
            <div class="flex justify-end">
                <button type="submit" 
                        class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-xl transition-colors duration-200 flex items-center">
                    <i class="fas fa-balance-scale mr-2"></i>Comparer les Élections
                </button>
            </div>
        </form>
        @else
        <!-- Filtres pour superviseurs -->
        <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-xl">
            <div class="flex items-start">
                <i class="fas fa-user-check text-blue-600 mr-3 mt-1"></i>
                <div>
                    <h4 class="text-sm font-semibold text-blue-900 mb-1">Vos élections assignées</h4>
                    <p class="text-sm text-blue-700">
                        Vous pouvez comparer uniquement les élections qui vous sont assignées.
                    </p>
                </div>
            </div>
        </div>
        
        <form method="GET" action="{{ route('analytics.comparison') }}" id="comparisonForm">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
                @php
                    $assignedElections = auth()->user()->getAssignedElections();
                @endphp
                @foreach($assignedElections as $election)
                <div class="flex items-center p-4 border border-gray-200 rounded-xl hover:bg-gray-50 transition-colors">
                    <input type="checkbox" 
                           id="election_{{ $election->id }}" 
                           name="election_ids[]" 
                           value="{{ $election->id }}"
                           {{ in_array($election->id, request('election_ids', [])) ? 'checked' : '' }}
                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                    <label for="election_{{ $election->id }}" class="ml-3 flex-1 cursor-pointer">
                        <div class="text-sm font-medium text-gray-900">{{ $election->name }}</div>
                        <div class="text-xs text-gray-500">
                            {{ $election->electionType->name ?? 'N/A' }} - 
                            {{ $election->start_date ? \Carbon\Carbon::parse($election->start_date)->format('Y') : 'N/A' }}
                        </div>
                    </label>
                </div>
                @endforeach
            </div>
            
            <div class="flex justify-end">
                <button type="submit" 
                        class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-xl transition-colors duration-200 flex items-center">
                    <i class="fas fa-balance-scale mr-2"></i>Comparer les Élections
                </button>
            </div>
        </form>
        @endif
    </div>
</div>

@if($selectedElections->count() >= 2 && $comparisonData)
<!-- Résultats de la comparaison -->
<div class="space-y-8">
    <!-- En-tête de la comparaison -->
    <div class="metro-card">
        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-6 py-6 rounded-t-xl">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">Comparaison de {{ $selectedElections->count() }} Élections</h2>
            <div class="grid grid-cols-1 md:grid-cols-{{ $selectedElections->count() }} gap-4">
                @foreach($selectedElections as $election)
                <div class="bg-white rounded-xl p-4 shadow-sm">
                    <h3 class="font-semibold text-gray-900 mb-2">{{ $election->name }}</h3>
                    <p class="text-sm text-gray-600">{{ $election->electionType->name ?? 'N/A' }}</p>
                    <p class="text-xs text-gray-500">
                        {{ $election->start_date ? \Carbon\Carbon::parse($election->start_date)->format('d/m/Y') : 'N/A' }}
                    </p>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Graphique de comparaison des taux de participation -->
    <div class="metro-card">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-chart-bar text-blue-600 mr-3"></i>
                Comparaison des Taux de Participation
            </h3>
        </div>
        <div class="p-6">
            <canvas id="participationChart" width="400" height="200"></canvas>
        </div>
    </div>

    <!-- Graphique de comparaison du nombre de candidats -->
    <div class="metro-card">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-users text-blue-600 mr-3"></i>
                Comparaison du Nombre de Candidats
            </h3>
        </div>
        <div class="p-6">
            <canvas id="candidatesChart" width="400" height="200"></canvas>
        </div>
    </div>

    <!-- Tableau de comparaison détaillé -->
    <div class="metro-card">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-table text-blue-600 mr-3"></i>
                Tableau de Comparaison Détaillé
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Métrique
                        </th>
                        @foreach($comparisonData as $election)
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            {{ $election['name'] }}<br>
                            <span class="text-xs text-gray-400">({{ $election['year'] }})</span>
                        </th>
                        @endforeach
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Évolution
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <!-- Taux de participation -->
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            <i class="fas fa-percentage text-blue-600 mr-2"></i>
                            Taux de Participation
                        </td>
                        @foreach($comparisonData as $election)
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <div class="flex items-center">
                                <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                    <div class="bg-blue-600 h-2 rounded-full" style="width: {{ min(100, $election['turnout']) }}%"></div>
                                </div>
                                <span class="font-medium">{{ $election['turnout'] }}%</span>
                            </div>
                        </td>
                        @endforeach
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            @php
                                $turnouts = collect($comparisonData)->pluck('turnout');
                                $trend = $turnouts->last() - $turnouts->first();
                                $trendColor = $trend > 0 ? 'text-green-600' : ($trend < 0 ? 'text-red-600' : 'text-gray-600');
                                $trendIcon = $trend > 0 ? 'fa-arrow-up' : ($trend < 0 ? 'fa-arrow-down' : 'fa-minus');
                            @endphp
                            <span class="{{ $trendColor }}">
                                <i class="fas {{ $trendIcon }} mr-1"></i>
                                {{ abs($trend) }}%
                            </span>
                        </td>
                    </tr>
                    
                    <!-- Nombre de candidats -->
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            <i class="fas fa-users text-blue-600 mr-2"></i>
                            Nombre de Candidats
                        </td>
                        @foreach($comparisonData as $election)
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <span class="font-medium">{{ $election['candidates_count'] }}</span>
                        </td>
                        @endforeach
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            @php
                                $candidates = collect($comparisonData)->pluck('candidates_count');
                                $trend = $candidates->last() - $candidates->first();
                                $trendColor = $trend > 0 ? 'text-green-600' : ($trend < 0 ? 'text-red-600' : 'text-gray-600');
                                $trendIcon = $trend > 0 ? 'fa-arrow-up' : ($trend < 0 ? 'fa-arrow-down' : 'fa-minus');
                            @endphp
                            <span class="{{ $trendColor }}">
                                <i class="fas {{ $trendIcon }} mr-1"></i>
                                {{ abs($trend) }}
                            </span>
                        </td>
                    </tr>
                    
                    <!-- Nombre de lieux de vote -->
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            <i class="fas fa-map-marker-alt text-blue-600 mr-2"></i>
                            Lieux de Vote
                        </td>
                        @foreach($comparisonData as $election)
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <span class="font-medium">{{ $election['voting_places_count'] }}</span>
                        </td>
                        @endforeach
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            @php
                                $places = collect($comparisonData)->pluck('voting_places_count');
                                $trend = $places->last() - $places->first();
                                $trendColor = $trend > 0 ? 'text-green-600' : ($trend < 0 ? 'text-red-600' : 'text-gray-600');
                                $trendIcon = $trend > 0 ? 'fa-arrow-up' : ($trend < 0 ? 'fa-arrow-down' : 'fa-minus');
                            @endphp
                            <span class="{{ $trendColor }}">
                                <i class="fas {{ $trendIcon }} mr-1"></i>
                                {{ abs($trend) }}
                            </span>
                        </td>
                    </tr>
                    
                    <!-- Total des votes -->
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            <i class="fas fa-vote-yea text-blue-600 mr-2"></i>
                            Total des Votes
                        </td>
                        @foreach($comparisonData as $election)
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <span class="font-medium">{{ number_format($election['total_votes']) }}</span>
                        </td>
                        @endforeach
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            @php
                                $votes = collect($comparisonData)->pluck('total_votes');
                                $trend = $votes->last() - $votes->first();
                                $trendColor = $trend > 0 ? 'text-green-600' : ($trend < 0 ? 'text-red-600' : 'text-gray-600');
                                $trendIcon = $trend > 0 ? 'fa-arrow-up' : ($trend < 0 ? 'fa-arrow-down' : 'fa-minus');
                            @endphp
                            <span class="{{ $trendColor }}">
                                <i class="fas {{ $trendIcon }} mr-1"></i>
                                {{ number_format(abs($trend)) }}
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Analyse des tendances -->
    <div class="metro-card">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-chart-line text-blue-600 mr-3"></i>
                Analyse des Tendances
            </h3>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Tendance de participation -->
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl p-6">
                    <h4 class="font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-percentage text-blue-600 mr-2"></i>
                        Évolution de la Participation
                    </h4>
                    @php
                        $turnouts = collect($comparisonData)->pluck('turnout');
                        $firstTurnout = $turnouts->first();
                        $lastTurnout = $turnouts->last();
                        $change = $lastTurnout - $firstTurnout;
                        $changePercent = $firstTurnout > 0 ? ($change / $firstTurnout) * 100 : 0;
                    @endphp
                    <div class="text-center">
                        <div class="text-3xl font-bold {{ $change > 0 ? 'text-green-600' : ($change < 0 ? 'text-red-600' : 'text-gray-600') }}">
                            {{ $change > 0 ? '+' : '' }}{{ number_format($change, 1) }}%
                        </div>
                        <p class="text-sm text-gray-600 mt-2">
                            De {{ $firstTurnout }}% à {{ $lastTurnout }}%
                        </p>
                        <p class="text-xs text-gray-500 mt-1">
                            {{ $change > 0 ? 'Amélioration' : ($change < 0 ? 'Diminution' : 'Stable') }} de la participation
                        </p>
                    </div>
                </div>
                
                <!-- Tendance des candidats -->
                <div class="bg-gradient-to-r from-green-50 to-teal-50 rounded-xl p-6">
                    <h4 class="font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-users text-green-600 mr-2"></i>
                        Évolution du Nombre de Candidats
                    </h4>
                    @php
                        $candidates = collect($comparisonData)->pluck('candidates_count');
                        $firstCandidates = $candidates->first();
                        $lastCandidates = $candidates->last();
                        $change = $lastCandidates - $firstCandidates;
                    @endphp
                    <div class="text-center">
                        <div class="text-3xl font-bold {{ $change > 0 ? 'text-green-600' : ($change < 0 ? 'text-red-600' : 'text-gray-600') }}">
                            {{ $change > 0 ? '+' : '' }}{{ $change }}
                        </div>
                        <p class="text-sm text-gray-600 mt-2">
                            De {{ $firstCandidates }} à {{ $lastCandidates }} candidats
                        </p>
                        <p class="text-xs text-gray-500 mt-1">
                            {{ $change > 0 ? 'Augmentation' : ($change < 0 ? 'Diminution' : 'Stable') }} du nombre de candidats
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@elseif(request()->has('election_ids'))
<!-- Message si moins de 2 élections sélectionnées -->
<div class="metro-card">
    <div class="p-12 text-center">
        <div class="w-24 h-24 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-exclamation-triangle text-yellow-600 text-3xl"></i>
        </div>
        <h3 class="text-lg font-medium text-gray-900 mb-2">Sélection insuffisante</h3>
        <p class="text-gray-500 mb-6">Veuillez sélectionner au moins 2 élections pour effectuer une comparaison.</p>
        <a href="{{ route('analytics.comparison') }}" 
           class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-medium transition-all duration-200">
            <i class="fas fa-refresh mr-2"></i>Nouvelle Comparaison
        </a>
    </div>
</div>

@else
<!-- Message d'accueil -->
<div class="metro-card">
    <div class="p-12 text-center">
        <div class="w-24 h-24 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-balance-scale text-blue-600 text-3xl"></i>
        </div>
        <h3 class="text-lg font-medium text-gray-900 mb-2">Sélectionnez des élections à comparer</h3>
        <p class="text-gray-500 mb-6">Choisissez au moins 2 élections pour voir les analyses comparatives.</p>
    </div>
</div>
@endif

@endsection

@push('scripts')
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
@if($selectedElections->count() >= 2 && $comparisonData)
// Données pour les graphiques
const comparisonData = @json($comparisonData);

// Graphique de participation
const participationCtx = document.getElementById('participationChart').getContext('2d');
new Chart(participationCtx, {
    type: 'bar',
    data: {
        labels: comparisonData.map(election => election.name + ' (' + election.year + ')'),
        datasets: [{
            label: 'Taux de Participation (%)',
            data: comparisonData.map(election => election.turnout),
            backgroundColor: 'rgba(59, 130, 246, 0.8)',
            borderColor: 'rgba(59, 130, 246, 1)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                max: 100,
                ticks: {
                    callback: function(value) {
                        return value + '%';
                    }
                }
            }
        }
    }
});

// Graphique des candidats
const candidatesCtx = document.getElementById('candidatesChart').getContext('2d');
new Chart(candidatesCtx, {
    type: 'line',
    data: {
        labels: comparisonData.map(election => election.name + ' (' + election.year + ')'),
        datasets: [{
            label: 'Nombre de Candidats',
            data: comparisonData.map(election => election.candidates_count),
            borderColor: 'rgba(16, 185, 129, 1)',
            backgroundColor: 'rgba(16, 185, 129, 0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        }
    }
});
@endif

// Fonction d'export
function exportComparisonReport() {
    const electionIds = @json(request('election_ids', []));
    
    if (electionIds.length >= 2) {
        const params = new URLSearchParams({
            type: 'comparison',
            format: 'pdf',
            election_ids: electionIds
        });
        window.open(`/api/analytics/export?${params.toString()}`, '_blank');
    }
}

// Validation du formulaire
document.getElementById('comparisonForm').addEventListener('submit', function(e) {
    const checkedBoxes = document.querySelectorAll('input[name="election_ids[]"]:checked');
    if (checkedBoxes.length < 2) {
        e.preventDefault();
        alert('Veuillez sélectionner au moins 2 élections pour effectuer une comparaison.');
    }
});
</script>
@endpush







