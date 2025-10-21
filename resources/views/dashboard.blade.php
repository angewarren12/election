@extends('layouts.dashboard-v2')

@section('title', 'Dashboard - Election CI')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-blue-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- En-tête -->
        <div class="mb-8">
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 flex items-center">
                <i class="fas fa-tachometer-alt text-blue-600 mr-3"></i>
                Dashboard Administrateur
            </h1>
            <p class="text-gray-600 mt-2">Tableau de bord principal pour la gestion des élections</p>
        </div>

        <!-- Contrôle d'accès aux résultats -->
        @if(auth()->user()->isAdmin())
        <div class="mb-8">
            <div class="metro-card">
                <div class="bg-gradient-to-r from-purple-600 to-indigo-600 px-6 py-6 rounded-t-xl">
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

        <!-- Statistiques générales -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Cartes de statistiques existantes -->
            <div class="metro-card">
                <div class="p-6">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-vote-yea text-blue-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Élections</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $totalElections ?? 0 }}</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="metro-card">
                <div class="p-6">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-user-tie text-green-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Candidats</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $totalCandidates ?? 0 }}</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="metro-card">
                <div class="p-6">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-map-marker-alt text-purple-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Lieux de Vote</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $totalVotingPlaces ?? 0 }}</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="metro-card">
                <div class="p-6">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-chart-bar text-orange-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Résultats</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $totalResults ?? 0 }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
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
});
</script>
@endpush
@endsection
