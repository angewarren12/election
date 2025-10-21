@extends('layouts.dashboard-v2')

@section('title', 'Gestion de la Hiérarchie - Election CI')
@section('page-title', 'Gestion de la Hiérarchie')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Gestion de la Hiérarchie</h1>
            <p class="mt-2 text-gray-600">Administration de la structure géographique électorale</p>
        </div>
    </div>

    <!-- Statistics Grid -->
    <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-3 gap-4 sm:gap-6">
        <!-- Régions Card -->
        <div class="metro-card group flex items-center p-6">
            <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform duration-300">
                <i class="fas fa-map text-2xl text-blue-600"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-600">Régions</p>
                <p class="text-3xl font-bold text-gray-900">{{ $totalRegions ?? 0 }}</p>
            </div>
        </div>

        <!-- Départements Card -->
        <div class="metro-card group flex items-center p-6">
            <div class="w-14 h-14 bg-green-100 rounded-2xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform duration-300">
                <i class="fas fa-building text-2xl text-green-600"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-600">Départements</p>
                <p class="text-3xl font-bold text-gray-900">{{ $totalDepartments ?? 0 }}</p>
            </div>
        </div>

        <!-- Communes Card -->
        <div class="metro-card group flex items-center p-6">
            <div class="w-14 h-14 bg-purple-100 rounded-2xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform duration-300">
                <i class="fas fa-city text-2xl text-purple-600"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-600">Communes</p>
                <p class="text-3xl font-bold text-gray-900">{{ $totalCommunes ?? 0 }}</p>
            </div>
        </div>

        <!-- Sous-préfectures Card -->
        <div class="metro-card group flex items-center p-6">
            <div class="w-14 h-14 bg-orange-100 rounded-2xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform duration-300">
                <i class="fas fa-landmark text-2xl text-orange-600"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-600">Sous-préfectures</p>
                <p class="text-3xl font-bold text-gray-900">{{ $totalSousPrefectures ?? 0 }}</p>
            </div>
        </div>

        <!-- Lieux de vote Card -->
        <div class="metro-card group flex items-center p-6">
            <div class="w-14 h-14 bg-red-100 rounded-2xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform duration-300">
                <i class="fas fa-map-marker-alt text-2xl text-red-600"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-600">Lieux de vote</p>
                <p class="text-3xl font-bold text-gray-900">{{ $totalVotingPlaces ?? 0 }}</p>
            </div>
        </div>

        <!-- Bureaux de vote Card -->
        <div class="metro-card group flex items-center p-6">
            <div class="w-14 h-14 bg-indigo-100 rounded-2xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform duration-300">
                <i class="fas fa-vote-yea text-2xl text-indigo-600"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-600">Bureaux de vote</p>
                <p class="text-3xl font-bold text-gray-900">{{ $totalVotingOffices ?? 0 }}</p>
            </div>
        </div>
    </div>

    <!-- Management Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Geographic Management -->
        <div class="metro-card p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-gray-900">Gestion Géographique</h3>
                <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-sitemap text-blue-600 text-lg"></i>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <a href="{{ route('hierarchy.regions') }}" 
                   class="group flex items-center p-4 bg-blue-50 rounded-xl hover:bg-blue-100 transition-colors duration-300">
                    <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center mr-3 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-map text-white text-lg"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900">Régions</h4>
                        <p class="text-sm text-gray-600">Gérer les régions</p>
                    </div>
                </a>
                
                <a href="{{ route('hierarchy.departments') }}" 
                   class="group flex items-center p-4 bg-green-50 rounded-xl hover:bg-green-100 transition-colors duration-300">
                    <div class="w-10 h-10 bg-green-500 rounded-lg flex items-center justify-center mr-3 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-building text-white text-lg"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900">Départements</h4>
                        <p class="text-sm text-gray-600">Gérer les départements</p>
                    </div>
                </a>
                
                <a href="{{ route('hierarchy.communes') }}" 
                   class="group flex items-center p-4 bg-purple-50 rounded-xl hover:bg-purple-100 transition-colors duration-300">
                    <div class="w-10 h-10 bg-purple-500 rounded-lg flex items-center justify-center mr-3 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-city text-white text-lg"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900">Communes</h4>
                        <p class="text-sm text-gray-600">Gérer les communes</p>
                    </div>
                </a>
                
                <a href="{{ route('hierarchy.sous-prefectures') }}" 
                   class="group flex items-center p-4 bg-orange-50 rounded-xl hover:bg-orange-100 transition-colors duration-300">
                    <div class="w-10 h-10 bg-orange-500 rounded-lg flex items-center justify-center mr-3 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-landmark text-white text-lg"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900">Sous-préfectures</h4>
                        <p class="text-sm text-gray-600">Gérer les sous-préfectures</p>
                    </div>
                </a>
            </div>
        </div>

        <!-- Voting Places Info -->
        <div class="metro-card p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-gray-900">Lieux de Vote</h3>
                <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-vote-yea text-indigo-600 text-lg"></i>
                </div>
            </div>
            <div class="p-4 bg-blue-50 rounded-xl">
                <div class="flex items-start">
                    <i class="fas fa-info-circle text-blue-500 mr-3 mt-1"></i>
                    <div>
                        <p class="text-blue-800 font-medium mb-2">Information importante</p>
                        <p class="text-blue-700 text-sm mb-4">
                            La gestion des lieux de vote et bureaux de vote se fait dans la section 
                            <strong>Élections</strong> car ils sont créés spécifiquement pour chaque élection.
                        </p>
                        <a href="{{ route('elections.index') }}" 
                           class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg text-sm transition-colors duration-200">
                            <i class="fas fa-vote-yea mr-2"></i>Aller aux Élections
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

</div>
@endsection
