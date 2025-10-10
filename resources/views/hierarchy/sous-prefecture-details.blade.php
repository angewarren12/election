@extends('layouts.dashboard-v2')

@section('title', 'Détails de la Sous-Préfecture')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- En-tête avec informations de la sous-prefecture -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">SOUS PREFECTURE DE {{ $sousPrefecture->name }}</h1>
                <p class="text-sm text-gray-600 mt-1">
                    <span class="font-semibold">Code:</span> {{ $sousPrefecture->code }}
                </p>
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('hierarchy.sous-prefectures.voting-places.create', $sousPrefecture) }}" 
                   class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                    <i class="fas fa-plus mr-2"></i>Ajouter Lieu de Vote
                </a>
                <a href="{{ route('hierarchy.sous-prefectures') }}" 
                   class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>Retour
                </a>
            </div>
        </div>

        <!-- Hiérarchie géographique -->
        <div class="bg-gray-50 rounded-lg p-4 mb-4">
            <h3 class="text-sm font-semibold text-gray-700 mb-2">Hiérarchie géographique</h3>
            <div class="flex items-center space-x-2 text-sm text-gray-600">
                <span class="font-medium">{{ $sousPrefecture->department->region->name }}</span>
                <i class="fas fa-chevron-right text-gray-400"></i>
                <span class="font-medium">{{ $sousPrefecture->department->name }}</span>
                <i class="fas fa-chevron-right text-gray-400"></i>
                <span class="font-medium text-blue-600">{{ $sousPrefecture->name }}</span>
            </div>
        </div>

        <!-- Statistiques -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-blue-50 rounded-lg p-4">
                <div class="flex items-center">
                    <div class="p-2 bg-blue-100 rounded-lg">
                        <i class="fas fa-map-marker-alt text-blue-600"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-600">Lieux de Vote</p>
                        <p class="text-2xl font-bold text-blue-600">{{ $totalVotingPlaces }}</p>
                        <p class="text-xs text-gray-500">
                            Lieux directs de la sous-préfecture
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-green-50 rounded-lg p-4">
                <div class="flex items-center">
                    <div class="p-2 bg-green-100 rounded-lg">
                        <i class="fas fa-building text-green-600"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-600">Bureaux de Vote</p>
                        <p class="text-2xl font-bold text-green-600">{{ $totalVotingOffices }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Lieux de vote directs de la sous-prefecture -->
    @if($sousPrefecture->votingPlaces->count() > 0)
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4">
            <i class="fas fa-map-marker-alt text-blue-600 mr-2"></i>
            Lieux de Vote  ({{ $sousPrefecture->votingPlaces->count() }})
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($sousPrefecture->votingPlaces as $votingPlace)
            <div class="border rounded-lg p-4 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="font-semibold text-gray-900">{{ $votingPlace->name }}</h3>
                    <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">
                        Direct
                    </span>
                </div>
                <p class="text-sm text-gray-600 mb-2">{{ $votingPlace->address }}</p>
                <div class="flex items-center justify-between text-sm">
                    <span class="text-gray-500">
                        <i class="fas fa-building mr-1"></i>
                        {{ $votingPlace->votingOffices->count() }} bureau(s)
                    </span>
                    <span class="text-gray-500">
                        <i class="fas fa-vote-yea mr-1"></i>
                        {{ $votingPlace->votingOffices->sum('voters_count') }} inscrits
                    </span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

</div>
@endsection