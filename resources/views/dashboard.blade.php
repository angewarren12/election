@extends('layouts.app')

@section('title', 'Dashboard - Election CI')
@section('page-title', 'Dashboard')

@section('content')
<div class="min-h-screen">
    <!-- Hero Section -->
    <div class="gradient-bg rounded-2xl p-8 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-4xl font-bold mb-2">Bienvenue, {{ Auth::user()->name }} !</h1>
                <p class="text-blue-100 text-xl">Gérez vos élections avec efficacité et transparence</p>
                    </div>
                    <div class="hidden md:block">
                <div class="w-20 h-20 bg-white bg-opacity-20 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-vote-yea text-4xl text-white"></i>
                </div>
                        </div>
                    </div>
                </div>
                
    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mt-6">
        <!-- Élections Actives -->
        <div class="metro-card group hover:scale-105 transition-all duration-300">
            <div class="flex items-center p-6">
                <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-vote-yea text-2xl text-blue-600"></i>
                        </div>
                <div class="ml-4 flex-1">
                    <p class="text-sm font-medium text-gray-600">Élections Actives</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $totalElections ?? 0 }}</p>
                    <div class="flex items-center mt-1">
                        <i class="fas fa-arrow-up text-green-500 text-xs mr-1"></i>
                        <span class="text-xs text-green-600 font-medium">+12% ce mois</span>
                        </div>
                    </div>
                </div>
            </div>

        <!-- Candidats -->
        <div class="metro-card group hover:scale-105 transition-all duration-300">
            <div class="flex items-center p-6">
                <div class="w-14 h-14 bg-green-100 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-users text-2xl text-green-600"></i>
                        </div>
                <div class="ml-4 flex-1">
                    <p class="text-sm font-medium text-gray-600">Candidats</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $totalCandidates ?? 0 }}</p>
                    <div class="flex items-center mt-1">
                        <i class="fas fa-arrow-up text-green-500 text-xs mr-1"></i>
                        <span class="text-xs text-green-600 font-medium">+8% ce mois</span>
                        </div>
                    </div>
                </div>
            </div>

        <!-- Lieux de Vote -->
        <div class="metro-card group hover:scale-105 transition-all duration-300">
            <div class="flex items-center p-6">
                <div class="w-14 h-14 bg-purple-100 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-map-marker-alt text-2xl text-purple-600"></i>
                        </div>
                <div class="ml-4 flex-1">
                    <p class="text-sm font-medium text-gray-600">Lieux de Vote</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $totalVotingPlaces ?? 0 }}</p>
                    <div class="flex items-center mt-1">
                        <i class="fas fa-arrow-up text-green-500 text-xs mr-1"></i>
                        <span class="text-xs text-green-600 font-medium">+15% ce mois</span>
                        </div>
                    </div>
                </div>
            </div>

        <!-- Résultats -->
        <div class="metro-card group hover:scale-105 transition-all duration-300">
            <div class="flex items-center p-6">
                <div class="w-14 h-14 bg-orange-100 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-chart-bar text-2xl text-orange-600"></i>
                        </div>
                <div class="ml-4 flex-1">
                    <p class="text-sm font-medium text-gray-600">Résultats</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $totalResults ?? 0 }}</p>
                    <div class="flex items-center mt-1">
                        <i class="fas fa-arrow-up text-green-500 text-xs mr-1"></i>
                        <span class="text-xs text-green-600 font-medium">+22% ce mois</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mt-6">
        <!-- Quick Actions -->
        <div class="lg:col-span-2">
            <div class="metro-card">
                <div class="flex items-center justify-between p-6 border-b border-gray-100">
                    <h3 class="text-xl font-bold text-gray-900">Actions Rapides</h3>
                    <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-bolt text-blue-600"></i>
                    </div>
                </div>
                
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <a href="{{ route('elections.create') }}" 
                           class="group flex items-center p-4 bg-gradient-to-r from-blue-50 to-blue-100 rounded-xl hover:from-blue-100 hover:to-blue-200 transition-all duration-300 border border-blue-200">
                            <div class="w-12 h-12 bg-blue-500 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                <i class="fas fa-plus text-white text-lg"></i>
                            </div>
                            <div class="ml-4 flex-1">
                                <h4 class="font-semibold text-gray-900">Nouvelle Élection</h4>
                                <p class="text-sm text-gray-600">Créer une nouvelle élection</p>
                            </div>
                            <i class="fas fa-arrow-right text-blue-500 group-hover:translate-x-1 transition-transform duration-300"></i>
                        </a>

                        <a href="{{ route('hierarchy.index') }}" 
                           class="group flex items-center p-4 bg-gradient-to-r from-green-50 to-green-100 rounded-xl hover:from-green-100 hover:to-green-200 transition-all duration-300 border border-green-200">
                            <div class="w-12 h-12 bg-green-500 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                <i class="fas fa-sitemap text-white text-lg"></i>
                            </div>
                            <div class="ml-4 flex-1">
                                <h4 class="font-semibold text-gray-900">Gérer Hiérarchie</h4>
                                <p class="text-sm text-gray-600">Administrer la structure</p>
                            </div>
                            <i class="fas fa-arrow-right text-green-500 group-hover:translate-x-1 transition-transform duration-300"></i>
                        </a>

                        <a href="{{ route('elections.index') }}" 
                           class="group flex items-center p-4 bg-gradient-to-r from-purple-50 to-purple-100 rounded-xl hover:from-purple-100 hover:to-purple-200 transition-all duration-300 border border-purple-200">
                            <div class="w-12 h-12 bg-purple-500 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                <i class="fas fa-vote-yea text-white text-lg"></i>
                            </div>
                            <div class="ml-4 flex-1">
                                <h4 class="font-semibold text-gray-900">Voir Élections</h4>
                                <p class="text-sm text-gray-600">Consulter les élections</p>
                            </div>
                            <i class="fas fa-arrow-right text-purple-500 group-hover:translate-x-1 transition-transform duration-300"></i>
                        </a>

                        <a href="{{ route('voting-results.index') }}" 
                           class="group flex items-center p-4 bg-gradient-to-r from-orange-50 to-orange-100 rounded-xl hover:from-orange-100 hover:to-orange-200 transition-all duration-300 border border-orange-200">
                            <div class="w-12 h-12 bg-orange-500 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                <i class="fas fa-chart-bar text-white text-lg"></i>
                            </div>
                            <div class="ml-4 flex-1">
                                <h4 class="font-semibold text-gray-900">Résultats</h4>
                                <p class="text-sm text-gray-600">Consulter les résultats</p>
                            </div>
                            <i class="fas fa-arrow-right text-orange-500 group-hover:translate-x-1 transition-transform duration-300"></i>
                        </a>
                    </div>
                    </div>
                </div>
            </div>

        <!-- Recent Activity -->
        <div class="metro-card">
            <div class="flex items-center justify-between p-6 border-b border-gray-100">
                <h3 class="text-xl font-bold text-gray-900">Activité Récente</h3>
                <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-clock text-green-600"></i>
                </div>
            </div>
            
            <div class="p-6">
                <div class="space-y-4">
                    <div class="flex items-start space-x-3">
                        <div class="w-3 h-3 bg-blue-500 rounded-full mt-2 flex-shrink-0"></div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-900">Système initialisé</p>
                            <p class="text-xs text-gray-500">Il y a 2 heures</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-3">
                        <div class="w-3 h-3 bg-green-500 rounded-full mt-2 flex-shrink-0"></div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-900">Base de données configurée</p>
                            <p class="text-xs text-gray-500">Il y a 3 heures</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-3">
                        <div class="w-3 h-3 bg-purple-500 rounded-full mt-2 flex-shrink-0"></div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-900">Hiérarchie géographique chargée</p>
                            <p class="text-xs text-gray-500">Il y a 4 heures</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mt-6 mb-6">
        <!-- Election Status Chart -->
        <div class="metro-card">
            <div class="flex items-center justify-between p-6 border-b border-gray-100">
                <h3 class="text-xl font-bold text-gray-900">Statut des Élections</h3>
                <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-chart-pie text-indigo-600"></i>
                </div>
                        </div>
            <div class="p-6">
                <div class="h-64 flex items-center justify-center">
                    <canvas id="electionStatusChart"></canvas>
                    </div>
                </div>
            </div>

        <!-- Activity Timeline -->
        <div class="metro-card">
            <div class="flex items-center justify-between p-6 border-b border-gray-100">
                <h3 class="text-xl font-bold text-gray-900">Timeline d'Activité</h3>
                <div class="w-10 h-10 bg-pink-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-timeline text-pink-600"></i>
                </div>
                        </div>
            <div class="p-6">
                <div class="h-64 flex items-center justify-center">
                    <canvas id="activityChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

@push('scripts')
<script>
    // Election Status Chart
    const electionStatusCtx = document.getElementById('electionStatusChart').getContext('2d');
    new Chart(electionStatusCtx, {
        type: 'doughnut',
        data: {
            labels: ['Brouillons', 'Actives', 'Terminées', 'Archivées'],
            datasets: [{
                data: [2, 1, 0, 0],
                backgroundColor: [
                    '#94a3b8',
                    '#3b82f6',
                    '#10b981',
                    '#ef4444'
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true
                    }
                }
            }
        }
    });

    // Activity Chart
    const activityCtx = document.getElementById('activityChart').getContext('2d');
    new Chart(activityCtx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jun'],
            datasets: [{
                label: 'Élections',
                data: [0, 0, 0, 0, 0, 1],
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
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
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
</script>
@endpush
@endsection