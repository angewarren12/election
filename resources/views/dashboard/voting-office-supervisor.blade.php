@extends('layouts.dashboard-v2')

@section('title', 'Tableau de Bord - Superviseur Bureau de Vote - Election CI')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Tableau de Bord - Superviseur Bureau</h1>
            <p class="mt-2 text-gray-600">Gestion directe des bureaux de vote assignés</p>
        </div>
        <div class="mt-4 sm:mt-0">
            <div class="text-sm text-gray-500">
                Connecté en tant que: <span class="font-medium text-blue-600">{{ auth()->user()->name }}</span>
                <br>
                <span class="text-xs bg-purple-100 text-purple-800 px-2 py-1 rounded-full">
                    Superviseur Bureau {{ auth()->user()->getPrimaryAssignedAreaName() }}
                </span>
            </div>
        </div>
    </div>

    <!-- Statistiques Bureau -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        <!-- Élections Assignées -->
        <div class="metro-card rounded-2xl p-4 sm:p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-vote-yea text-blue-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Élections</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['total_assigned_elections'] }}</p>
                </div>
            </div>
        </div>

        <!-- Bureaux Assignés -->
        <div class="metro-card rounded-2xl p-4 sm:p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-building text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Bureaux de Vote</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['total_assigned_voting_offices'] }}</p>
                </div>
            </div>
        </div>

        <!-- Élections Actives -->
        <div class="metro-card rounded-2xl p-4 sm:p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-play-circle text-orange-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Élections Actives</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['active_elections'] }}</p>
                </div>
            </div>
        </div>

        <!-- Votes Comptés -->
        <div class="metro-card rounded-2xl p-4 sm:p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-check-circle text-purple-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Votes Comptés</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['votes_counted'] ?? 0 }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bureaux de Vote Assignés -->
    @if($assignedVotingOffices->count() > 0)
    <div class="metro-card rounded-2xl p-4 sm:p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-gray-900">Mes Bureaux de Vote</h2>
            <span class="px-3 py-1 bg-purple-100 text-purple-800 text-sm font-medium rounded-full">
                {{ $assignedVotingOffices->count() }} bureau(x)
            </span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-4">
            @foreach($assignedVotingOffices as $votingOffice)
            <div class="border border-gray-200 rounded-xl p-4 hover:shadow-md transition-shadow duration-200">
                <div class="flex items-start justify-between mb-3">
                    <div class="flex-1">
                        <h3 class="text-lg font-semibold text-gray-900 mb-1">{{ $votingOffice->name }}</h3>
                        <p class="text-sm text-gray-600">{{ $votingOffice->votingPlace->name ?? 'N/A' }}</p>
                    </div>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                        Actif
                    </span>
                </div>
                
                <div class="flex items-center text-sm text-gray-500 mb-3">
                    <i class="fas fa-map-marker-alt mr-2"></i>
                    {{ $votingOffice->votingPlace->commune->name ?? 'N/A' }}
                </div>

                <div class="flex items-center justify-between mb-3">
                    <div class="text-sm text-gray-600">
                        <span class="font-medium">{{ $votingOffice->registered_voters }}</span> électeurs inscrits
                    </div>
                    <div class="text-sm text-gray-600">
                        <span class="font-medium">{{ $votingOffice->getTodayTotalAttribute() }}</span> votants
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="text-sm">
                        <span class="font-medium text-gray-900">{{ $votingOffice->getFormattedParticipationRateAttribute() }}</span>
                        <span class="text-gray-500">participation</span>
                    </div>
                    
                    @if($votingOffice->election)
                    <div class="flex gap-1">
                        @if($votingOffice->election->isResultsEntryEnabled())
                        <a href="{{ route('elections.create-office-results', [$votingOffice->election, $votingOffice]) }}" 
                           class="bg-blue-600 text-white px-3 py-1 rounded-lg text-sm hover:bg-blue-700 transition-colors flex items-center">
                            <i class="fas fa-edit mr-1"></i>
                            Saisir
                        </a>
                        @else
                        <div class="bg-gray-400 text-white px-3 py-1 rounded-lg text-sm cursor-not-allowed flex items-center" title="Saisie des résultats désactivée par l'administrateur">
                            <i class="fas fa-lock mr-1"></i>
                            Désactivé
                        </div>
                        @endif
                        <a href="{{ route('elections.office-results', [$votingOffice->election, $votingOffice]) }}" 
                           class="bg-green-600 text-white px-3 py-1 rounded-lg text-sm hover:bg-green-700 transition-colors flex items-center">
                            <i class="fas fa-eye mr-1"></i>
                            Résultats
                        </a>
                    </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @else
    <div class="metro-card rounded-2xl p-8 text-center">
        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-building text-gray-400 text-2xl"></i>
        </div>
        <h3 class="text-lg font-semibold text-gray-900 mb-2">Aucun bureau de vote assigné</h3>
        <p class="text-gray-600">Vous n'avez pas encore de bureaux de vote assignés. Contactez votre superviseur.</p>
    </div>
    @endif

    <!-- Actions Rapides -->
    <div class="metro-card rounded-2xl p-4 sm:p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-6">Actions Rapides</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <a href="{{ route('counting.index') }}" 
               class="flex items-center p-4 border border-gray-200 rounded-xl hover:bg-gray-50 transition-colors">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-calculator text-blue-600"></i>
                </div>
                <div>
                    <h3 class="font-medium text-gray-900">Comptage</h3>
                    <p class="text-sm text-gray-600">Saisir les résultats</p>
                </div>
            </a>

            @if($assignedElections->count() > 0)
            <a href="{{ route('analytics.dashboard', $assignedElections->first()) }}" 
               class="flex items-center p-4 border border-gray-200 rounded-xl hover:bg-gray-50 transition-colors">
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-chart-bar text-green-600"></i>
                </div>
                <div>
                    <h3 class="font-medium text-gray-900">Analytics</h3>
                    <p class="text-sm text-gray-600">Voir les statistiques</p>
                </div>
            </a>
            @endif

            <a href="#" 
               class="flex items-center p-4 border border-gray-200 rounded-xl hover:bg-gray-50 transition-colors">
                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-file-alt text-purple-600"></i>
                </div>
                <div>
                    <h3 class="font-medium text-gray-900">Rapports</h3>
                    <p class="text-sm text-gray-600">Générer des rapports</p>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Animation des cartes
        const cards = document.querySelectorAll('.metro-card');
        cards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                card.style.transition = 'all 0.5s ease-out';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 100);
        });
    });
</script>
@endpush

