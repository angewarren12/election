@extends('layouts.app')

@section('title', 'Rapports Régionaux')

@section('content')
<!-- En-tête -->
<div class="mb-8">
    <div class="metro-card">
        <div class="bg-gradient-to-r from-green-600 to-teal-600 px-6 py-6 rounded-t-xl">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                <div class="flex items-center mb-4 lg:mb-0">
                    <div class="w-16 h-16 bg-white bg-opacity-20 rounded-2xl flex items-center justify-center mr-4">
                        <i class="fas fa-map-marked-alt text-white text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-white mb-2">Rapports Régionaux</h1>
                        <p class="text-green-100">Analyses détaillées par région et département</p>
                    </div>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('analytics.dashboard') }}" 
                       class="px-4 py-2 bg-white bg-opacity-20 hover:bg-opacity-30 text-white rounded-xl font-medium transition-all duration-200 flex items-center">
                        <i class="fas fa-arrow-left mr-2"></i>Retour au Tableau de Bord
                    </a>
                    @if($selectedRegion && $selectedElection)
                    <button onclick="exportRegionalReport()" 
                            class="px-4 py-2 bg-white text-green-600 hover:bg-green-50 rounded-xl font-medium transition-all duration-200 flex items-center">
                        <i class="fas fa-download mr-2"></i>Exporter
                    </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Sélecteurs -->
<div class="metro-card mb-8">
    <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-xl font-semibold text-gray-900 flex items-center">
            <i class="fas fa-filter text-green-600 mr-3"></i>
            @if(auth()->user()->isAdmin())
                Sélection des Paramètres
            @else
                Filtres de votre zone d'affectation
            @endif
        </h2>
        @if(!auth()->user()->isAdmin())
        <p class="text-sm text-gray-600 mt-2">
            <i class="fas fa-info-circle mr-2"></i>
            Filtrez les données selon votre zone d'affectation.
        </p>
        @endif
    </div>
    
    <div class="p-6">
        @if(auth()->user()->isAdmin())
        <form method="GET" action="{{ route('analytics.regional') }}" class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Sélection de la région -->
            <div>
                <label for="region_id" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-map-marker-alt text-green-600 mr-2"></i>Région
                </label>
                <select id="region_id" 
                        name="region_id"
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors duration-200">
                    <option value="">Sélectionner une région</option>
                    @foreach($regions as $region)
                        <option value="{{ $region->id }}" {{ request('region_id') == $region->id ? 'selected' : '' }}>
                            {{ $region->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <!-- Sélection de l'élection -->
            <div>
                <label for="election_id" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-vote-yea text-green-600 mr-2"></i>Élection
                </label>
                <select id="election_id" 
                        name="election_id"
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors duration-200">
                    <option value="">Sélectionner une élection</option>
                    @foreach($elections as $election)
                        <option value="{{ $election->id }}" {{ request('election_id') == $election->id ? 'selected' : '' }}>
                            {{ $election->name }} ({{ $election->start_date ? \Carbon\Carbon::parse($election->start_date)->format('Y') : 'N/A' }})
                        </option>
                    @endforeach
                </select>
            </div>
            
            <!-- Bouton d'action -->
            <div class="flex items-end">
                <button type="submit" 
                        class="w-full px-4 py-3 bg-green-600 hover:bg-green-700 text-white font-medium rounded-xl transition-colors duration-200 flex items-center justify-center">
                    <i class="fas fa-search mr-2"></i>Analyser
                </button>
            </div>
        </form>
        @else
        <!-- Filtres pour superviseurs -->
        <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-xl">
            <div class="flex items-start">
                <i class="fas fa-user-check text-blue-600 mr-3 mt-1"></i>
                <div>
                    <h4 class="text-sm font-semibold text-blue-900 mb-1">Votre zone d'affectation</h4>
                    <p class="text-sm text-blue-700">
                        @php
                            $user = auth()->user();
                            $assignedZone = $user->getAssignedZoneName(request('election_id'));
                        @endphp
                        {{ $assignedZone ?: 'Aucune zone assignée' }}
                    </p>
                </div>
            </div>
        </div>
        
        <form method="GET" action="{{ route('analytics.regional') }}" class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Sélection de l'élection (limitée aux élections assignées) -->
            <div>
                <label for="election_id" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-vote-yea text-green-600 mr-2"></i>Élection
                </label>
                <select id="election_id" 
                        name="election_id"
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors duration-200">
                    <option value="">Sélectionner une élection</option>
                    @php
                        $assignedElections = auth()->user()->getAssignedElections();
                    @endphp
                    @foreach($assignedElections as $election)
                        <option value="{{ $election->id }}" {{ request('election_id') == $election->id ? 'selected' : '' }}>
                            {{ $election->name }} ({{ $election->start_date ? \Carbon\Carbon::parse($election->start_date)->format('Y') : 'N/A' }})
                        </option>
                    @endforeach
                </select>
            </div>
            
            <!-- Bouton d'action -->
            <div class="flex items-end">
                <button type="submit" 
                        class="w-full px-4 py-3 bg-green-600 hover:bg-green-700 text-white font-medium rounded-xl transition-colors duration-200 flex items-center justify-center">
                    <i class="fas fa-search mr-2"></i>Analyser
                </button>
            </div>
        </form>
        @endif
    </div>
</div>

@if($selectedRegion && $selectedElection && $regionalData)
<!-- Résultats de l'analyse -->
<div class="space-y-8">
    <!-- En-tête de la région sélectionnée -->
    <div class="metro-card">
        <div class="bg-gradient-to-r from-green-50 to-teal-50 px-6 py-6 rounded-t-xl">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center mr-4">
                        <i class="fas fa-map-marker-alt text-green-600 text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">{{ $selectedRegion->name }}</h2>
                        <p class="text-green-600 font-medium">{{ $selectedElection->name }}</p>
                        <p class="text-sm text-gray-600">
                            {{ $selectedElection->start_date ? \Carbon\Carbon::parse($selectedElection->start_date)->format('d/m/Y') : 'N/A' }} - 
                            {{ $selectedElection->end_date ? \Carbon\Carbon::parse($selectedElection->end_date)->format('d/m/Y') : 'N/A' }}
                        </p>
                    </div>
                </div>
                <div class="text-right">
                    <div class="text-3xl font-bold text-green-600">{{ $regionalData['turnout'] }}%</div>
                    <div class="text-sm text-gray-600">Taux de Participation</div>
                </div>
            </div>
        </div>
    </div>

    <!-- KPIs de la région -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="metro-card">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mr-4">
                        <i class="fas fa-users text-blue-600 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Total des Votes</p>
                        <p class="text-2xl font-bold text-gray-900">{{ number_format($regionalData['total_votes']) }}</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="metro-card">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center mr-4">
                        <i class="fas fa-user-check text-green-600 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Électeurs Inscrits</p>
                        <p class="text-2xl font-bold text-gray-900">{{ number_format($regionalData['total_registered']) }}</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="metro-card">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center mr-4">
                        <i class="fas fa-building text-purple-600 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Départements</p>
                        <p class="text-2xl font-bold text-gray-900">{{ count($regionalData['departments']) }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Graphique de participation par département -->
    <div class="metro-card">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-chart-bar text-green-600 mr-3"></i>
                Participation par Département
            </h3>
        </div>
        <div class="p-6">
            <canvas id="departmentChart" width="400" height="200"></canvas>
        </div>
    </div>

    <!-- Tableau détaillé des départements -->
    <div class="metro-card">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-table text-green-600 mr-3"></i>
                Détail par Département
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Département
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Votes
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Inscrits
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Participation
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Performance
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($regionalData['departments'] as $department)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-building text-green-600 text-sm"></i>
                                </div>
                                <div class="text-sm font-medium text-gray-900">{{ $department['name'] }}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ number_format($department['total_votes']) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ number_format($department['total_registered']) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                    <div class="bg-green-600 h-2 rounded-full" style="width: {{ min(100, $department['turnout']) }}%"></div>
                                </div>
                                <span class="text-sm font-medium text-gray-900">{{ $department['turnout'] }}%</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $performance = $department['turnout'] >= 70 ? 'excellent' : 
                                             ($department['turnout'] >= 50 ? 'bon' : 
                                             ($department['turnout'] >= 30 ? 'moyen' : 'faible'));
                                $color = $performance === 'excellent' ? 'green' : 
                                        ($performance === 'bon' ? 'blue' : 
                                        ($performance === 'moyen' ? 'yellow' : 'red'));
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                bg-{{ $color }}-100 text-{{ $color }}-800">
                                {{ ucfirst($performance) }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@elseif(request()->has('region_id') || request()->has('election_id'))
<!-- Message si aucune donnée -->
<div class="metro-card">
    <div class="p-12 text-center">
        <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-chart-bar text-gray-400 text-3xl"></i>
        </div>
        <h3 class="text-lg font-medium text-gray-900 mb-2">Aucune donnée disponible</h3>
        <p class="text-gray-500 mb-6">Aucune donnée de vote trouvée pour la région et l'élection sélectionnées.</p>
        <a href="{{ route('analytics.regional') }}" 
           class="inline-flex items-center px-6 py-3 bg-green-600 hover:bg-green-700 text-white rounded-xl font-medium transition-all duration-200">
            <i class="fas fa-refresh mr-2"></i>Nouvelle Analyse
        </a>
    </div>
</div>

@else
<!-- Message d'accueil -->
<div class="metro-card">
    <div class="p-12 text-center">
        <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-map-marked-alt text-green-600 text-3xl"></i>
        </div>
        <h3 class="text-lg font-medium text-gray-900 mb-2">Sélectionnez une région et une élection</h3>
        <p class="text-gray-500 mb-6">Choisissez une région et une élection pour voir les analyses détaillées.</p>
    </div>
</div>
@endif

@endsection

@push('scripts')
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
@if($selectedRegion && $selectedElection && $regionalData)
// Données pour le graphique des départements
const departmentData = @json($regionalData['departments']);

// Graphique des départements
const departmentCtx = document.getElementById('departmentChart').getContext('2d');
new Chart(departmentCtx, {
    type: 'bar',
    data: {
        labels: departmentData.map(dept => dept.name),
        datasets: [{
            label: 'Taux de Participation (%)',
            data: departmentData.map(dept => dept.turnout),
            backgroundColor: 'rgba(34, 197, 94, 0.8)',
            borderColor: 'rgba(34, 197, 94, 1)',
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
@endif

// Fonction d'export
function exportRegionalReport() {
    const regionId = '{{ $selectedRegion->id ?? "" }}';
    const electionId = '{{ $selectedElection->id ?? "" }}';
    
    if (regionId && electionId) {
        window.open(`/api/analytics/export?type=regional&election_id=${electionId}&region_id=${regionId}&format=pdf`, '_blank');
    }
}
</script>
@endpush







