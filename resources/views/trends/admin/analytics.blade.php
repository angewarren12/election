@extends('layouts.dashboard-v2')

@section('title', 'Analytics des Tendances - Election CI')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-blue-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- En-tête -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 flex items-center">
                        <i class="fas fa-chart-line text-blue-600 mr-3"></i>
                        Analytics des Tendances
                    </h1>
                    <p class="text-gray-600 mt-2">Évolution des tendances d'affluence au cours du temps</p>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('trends.admin.index') }}" 
                       class="px-4 py-2 bg-white bg-opacity-20 hover:bg-opacity-30 text-gray-700 rounded-xl font-medium transition-all duration-200 flex items-center">
                        <i class="fas fa-arrow-left mr-2"></i>Retour aux Tendances
                    </a>
                    <button onclick="generateReport()" 
                            class="px-6 py-3 bg-green-600 hover:bg-green-700 text-white rounded-xl font-medium transition-all duration-200 flex items-center">
                        <i class="fas fa-file-pdf mr-2"></i>Générer Rapport
                    </button>
                </div>
            </div>
        </div>

        <!-- Statistiques générales -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Demandes Total</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $totalRequests }}</p>
                    </div>
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-bell text-blue-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Enregistrements Total</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $totalRecords }}</p>
                    </div>
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-chart-bar text-green-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Votants Total</p>
                        <p class="text-2xl font-bold text-gray-900">{{ number_format($totalVoters) }}</p>
                    </div>
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-users text-purple-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Taux de Réponse</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $responseRate }}%</p>
                    </div>
                    <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-percentage text-yellow-600"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Graphiques -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            
            <!-- Évolution des tendances par heure -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-clock text-blue-600 mr-2"></i>
                    Évolution par Heure
                </h3>
                <div class="h-80">
                    <canvas id="hourlyTrendsChart"></canvas>
                </div>
            </div>

            <!-- Évolution des tendances par jour -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-calendar-day text-green-600 mr-2"></i>
                    Évolution par Jour
                </h3>
                <div class="h-80">
                    <canvas id="dailyTrendsChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Graphiques régionaux -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            
            <!-- Tendances par région -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-map-marked-alt text-purple-600 mr-2"></i>
                    Tendances par Région
                </h3>
                <div class="h-80">
                    <canvas id="regionalTrendsChart"></canvas>
                </div>
            </div>

            <!-- Comparaison des niveaux hiérarchiques -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-sitemap text-orange-600 mr-2"></i>
                    Comparaison Hiérarchique
                </h3>
                <div class="h-80">
                    <canvas id="hierarchyChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Tableau des dernières tendances -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-table text-gray-600 mr-2"></i>
                    Dernières Tendances Enregistrées
                </h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date/Heure</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bureau de Vote</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Région</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Votants</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Enregistré par</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Niveau</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($recentRecords as $record)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $record->recorded_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $record->votingOffice->name }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $record->votingOffice->votingPlace->commune->sousPrefecture->department->region->name }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                {{ number_format($record->voters_count) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $record->recordedBy->name }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    {{ $record->hierarchy_level <= 2 ? 'bg-red-100 text-red-800' : 
                                       ($record->hierarchy_level <= 4 ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800') }}">
                                    {{ $record->recorder_role_name }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                Aucune tendance enregistrée
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
(function() {
    // Données des graphiques (passées depuis le contrôleur)
    const hourlyData = @json($hourlyData);
    const dailyData = @json($dailyData);
    const regionalData = @json($regionalData);
    const hierarchyData = @json($hierarchyData);

    // Configuration des couleurs
    const colors = {
        primary: '#3B82F6',
        success: '#10B981',
        warning: '#F59E0B',
        danger: '#EF4444',
        purple: '#8B5CF6',
        orange: '#F97316'
    };

    // Graphique évolution par heure
    const hourlyCtx = document.getElementById('hourlyTrendsChart');
    if (hourlyCtx) {
        new Chart(hourlyCtx, {
            type: 'line',
            data: {
                labels: hourlyData.labels,
                datasets: [{
                    label: 'Nombre de Votants',
                    data: hourlyData.data,
                    borderColor: colors.primary,
                    backgroundColor: colors.primary + '20',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4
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
                        grid: {
                            color: '#F3F4F6'
                        }
                    },
                    x: {
                        grid: {
                            color: '#F3F4F6'
                        }
                    }
                }
            }
        });
    }

    // Graphique évolution par jour
    const dailyCtx = document.getElementById('dailyTrendsChart');
    if (dailyCtx) {
        new Chart(dailyCtx, {
            type: 'bar',
            data: {
                labels: dailyData.labels,
                datasets: [{
                    label: 'Votants Total',
                    data: dailyData.data,
                    backgroundColor: colors.success + '80',
                    borderColor: colors.success,
                    borderWidth: 2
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
                        grid: {
                            color: '#F3F4F6'
                        }
                    },
                    x: {
                        grid: {
                            color: '#F3F4F6'
                        }
                    }
                }
            }
        });
    }

    // Graphique tendances par région
    const regionalCtx = document.getElementById('regionalTrendsChart');
    if (regionalCtx) {
        new Chart(regionalCtx, {
            type: 'doughnut',
            data: {
                labels: regionalData.labels,
                datasets: [{
                    data: regionalData.data,
                    backgroundColor: [
                        colors.primary,
                        colors.success,
                        colors.warning,
                        colors.danger,
                        colors.purple,
                        colors.orange
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }

    // Graphique comparaison hiérarchique
    const hierarchyCtx = document.getElementById('hierarchyChart');
    if (hierarchyCtx) {
        new Chart(hierarchyCtx, {
            type: 'radar',
            data: {
                labels: hierarchyData.labels,
                datasets: [{
                    label: 'Enregistrements',
                    data: hierarchyData.data,
                    borderColor: colors.purple,
                    backgroundColor: colors.purple + '20',
                    borderWidth: 2,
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
                    r: {
                        beginAtZero: true,
                        grid: {
                            color: '#F3F4F6'
                        }
                    }
                }
            }
        });
    }

    // Fonction de génération de rapport
    window.generateReport = function() {
        // Rediriger vers la page de rapport
        window.open('{{ route("trends.admin.report") }}', '_blank');
    };

})();
</script>
@endpush
@endsection
