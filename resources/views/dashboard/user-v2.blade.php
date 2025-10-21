@extends('layouts.dashboard-v2')

@section('title', 'Mon Tableau de Bord - Election CI')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Mon Tableau de Bord</h1>
            <p class="mt-2 text-gray-600">Vue d'ensemble de vos élections et lieux de vote assignés</p>
        </div>
        <div class="mt-4 sm:mt-0">
            <div class="text-sm text-gray-500">
                Connecté en tant que: <span class="font-medium text-blue-600">{{ auth()->user()->name }}</span>
            </div>
        </div>
    </div>

    <!-- Statistiques Rapides -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        <!-- Élections Assignées -->
        <div class="metro-card rounded-2xl p-4 sm:p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-vote-yea text-blue-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Élections Assignées</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['total_assigned_elections'] }}</p>
                </div>
            </div>
        </div>

        <!-- Lieux de Vote -->
        <div class="metro-card rounded-2xl p-4 sm:p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-map-marker-alt text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Lieux de Vote</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['total_assigned_voting_places'] }}</p>
                </div>
            </div>
        </div>

        <!-- Bureaux de Vote -->
        <div class="metro-card rounded-2xl p-4 sm:p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-building text-purple-600 text-xl"></i>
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
    </div>

    <!-- Élections Assignées -->
    @if($assignedElections->count() > 0)
    <div class="metro-card rounded-2xl p-4 sm:p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-gray-900">Mes Élections</h2>
            <span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm font-medium rounded-full">
                {{ $assignedElections->count() }} élection(s)
            </span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            @foreach($assignedElections as $election)
            <div class="border border-gray-200 rounded-xl p-4 hover:shadow-md transition-shadow duration-200">
                <div class="flex items-start justify-between mb-3">
                    <div class="flex-1">
                        <h3 class="text-lg font-semibold text-gray-900 mb-1">{{ $election->name }}</h3>
                        <p class="text-sm text-gray-600">{{ $election->electionType->name }}</p>
                    </div>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                        @if($election->status === 'active') bg-green-100 text-green-800
                        @elseif($election->status === 'completed') bg-blue-100 text-blue-800
                        @elseif($election->status === 'draft') bg-gray-100 text-gray-800
                        @else bg-red-100 text-red-800 @endif">
                        {{ ucfirst($election->status) }}
                    </span>
                </div>
                
                <div class="flex items-center text-sm text-gray-500 mb-3">
                    <i class="fas fa-calendar mr-2"></i>
                    Du {{ $election->start_date->format('d/m/Y') }} au {{ $election->end_date->format('d/m/Y') }}
                </div>

                <div class="flex items-center justify-between">
                    <a href="{{ route('elections.show', $election) }}" 
                       class="text-blue-600 hover:text-blue-800 font-medium text-sm flex items-center">
                        Voir les détails <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                    
                    @if($election->status === 'active')
                    <a href="{{ route('elections.results', $election) }}" 
                       class="bg-blue-600 text-white px-3 py-1 rounded-lg text-sm hover:bg-blue-700 transition-colors">
                        Gérer les résultats
                    </a>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @else
    <div class="metro-card rounded-2xl p-8 text-center">
        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-vote-yea text-gray-400 text-2xl"></i>
        </div>
        <h3 class="text-lg font-semibold text-gray-900 mb-2">Aucune élection assignée</h3>
        <p class="text-gray-600">Vous n'avez pas encore d'élections assignées. Contactez votre administrateur.</p>
    </div>
    @endif

    <!-- Lieux de Vote Assignés -->
    @if($assignedVotingPlaces->count() > 0)
    <div class="metro-card rounded-2xl p-4 sm:p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-gray-900">Mes Lieux de Vote</h2>
            <span class="px-3 py-1 bg-green-100 text-green-800 text-sm font-medium rounded-full">
                {{ $assignedVotingPlaces->count() }} lieu(x)
            </span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-4">
            @foreach($assignedVotingPlaces->take(6) as $votingPlace)
            <div class="border border-gray-200 rounded-xl p-4 hover:shadow-md transition-shadow duration-200">
                <div class="flex items-start justify-between mb-3">
                    <div class="flex-1">
                        <h3 class="text-lg font-semibold text-gray-900 mb-1">{{ $votingPlace->name }}</h3>
                        <p class="text-sm text-gray-600">{{ $votingPlace->address }}</p>
                    </div>
                </div>
                
                <div class="flex items-center text-sm text-gray-500 mb-3">
                    <i class="fas fa-map-marker-alt mr-2"></i>
                    {{ $votingPlace->commune->name ?? 'N/A' }}
                </div>

                <div class="flex items-center justify-between">
                    <div class="text-sm text-gray-600">
                        <span class="font-medium">{{ $votingPlace->votingOffices->count() }}</span> bureau(x) de vote
                    </div>
                    
                    @if($votingPlace->election)
                    <a href="{{ route('elections.voting-places', $votingPlace->election) }}" 
                       class="bg-blue-600 text-white px-3 py-1 rounded-lg text-sm hover:bg-blue-700 transition-colors flex items-center">
                        <i class="fas fa-eye mr-1"></i>
                        Détails
                    </a>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        @if($assignedVotingPlaces->count() > 6)
        <div class="mt-4 text-center">
            <button class="text-blue-600 hover:text-blue-800 font-medium text-sm">
                Voir tous les lieux ({{ $assignedVotingPlaces->count() }})
            </button>
        </div>
        @endif

        <!-- Bouton d'accès rapide aux lieux de vote -->
        @if($assignedElections->count() > 0)
        <div class="mt-6 text-center">
            <a href="{{ route('elections.voting-places', $assignedElections->first()) }}" 
               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                <i class="fas fa-building mr-2"></i>
                Voir tous les bureaux de vote
            </a>
        </div>
        @endif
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
                    <p class="text-sm text-gray-600">Gérer le comptage des votes</p>
                </div>
            </a>

            <a href="{{ route('analytics.select') }}" 
               class="flex items-center p-4 border border-gray-200 rounded-xl hover:bg-gray-50 transition-colors">
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-chart-bar text-green-600"></i>
                </div>
                <div>
                    <h3 class="font-medium text-gray-900">Analytics</h3>
                    <p class="text-sm text-gray-600">Voir les statistiques</p>
                </div>
            </a>

            @if($assignedElections->count() > 0)
            <a href="{{ route('elections.voting-places', $assignedElections->first()) }}" 
               class="flex items-center p-4 border border-gray-200 rounded-xl hover:bg-gray-50 transition-colors">
                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-building text-purple-600"></i>
                </div>
                <div>
                    <h3 class="font-medium text-gray-900">Bureaux de Vote</h3>
                    <p class="text-sm text-gray-600">Gérer les bureaux de vote</p>
                </div>
            </a>
            @else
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
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Scripts spécifiques au dashboard utilisateur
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
