@extends('layouts.dashboard-v2')

@section('title', 'Dashboard V2 - Election CI')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-blue-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- En-tête -->
        <div class="mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 flex items-center">
                        <i class="fas fa-tachometer-alt text-blue-600 mr-3"></i>
                        Dashboard Élections
                    </h1>
                    <p class="text-gray-600 mt-2">Vue d'ensemble du système de gestion électorale</p>
                </div>
                <div class="mt-4 sm:mt-0 flex flex-wrap gap-2 sm:gap-3">
                    @if(auth()->user()->isAdmin())
                    <a href="{{ route('elections.index') }}" 
                       class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-xl font-medium transition-all duration-200 flex items-center">
                        <i class="fas fa-plus mr-2"></i>Nouvelle Élection
                    </a>
                    @endif
                    <a href="{{ route('realtime.index') }}" 
                       class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-xl font-medium transition-all duration-200 flex items-center">
                        <i class="fas fa-chart-line mr-2"></i>Monitoring
                    </a>
                </div>
            </div>
        </div>

        <!-- Contrôle d'accès aux résultats (Admin uniquement) -->
        @if(auth()->user()->isAdmin())
        <div class="mb-8">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-purple-600 to-indigo-600 px-6 py-6">
                    <h2 class="text-xl font-bold text-white flex items-center">
                        <i class="fas fa-shield-alt mr-3"></i>
                        Contrôle d'Accès aux Résultats
                    </h2>
                    <p class="text-purple-100 mt-2">Activez ou désactivez la saisie des résultats pour tous les utilisateurs</p>
                </div>
                
                <div class="p-6">
                    @php
                        $activeElection = \App\Models\Election::where('is_active', true)->first();
                    @endphp
                    
                    @if($activeElection)
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">{{ $activeElection->name }}</h3>
                                <div class="flex items-center gap-4 mt-2">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $activeElection->isResultsEntryEnabled() ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        <i class="fas fa-circle mr-2 text-xs"></i>
                                        {{ $activeElection->isResultsEntryEnabled() ? 'Saisie Activée' : 'Saisie Désactivée' }}
                                    </span>
                                    
                                    @if($activeElection->isResultsEntryEnabled() && $activeElection->results_entry_enabled_at)
                                        <span class="text-sm text-gray-600">
                                            Activé le {{ $activeElection->results_entry_enabled_at->format('d/m/Y à H:i') }}
                                            @if($activeElection->resultsEntryEnabledBy)
                                                par {{ $activeElection->resultsEntryEnabledBy->name }}
                                            @endif
                                        </span>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="flex gap-3">
                                <button id="toggleResultsAccess" 
                                        data-election-id="{{ $activeElection->id }}"
                                        data-enabled="{{ $activeElection->isResultsEntryEnabled() ? 'true' : 'false' }}"
                                        class="px-6 py-3 {{ $activeElection->isResultsEntryEnabled() ? 'bg-red-600 hover:bg-red-700' : 'bg-green-600 hover:bg-green-700' }} text-white rounded-xl font-medium transition-all duration-200 flex items-center">
                                    <i class="fas {{ $activeElection->isResultsEntryEnabled() ? 'fa-lock' : 'fa-unlock' }} mr-2"></i>
                                    {{ $activeElection->isResultsEntryEnabled() ? 'Désactiver' : 'Activer' }} la Saisie
                                </button>
                                
                                <button id="refreshResultsStatus" 
                                        class="px-4 py-3 bg-gray-600 hover:bg-gray-700 text-white rounded-xl font-medium transition-all duration-200 flex items-center">
                                    <i class="fas fa-sync-alt mr-2"></i>
                                    Actualiser
                                </button>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-8">
                            <i class="fas fa-exclamation-triangle text-4xl text-yellow-500 mb-4"></i>
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">Aucune élection active</h3>
                            <p class="text-gray-600">Il n'y a actuellement aucune élection active pour contrôler l'accès aux résultats.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        @endif

        <!-- Statistiques principales -->
        <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-sm p-4 sm:p-6 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs sm:text-sm font-medium text-gray-600">Total Élections</p>
                        <p class="text-lg sm:text-2xl font-bold text-blue-600">{{ \App\Models\Election::count() }}</p>
                    </div>
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-vote-yea text-blue-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-4 sm:p-6 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs sm:text-sm font-medium text-gray-600">Élections Actives</p>
                        <p class="text-lg sm:text-2xl font-bold text-green-600">{{ \App\Models\Election::where('status', 'active')->count() }}</p>
                    </div>
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-play-circle text-green-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-4 sm:p-6 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs sm:text-sm font-medium text-gray-600">Lieux de Vote</p>
                        <p class="text-lg sm:text-2xl font-bold text-purple-600">{{ \App\Models\VotingPlace::count() }}</p>
                    </div>
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-map-marker-alt text-purple-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-4 sm:p-6 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs sm:text-sm font-medium text-gray-600">Utilisateurs</p>
                        <p class="text-lg sm:text-2xl font-bold text-orange-600">{{ \App\Models\User::count() }}</p>
                    </div>
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-users text-orange-600"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions rapides -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-sm p-4 sm:p-6 border border-gray-100">
                <div class="flex items-center mb-4">
                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-vote-yea text-blue-600"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Gestion des Élections</h3>
                </div>
                <p class="text-gray-600 text-sm mb-4">Créez et gérez les élections</p>
                <a href="{{ route('elections.index') }}" 
                   class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium transition-colors duration-200">
                    <i class="fas fa-arrow-right mr-2"></i>Accéder
                </a>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-4 sm:p-6 border border-gray-100">
                <div class="flex items-center mb-4">
                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-chart-line text-green-600"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Monitoring Temps Réel</h3>
                </div>
                <p class="text-gray-600 text-sm mb-4">Surveillez les votes en temps réel</p>
                <a href="{{ route('realtime.index') }}" 
                   class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm font-medium transition-colors duration-200">
                    <i class="fas fa-arrow-right mr-2"></i>Accéder
                </a>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-4 sm:p-6 border border-gray-100">
                <div class="flex items-center mb-4">
                    <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-calculator text-purple-600"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Comptage des Votes</h3>
                </div>
                <p class="text-gray-600 text-sm mb-4">Comptez les votes par bureau</p>
                <a href="{{ route('counting.index') }}" 
                   class="inline-flex items-center px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg text-sm font-medium transition-colors duration-200">
                    <i class="fas fa-arrow-right mr-2"></i>Accéder
                </a>
            </div>
        </div>

        <!-- Élections récentes -->
        @if(\App\Models\Election::count() > 0)
        <div class="bg-white rounded-xl shadow-sm p-4 sm:p-6 border border-gray-100">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-history text-gray-600 mr-2"></i>
                Élections Récentes
            </h3>
            <div class="space-y-3">
                @forelse(\App\Models\Election::with('electionType')->latest()->take(3)->get() as $election)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-vote-yea text-blue-600 text-sm"></i>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900">{{ $election->name }}</p>
                            <p class="text-sm text-gray-500">{{ $election->electionType->name ?? 'Type non défini' }}</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="px-2 py-1 rounded-full text-xs font-medium
                            @if($election->status === 'active') bg-green-100 text-green-800
                            @elseif($election->status === 'completed') bg-blue-100 text-blue-800
                            @else bg-gray-100 text-gray-800
                            @endif">
                            {{ ucfirst($election->status) }}
                        </span>
                        <a href="{{ route('elections.show', $election) }}" 
                           class="text-blue-600 hover:text-blue-800 text-sm">
                            <i class="fas fa-eye"></i>
                        </a>
                    </div>
                </div>
                @empty
                <p class="text-gray-500 text-center py-4">Aucune élection trouvée</p>
                @endforelse
            </div>
        </div>
        @endif

    </div>
</div>
        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Quick Actions -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                    <div class="p-6 border-b border-gray-100">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-gray-900">Actions Rapides</h3>
                            <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-bolt text-blue-600"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            
                            @if(auth()->user()->isAdmin())
                                <!-- Admin Actions -->
                                <a href="{{ route('elections.index') }}" class="group p-4 bg-gradient-to-r from-blue-50 to-blue-100 rounded-lg border border-blue-200 hover:shadow-md transition-all duration-200">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                                            <i class="fas fa-vote-yea text-white"></i>
                                        </div>
                                        <div>
                                            <h4 class="font-medium text-gray-900">Gérer les Élections</h4>
                                            <p class="text-sm text-gray-600">Créer et configurer</p>
                                        </div>
                                    </div>
                                </a>

                                <a href="{{ route('admin.users.index') }}" class="group p-4 bg-gradient-to-r from-green-50 to-green-100 rounded-lg border border-green-200 hover:shadow-md transition-all duration-200">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-green-600 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                                            <i class="fas fa-users text-white"></i>
                                        </div>
                                        <div>
                                            <h4 class="font-medium text-gray-900">Gérer les Utilisateurs</h4>
                                            <p class="text-sm text-gray-600">Créer et assigner</p>
                                        </div>
                                    </div>
                                </a>

                                <a href="{{ route('analytics.dashboard', 1) }}" class="group p-4 bg-gradient-to-r from-purple-50 to-purple-100 rounded-lg border border-purple-200 hover:shadow-md transition-all duration-200">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-purple-600 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                                            <i class="fas fa-chart-bar text-white"></i>
                                        </div>
                                        <div>
                                            <h4 class="font-medium text-gray-900">Analytics</h4>
                                            <p class="text-sm text-gray-600">Rapports et analyses</p>
                                        </div>
                                    </div>
                                </a>

                                <a href="{{ route('realtime.index') }}" class="group p-4 bg-gradient-to-r from-orange-50 to-orange-100 rounded-lg border border-orange-200 hover:shadow-md transition-all duration-200">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-orange-600 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                                            <i class="fas fa-chart-line text-white"></i>
                                        </div>
                                        <div>
                                            <h4 class="font-medium text-gray-900">Tendances</h4>
                                            <p class="text-sm text-gray-600">Demandes d'affluence</p>
                                        </div>
                                    </div>
                                </a>
                            @else
                                <!-- Supervisor Actions -->
                                @if($election)
                                    @php
                                        $userRole = auth()->user()->getPrimaryRole($election->id);
                                    @endphp

                                    @if($userRole === 'voting_place_supervisor')
                                        <!-- Actions pour Superviseur de Lieu de Vote -->
                                        @php
                                            $votingPlaces = auth()->user()->getAssignedVotingPlaces($election->id);
                                        @endphp
                                        
                                        @foreach($votingPlaces->take(2) as $place)
                                            <a href="{{ route('elections.voting-offices', $election->id) }}?voting_place_id={{ $place->id }}" class="group p-4 bg-gradient-to-r from-blue-50 to-blue-100 rounded-lg border border-blue-200 hover:shadow-md transition-all duration-200">
                                                <div class="flex items-center space-x-3">
                                                    <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                                                        <i class="fas fa-building text-white"></i>
                                                    </div>
                                                    <div>
                                                        <h4 class="font-medium text-gray-900">{{ $place->name }}</h4>
                                                        <p class="text-sm text-gray-600">Voir les bureaux</p>
                                                    </div>
                                                </div>
                                            </a>
                                        @endforeach

                                        <a href="{{ route('counting.index') }}" class="group p-4 bg-gradient-to-r from-green-50 to-green-100 rounded-lg border border-green-200 hover:shadow-md transition-all duration-200">
                                            <div class="flex items-center space-x-3">
                                                <div class="w-10 h-10 bg-green-600 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                                                    <i class="fas fa-chart-line text-white"></i>
                                                </div>
                                                <div>
                                                    <h4 class="font-medium text-gray-900">Tendances</h4>
                                                    <p class="text-sm text-gray-600">Enregistrer l'affluence</p>
                                                </div>
                                            </div>
                                        </a>

                                        @if($votingPlaces->count() > 2)
                                            <a href="{{ route('elections.voting-places', $election->id) }}" class="group p-4 bg-gradient-to-r from-purple-50 to-purple-100 rounded-lg border border-purple-200 hover:shadow-md transition-all duration-200">
                                                <div class="flex items-center space-x-3">
                                                    <div class="w-10 h-10 bg-purple-600 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                                                        <i class="fas fa-list text-white"></i>
                                                    </div>
                                                    <div>
                                                        <h4 class="font-medium text-gray-900">Tous mes lieux</h4>
                                                        <p class="text-sm text-gray-600">{{ $votingPlaces->count() }} lieu(x) de vote</p>
                                                    </div>
                                                </div>
                                            </a>
                                        @endif
                                    @else
                                        <!-- Actions pour autres superviseurs -->
                                        <a href="{{ route('elections.show', $election->id) }}" class="group p-4 bg-gradient-to-r from-blue-50 to-blue-100 rounded-lg border border-blue-200 hover:shadow-md transition-all duration-200">
                                            <div class="flex items-center space-x-3">
                                                <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                                                    <i class="fas fa-eye text-white"></i>
                                                </div>
                                                <div>
                                                    <h4 class="font-medium text-gray-900">Voir l'Élection</h4>
                                                    <p class="text-sm text-gray-600">{{ $election->name }}</p>
                                                </div>
                                            </div>
                                        </a>
                                    @endif
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                <div class="p-6 border-b border-gray-100">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900">Activité Récente</h3>
                        <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-clock text-green-600"></i>
                        </div>
                    </div>
                </div>
                
                <div class="p-6">
                    <div class="space-y-4">
                        <div class="flex items-start space-x-3">
                            <div class="w-2 h-2 bg-blue-500 rounded-full mt-2 flex-shrink-0"></div>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-900">Connexion réussie</p>
                                <p class="text-xs text-gray-500">Il y a quelques minutes</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start space-x-3">
                            <div class="w-2 h-2 bg-green-500 rounded-full mt-2 flex-shrink-0"></div>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-900">Dashboard V2 chargé</p>
                                <p class="text-xs text-gray-500">Maintenant</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start space-x-3">
                            <div class="w-2 h-2 bg-purple-500 rounded-full mt-2 flex-shrink-0"></div>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-900">Interface mise à jour</p>
                                <p class="text-xs text-gray-500">Version améliorée</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mt-8">
            <!-- Election Status Chart -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                <div class="p-6 border-b border-gray-100">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900">Statut des Élections</h3>
                        <div class="w-8 h-8 bg-indigo-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-chart-pie text-indigo-600"></i>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    <div class="h-64 flex items-center justify-center">
                        <canvas id="electionStatusChartV2"></canvas>
                    </div>
                </div>
            </div>

            <!-- Activity Timeline -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                <div class="p-6 border-b border-gray-100">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900">Timeline d'Activité</h3>
                        <div class="w-8 h-8 bg-pink-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-timeline text-pink-600"></i>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    <div class="h-64 flex items-center justify-center">
                        <canvas id="activityChartV2"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
(function() {
    'use strict';
    
    // Election Status Chart V2
    const electionStatusElementV2 = document.getElementById('electionStatusChartV2');
    if (electionStatusElementV2) {
        const electionStatusCtxV2 = electionStatusElementV2.getContext('2d');
        new Chart(electionStatusCtxV2, {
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
    }

    // Activity Chart V2
    const activityElementV2 = document.getElementById('activityChartV2');
    if (activityElementV2) {
        const activityCtxV2 = activityElementV2.getContext('2d');
        new Chart(activityCtxV2, {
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
    }

    // ===== SYSTÈME DE NOTIFICATIONS TEMPS RÉEL V2 =====
    @if(!auth()->user()->isAdmin())
    const trendModalV2 = document.getElementById('trendNotificationModal');
    const trendAcceptBtnV2 = document.getElementById('acceptNotification');
    const trendDismissBtnV2 = document.getElementById('dismissNotification');
    let currentTrendRequestIdV2 = null;

    // Fonction pour vérifier les nouvelles notifications (désactivée - API non implémentée)
    function checkForNewNotificationsV2() {
        // API non implémentée - fonction désactivée pour éviter les erreurs 404
        console.log('Vérification des notifications désactivée - API non implémentée');
    }

    // Fonction pour afficher le modal de notification
    function showNotificationModalV2(notification) {
        currentTrendRequestIdV2 = notification.request_id;
        
        let title = notification.title;
        if (notification.is_urgent) {
            title = '🚨 URGENT - ' + title;
        }
        
        document.getElementById('notificationTitle').textContent = title;
        
        let message = notification.message;
        if (notification.minutes_left > 0) {
            message += `\n\n⏰ Temps restant: ${notification.minutes_left} minute(s) avant ${notification.target_time}`;
        } else {
            message += `\n\n⏰ C'est maintenant l'heure ! (${notification.target_time})`;
        }
        
        document.getElementById('notificationMessage').textContent = message;
        
        trendModalV2.classList.remove('hidden');
        
        // Son de notification
        try {
            const audio = new Audio('data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACBhYqFbF1fdJivrJBhNjVgodDbq2EcBj+a2/LDciUFLIHO8tiJNwgZaLvt559NEAxQp+PwtmMcBjiR1/LMeSwFJHfH8N2QQAoUXrTp66hVFApGn+DyvmwhBSuBzvLZiTYIG2m98OScTgwOUarm7blmGgU7k9n1unEiBC13yO/eizEIHWq+8+OWT');
            audio.play().catch(() => {});
        } catch (e) {}
    }

    // Fonction pour masquer le modal
    function hideNotificationModalV2() {
        trendModalV2.classList.add('hidden');
        currentTrendRequestIdV2 = null;
    }

    // Événements des boutons
    trendAcceptBtnV2.addEventListener('click', function() {
        if (currentTrendRequestIdV2) {
            window.location.href = `/trends/supervisor/record/${currentTrendRequestIdV2}`;
        }
    });

    trendDismissBtnV2.addEventListener('click', function() {
        hideNotificationModalV2();
    });

    // Fermer le modal en cliquant à l'extérieur
    trendModalV2.addEventListener('click', function(e) {
        if (e.target === trendModalV2) {
            hideNotificationModalV2();
        }
    });

    // Vérifier les notifications toutes les 5 secondes
    setInterval(checkForNewNotificationsV2, 5000);
    
    // Vérifier immédiatement au chargement
    checkForNewNotificationsV2();
    @endif

    // ===== CONTRÔLE D'ACCÈS AUX RÉSULTATS =====
    @if(auth()->user()->isAdmin())
    const toggleButton = document.getElementById('toggleResultsAccess');
    const refreshButton = document.getElementById('refreshResultsStatus');
    
    if (toggleButton) {
        toggleButton.addEventListener('click', function() {
            const electionId = this.dataset.electionId;
            const isEnabled = this.dataset.enabled === 'true';
            
            // Désactiver le bouton pendant la requête
            this.disabled = true;
            this.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Chargement...';
            
            fetch(`/results-access/toggle/${electionId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Recharger la page pour mettre à jour l'interface
                    location.reload();
                } else {
                    alert('Erreur: ' + (data.message || 'Une erreur est survenue'));
                    // Restaurer le bouton
                    this.disabled = false;
                    this.innerHTML = `<i class="fas ${isEnabled ? 'fa-lock' : 'fa-unlock'} mr-2"></i>${isEnabled ? 'Désactiver' : 'Activer'} la Saisie`;
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                alert('Erreur de communication avec le serveur');
                // Restaurer le bouton
                this.disabled = false;
                this.innerHTML = `<i class="fas ${isEnabled ? 'fa-lock' : 'fa-unlock'} mr-2"></i>${isEnabled ? 'Désactiver' : 'Activer'} la Saisie`;
            });
        });
    }
    
    if (refreshButton) {
        refreshButton.addEventListener('click', function() {
            location.reload();
        });
    }
    @endif
})();
</script>
@endpush
@endsection
